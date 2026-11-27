<?php

namespace App\Http\Controllers;

use App\Services\DepositOffer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DepositApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = DB::table('v_applications_current')
            ->where('user_id', $request->user()->getKey())
            ->orderByDesc('id')
            ->simplePaginate(10, ['id', 'amount_kopecks', 'term_months', 'rate_bps', 'income_kopecks', 'status'])
            ->fragment('my-applications');

        return view('account', ['applications' => $applications]);
    }

    public function confirm(Request $request, DepositOffer $offer): View|RedirectResponse
    {
        $amount = $request->query('amount');
        $term = $request->query('term');
        $terms = $offer->current();
        $calculation = $terms ? $offer->calculate($terms, $amount, $term) : null;

        if (! $calculation || $calculation['estimate'] === null) {
            $request->session()->forget('application_draft');

            return redirect($this->calculatorUrl($amount, $term))
                ->with('application_notice', 'Проверьте сумму и срок по актуальным условиям вклада.');
        }

        $parameters = [
            'amount' => number_format($calculation['amount'] / 100, 2, '.', ''),
            'term' => $calculation['term'],
            'terms_id' => (int) $terms->id,
        ];
        $draft = $request->session()->get('application_draft');
        if (! $draft || array_intersect_key($draft, $parameters) !== $parameters) {
            $draft = $parameters + ['token' => Str::random(40)];
            $request->session()->put('application_draft', $draft);
        }

        return view('applications.summary', [
            'details' => [
                'amount_kopecks' => $calculation['amount'],
                'term_months' => $calculation['term'],
                'rate_bps' => $terms->rate_bps,
                'income_kopecks' => $calculation['estimate']['income'],
                'total_kopecks' => $calculation['estimate']['total'],
            ],
            'confirmationToken' => $draft['token'],
            'calculatorUrl' => $this->calculatorUrl($draft['amount'], $draft['term']),
        ]);
    }

    public function store(Request $request, DepositOffer $offer): RedirectResponse
    {
        $token = $request->input('confirmation_token');
        $lastSubmission = $request->session()->get('last_application_submission');
        if (is_string($token) && $lastSubmission && hash_equals($lastSubmission['token'], $token)) {
            return to_route('applications.receipt', $lastSubmission['id']);
        }

        $draft = $request->session()->get('application_draft');
        if (! $draft || ! is_string($token) || ! hash_equals($draft['token'], $token)) {
            return redirect($this->calculatorUrl())
                ->with('application_notice', 'Откройте подтверждение заявки из калькулятора.');
        }

        $userId = $request->user()->getKey();
        $result = DB::transaction(function () use ($draft, $offer, $userId) {
            $terms = $offer->current(lockDeposit: true);
            $calculation = $terms ? $offer->calculate($terms, $draft['amount'], $draft['term']) : null;

            if (! $calculation || $calculation['estimate'] === null) {
                return 'invalid';
            }
            if ((int) $terms->id !== $draft['terms_id']) {
                return 'changed';
            }

            $id = DB::table('applications')->insertGetId([
                'user_id' => $userId,
                'terms_id' => $terms->id,
                'amount_kopecks' => $calculation['amount'],
                'term_months' => $calculation['term'],
                'income_kopecks' => $calculation['estimate']['income'],
                'total_kopecks' => $calculation['estimate']['total'],
            ]);
            DB::table('application_status_events')->insert([
                'application_id' => $id,
                'actor_user_id' => $userId,
                'status' => 'NEW',
            ]);

            return (int) $id;
        }, 3);

        $request->session()->forget('application_draft');
        if ($result === 'invalid') {
            return redirect($this->calculatorUrl($draft['amount'], $draft['term']))
                ->with('application_notice', 'Условия вклада изменились. Выберите допустимую сумму и срок.');
        }
        if ($result === 'changed') {
            return to_route('applications.confirm', ['amount' => $draft['amount'], 'term' => $draft['term']])
                ->with('application_notice', 'Условия вклада изменились. Проверьте новый расчёт и подтвердите заявку ещё раз.');
        }

        $request->session()->put('last_application_submission', ['id' => $result, 'token' => $token]);

        return to_route('applications.receipt', $result);
    }

    public function receipt(Request $request, string $application): View
    {
        $details = DB::table('v_applications_current')
            ->where('id', $application)
            ->where('user_id', $request->user()->getKey())
            ->first();

        abort_unless($details, 404);

        return view('applications.summary', ['details' => (array) $details]);
    }

    public function cancel(Request $request, string $application): RedirectResponse
    {
        $userId = $request->user()->getKey();
        $cancelled = DB::transaction(function () use ($application, $userId) {
            $ownedApplication = DB::table('applications')
                ->where('id', $application)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first(['id']);

            abort_unless($ownedApplication, 404);

            $status = DB::table('application_status_events')
                ->where('application_id', $ownedApplication->id)
                ->orderByDesc('id')
                ->value('status');

            if ($status !== 'NEW') {
                return false;
            }

            DB::table('application_status_events')->insert([
                'application_id' => $ownedApplication->id,
                'actor_user_id' => $userId,
                'status' => 'CANCELLED',
            ]);

            return true;
        }, 3);

        return to_route('applications.receipt', $application)->with(
            'application_notice',
            $cancelled ? 'Заявка отменена.' : 'Отменить можно только заявку со статусом «Новая».',
        );
    }

    private function calculatorUrl(mixed $amount = null, mixed $term = null): string
    {
        if ($amount === null && $term === null) {
            return route('deposits.show').'#deposits';
        }

        return route('deposits.show', [
            'amount' => is_scalar($amount) ? substr((string) $amount, 0, 30) : '',
            'term' => is_scalar($term) ? substr((string) $term, 0, 15) : '',
        ]).'#deposits';
    }
}
