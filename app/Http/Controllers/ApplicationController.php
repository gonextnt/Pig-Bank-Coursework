<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use App\Services\OfferCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $type = ProductType::tryFrom($request->string('product')->toString()) ?? ProductType::Deposit;
        $applications = $type->ownedBy($request->user())
            ->with(['terms', 'latestEvent'])
            ->latest('id')
            ->simplePaginate(10)->withQueryString()->fragment('my-applications');

        return view('account', compact('applications', 'type'));
    }

    public function confirm(Request $request, OfferCalculator $calculator): View|RedirectResponse
    {
        $input = $request->validate([
            'product' => ['sometimes', Rule::enum(ProductType::class)],
            'segment' => ['sometimes', Rule::in(['PERSONAL', 'BUSINESS'])],
        ]);
        $type = ProductType::from($input['product'] ?? 'deposit');
        $segment = $input['segment'] ?? 'PERSONAL';
        $amount = $request->query('amount');
        $term = $request->query('term');
        $product = $type->products()->where('segment', $segment)->with('currentTerms')->first();
        $terms = $product?->currentTerms;
        $calculation = $terms ? $calculator->calculate($terms, $amount, $term) : null;
        $calculatorUrl = $type->calculatorUrl($segment, $amount, $term);

        if (! $calculation || $calculation['estimate'] === null) {
            $request->session()->forget('application_draft');

            return redirect($calculatorUrl)->with('application_notice', 'Проверьте сумму и срок по актуальным условиям.');
        }

        $parameters = [
            'product' => $type->value,
            'segment' => $segment,
            'product_id' => $product->id,
            'terms_id' => $terms->id,
            'amount' => number_format($calculation['amount'] / 100, 2, '.', ''),
            'term' => $calculation['term'],
        ];
        $draft = $request->session()->get('application_draft', []);
        if (array_intersect_key($draft, $parameters) !== $parameters) {
            $draft = $parameters + ['token' => Str::random(40)];
            $request->session()->put('application_draft', $draft);
        }

        return view('applications.summary', [
            'type' => $type,
            'details' => $this->details($calculation, $terms->rate_bps),
            'confirmationToken' => $draft['token'],
            'calculatorUrl' => $calculatorUrl,
        ]);
    }

    public function store(Request $request, OfferCalculator $calculator): RedirectResponse
    {
        $token = $request->input('confirmation_token');
        $lastSubmission = $request->session()->get('last_application_submission');
        if (is_string($token) && $lastSubmission && hash_equals($lastSubmission['token'], $token)) {
            return redirect($lastSubmission['url']);
        }

        $draft = $request->session()->get('application_draft');
        if (! $draft || ! is_string($token) || ! hash_equals($draft['token'], $token)) {
            return redirect(ProductType::Deposit->calculatorUrl('PERSONAL'))
                ->with('application_notice', 'Откройте подтверждение заявки из калькулятора.');
        }

        $type = ProductType::from($draft['product']);
        $user = $request->user();
        $result = DB::transaction(function () use ($draft, $type, $calculator, $user) {
            $terms = $type->products()->lockForUpdate()->findOrFail($draft['product_id'])->currentTerms;
            $calculation = $terms ? $calculator->calculate($terms, $draft['amount'], $draft['term']) : null;

            if (! $calculation || $calculation['estimate'] === null) {
                return 'invalid';
            }
            if ($terms->id !== $draft['terms_id']) {
                return 'changed';
            }

            $attributes = $this->details($calculation, $terms->rate_bps);
            unset($attributes['rate_bps']);
            $application = $type->ownedBy($user)->create($attributes + ['terms_id' => $terms->id]);
            $application->events()->create(['actor_user_id' => $user->id, 'status' => 'NEW']);

            return $application->id;
        }, 3);

        $request->session()->forget('application_draft');
        if ($result === 'invalid') {
            return redirect($type->calculatorUrl($draft['segment'], $draft['amount'], $draft['term']))
                ->with('application_notice', 'Условия изменились. Выберите допустимую сумму и срок.');
        }
        if ($result === 'changed') {
            return to_route('applications.confirm', [
                'product' => $type->value, 'segment' => $draft['segment'],
                'amount' => $draft['amount'], 'term' => $draft['term'],
            ])->with('application_notice', 'Условия изменились. Проверьте новый расчёт и подтвердите заявку ещё раз.');
        }

        $url = $type->clientRoute('receipt', $result);
        $request->session()->put('last_application_submission', compact('url', 'token'));

        return redirect($url);
    }

    public function receipt(Request $request, int $application): View
    {
        $type = ProductType::from($request->route('type', 'deposit'));
        $record = $type->ownedBy($request->user())
            ->with(['terms.product', 'latestEvent', 'events.actor'])->findOrFail($application);

        return view('applications.summary', [
            'type' => $type,
            'details' => $record->details(),
            'history' => $record->events->sortBy('id'),
            'calculatorUrl' => $type->calculatorUrl(
                $record->terms->product->segment,
                number_format($record->amount_kopecks / 100, 2, '.', ''),
                $record->term_months,
            ),
        ]);
    }

    public function cancel(Request $request, int $application): RedirectResponse
    {
        $type = ProductType::from($request->route('type', 'deposit'));
        $user = $request->user();
        $cancelled = DB::transaction(function () use ($type, $user, $application) {
            $record = $type->ownedBy($user)->lockForUpdate()->findOrFail($application);
            if ($record->latestEvent?->status !== 'NEW') {
                return false;
            }

            $record->events()->create(['actor_user_id' => $user->id, 'status' => 'CANCELLED']);

            return true;
        }, 3);

        return redirect($type->clientRoute('receipt', $application))->with(
            'application_notice',
            $cancelled ? 'Заявка отменена.' : 'Отменить можно только заявку со статусом «Новая».',
        );
    }

    private function details(array $calculation, int $rate): array
    {
        $estimate = $calculation['estimate'];

        return [
            'amount_kopecks' => $calculation['amount'],
            'term_months' => $calculation['term'],
            'rate_bps' => $rate,
            'total_kopecks' => $estimate['total'],
        ] + (isset($estimate['income'])
            ? ['income_kopecks' => $estimate['income']]
            : ['payment_kopecks' => $estimate['payment']]);
    }
}
