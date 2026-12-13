<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\DepositApplication;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\User;
use Database\Seeders\ProductTermsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PigBankTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ProductTermsSeeder::class;

    public function test_both_segments_show_database_terms_and_calculate_on_the_server(): void
    {
        $this->get(route('deposits.show'))->assertOk()
            ->assertSee('Стандартный вклад')->assertSee('Кредит для частных лиц');
        $this->get(route('business'))->assertOk()
            ->assertSee('Вклад для бизнеса')->assertSee('Кредит для бизнеса');

        $this->getJson(route('deposits.show', ['amount' => '30000,25', 'term' => 12]))
            ->assertOk()->assertJsonPath('estimate.income', 450004);
        $this->getJson(route('business', ['product' => 'loan', 'amount' => '30000', 'term' => 12]))
            ->assertOk()->assertJsonPath('estimate', ['payment' => 273614, 'overpayment' => 283371, 'total' => 3283371]);
        $this->getJson(route('deposits.show', ['amount' => '20', 'term' => 37]))
            ->assertUnprocessable()->assertJsonStructure(['errors' => ['amount', 'term']]);

        $product = LoanProduct::where('code', 'personal')->firstOrFail();
        $product->terms()->create(array_replace($product->currentTerms->attributesToArray(), ['version' => 2, 'rate_bps' => 0]));
        $this->getJson(route('deposits.show', ['product' => 'loan', 'amount' => 12000, 'term' => 12]))
            ->assertOk()->assertJsonPath('estimate', ['payment' => 100000, 'overpayment' => 0, 'total' => 1200000]);
    }

    public function test_login_restores_the_pending_request_and_logout_clears_the_session(): void
    {
        $client = $this->user('001');
        $url = route('applications.confirm', ['amount' => '30000', 'product' => 'loan', 'segment' => 'BUSINESS', 'term' => 12]);

        $this->get($url)->assertRedirect(route('login.phone'));
        $this->post(route('login.start'), ['phone' => '8 900 000 00 01'])->assertRedirect(route('login.verify'));
        $this->post(route('login.confirm'), ['code' => '0000'])->assertSessionHasErrors('code');
        $this->assertGuest();
        $this->post(route('login.confirm'), ['code' => '1234'])->assertRedirect($url);
        $this->assertAuthenticatedAs($client);
        $this->get($url)->assertOk()->assertSee('Ежемесячный платёж');
        $this->post(route('logout'))->assertRedirect(route('login.phone'));
        $this->assertGuest();
    }

    public function test_calculator_validates_amount_and_term_using_the_latest_terms(): void
    {
        $offer = LoanProduct::where('code', 'personal')->firstOrFail();
        $request = ['product' => 'loan', 'amount' => '30000', 'term' => 12];
        $this->getJson(route('deposits.show', $request))->assertOk();

        $offer->terms()->create(array_replace($offer->currentTerms->attributesToArray(), [
            'version' => 2,
            'min_amount_kopecks' => 4_000_000,
            'max_term_months' => 6,
        ]));

        $this->getJson(route('deposits.show', $request))
            ->assertUnprocessable()->assertJsonStructure(['errors' => ['amount', 'term']]);
        $this->getJson(route('deposits.show', ['product' => 'loan', 'amount' => '40000', 'term' => 6]))
            ->assertOk()->assertJsonPath('version', 2);
    }

    public function test_submission_is_idempotent_and_clients_can_only_cancel_their_own_new_requests(): void
    {
        $owner = $this->user('001');
        $stranger = $this->user('002');
        $this->actingAs($owner);

        foreach (['deposit', 'loan'] as $type) {
            $token = $this->confirm($type);
            $model = $type === 'deposit' ? DepositApplication::class : LoanApplication::class;
            $prefix = $type === 'deposit' ? 'applications.' : 'loans.';
            $this->post(route('applications.store'), ['confirmation_token' => $token])->assertRedirect();
            $application = $model::sole();
            $this->post(route('applications.store'), ['confirmation_token' => $token])
                ->assertRedirect(route($prefix.'receipt', $application));
            $this->assertSame(1, $model::count());
            $this->get(route('account', ['product' => $type]))->assertOk()->assertSee('Заявка № '.$application->id);
            $this->get(route($prefix.'receipt', $application))->assertOk()->assertSee('История статусов')->assertSee('Повторить заявку');

            $this->actingAs($stranger);
            $this->get(route($prefix.'receipt', $application))->assertNotFound();
            $this->post(route($prefix.'cancel', $application))->assertNotFound();
            $this->get(route('staff.account'))->assertForbidden();

            $this->actingAs($owner);
            $this->post(route($prefix.'cancel', $application))->assertRedirect(route($prefix.'receipt', $application));
            $this->post(route($prefix.'cancel', $application))->assertRedirect();
            $this->assertSame(['NEW', 'CANCELLED'], $application->events()->orderBy('id')->pluck('status')->all());
        }
    }

    public function test_staff_searches_takes_and_decides_requests_with_a_visible_history(): void
    {
        $client = $this->user('001');
        $employee = $this->user('002', User::ROLE_EMPLOYEE);
        $other = $this->user('003', User::ROLE_EMPLOYEE);

        foreach (['deposit', 'loan'] as $type) {
            $this->actingAs($client)->post(route('applications.store'), ['confirmation_token' => $this->confirm($type)]);
            $model = $type === 'deposit' ? DepositApplication::class : LoanApplication::class;
            $record = $model::sole();
            $parameters = [$type, $record->id];
            $update = route('staff.applications.update', $parameters);
            $show = route('staff.applications.show', $parameters);

            $this->actingAs($employee)->get(route('staff.account', ['product' => $type, 'number' => $record->id, 'status' => 'NEW']))
                ->assertOk()->assertSee('Заявка № '.$record->id);
            $this->get($show)->assertOk()->assertSee('Взять в работу');
            $this->post($update, ['status' => 'IN_WORK'])->assertRedirect($show);
            $this->get(route('staff.account', ['product' => $type, 'status' => 'NEW']))
                ->assertOk()->assertSee('Заявки по выбранным фильтрам не найдены.');
            $this->get(route('staff.account', ['product' => $type, 'status' => 'IN_WORK']))
                ->assertOk()->assertSee('Заявка № '.$record->id);

            $this->actingAs($other)->post($update, ['status' => 'APPROVED'])->assertForbidden();
            $this->post($update, ['status' => 'IN_WORK'])->assertSessionHasErrors('status');
            $this->actingAs($client)->post(route($type === 'loan' ? 'loans.cancel' : 'applications.cancel', $record))
                ->assertRedirect();
            $this->assertSame('IN_WORK', $record->fresh()->latestEvent->status);

            $this->actingAs($employee);
            $this->post($update, ['status' => 'REJECTED'])->assertSessionHasErrors('reason');
            $decision = $type === 'loan' ? 'REJECTED' : 'APPROVED';
            $this->post($update, ['status' => $decision, 'reason' => 'Учебный отказ'])->assertRedirect($show);
            $this->assertSame(['NEW', 'IN_WORK', $decision], $record->events()->orderBy('id')->pluck('status')->all());
            $this->get($show)->assertOk()->assertSee('История статусов');

            if ($type === 'loan') {
                $this->actingAs($client)->get(route('loans.receipt', $record))->assertOk()->assertSee('Учебный отказ');
                $this->assertSame('REJECTED', $record->fresh()->latestEvent->status);
            }
        }
    }

    public function test_publication_preserves_previous_terms_and_repeated_submission_uses_the_new_rate(): void
    {
        $client = $this->user('001');
        $employee = $this->user('002', User::ROLE_EMPLOYEE);
        $product = Deposit::where('code', 'standard')->firstOrFail();

        $this->actingAs($client);
        $this->post(route('applications.store'), ['confirmation_token' => $this->confirm('deposit')]);
        $original = DepositApplication::sole();
        $draft = $this->confirm('deposit');
        $termsUrl = route('staff.terms.store', ['deposit', $product->id]);
        $this->post($termsUrl, [])->assertForbidden();

        $this->actingAs($employee)->get(route('staff.terms.index'))->assertOk()->assertSee('Текущая версия № 1');
        $this->post($termsUrl, [
            'rate' => '12.25', 'min_amount' => 1000, 'max_amount' => 100000,
            'min_term' => 1, 'max_term' => 36,
        ])->assertRedirect(route('staff.terms.index'));

        $this->actingAs($client)->post(route('applications.store'), ['confirmation_token' => $draft])
            ->assertRedirectContains('/applications/confirm');
        $receipt = $this->get(route('applications.receipt', $original))->assertOk();
        $receipt->assertSee('15 %')->assertSee('amount=30000.00', false);
        $this->assertSame(1500, $original->fresh()->terms->rate_bps);
        $this->post(route('applications.store'), ['confirmation_token' => $this->confirm('deposit')])->assertRedirect();
        $this->assertSame(1225, DepositApplication::latest('id')->firstOrFail()->terms->rate_bps);
        $this->assertSame(2, DepositApplication::count());
    }

    public function test_seeding_preserves_existing_products_and_published_terms(): void
    {
        $product = Deposit::where('code', 'standard')->firstOrFail();
        $product->update(['name' => 'Накопительный вклад']);
        $original = $product->currentTerms;
        $original->update(['rate_bps' => 1400]);
        $published = $product->terms()->create(array_replace($original->getAttributes(), ['version' => 2, 'rate_bps' => 1250]));

        $this->seed(ProductTermsSeeder::class);

        $this->assertSame(2, Deposit::count());
        $this->assertSame(2, LoanProduct::count());
        $this->assertSame('Накопительный вклад', $product->fresh()->name);
        $this->assertSame(2, $product->terms()->count());
        $this->assertSame(1400, $original->fresh()->rate_bps);
        $this->assertTrue($published->is($product->fresh()->currentTerms));
        $this->assertSame(1250, $published->fresh()->rate_bps);
    }

    private function confirm(string $type): string
    {
        $this->get(route('applications.confirm', ['product' => $type, 'amount' => 30000, 'term' => 12]))
            ->assertOk()->assertSee('Подтвердить заявку');

        return session('application_draft.token');
    }

    private function user(string $suffix, string $role = User::ROLE_CLIENT): User
    {
        return User::create([
            'phone' => '+79000000'.$suffix,
            'full_name' => 'Учебный пользователь '.$suffix,
            'role' => $role,
            'code_hash' => Hash::make('1234'),
        ]);
    }
}
