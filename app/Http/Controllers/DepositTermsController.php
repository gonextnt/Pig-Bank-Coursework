<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DepositTermsController extends Controller
{
    public function show(Request $request): View|JsonResponse
    {
        $terms = DB::table('deposit_terms')
            ->join('deposits', 'deposit_terms.deposit_id', '=', 'deposits.id')
            ->where('deposits.code', 'standard')
            ->orderByDesc('deposit_terms.version')
            ->first([
                'deposits.name',
                'deposit_terms.version',
                'deposit_terms.rate_bps',
                'deposit_terms.min_amount_kopecks',
                'deposit_terms.max_amount_kopecks',
                'deposit_terms.min_term_months',
                'deposit_terms.max_term_months',
            ]);

        if (! $terms) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Условия вклада пока не опубликованы.'], 503)
                : view('private', ['terms' => null]);
        }

        $amount = $request->query('amount');
        $term = $request->query('term');

        if (! $request->expectsJson() && ! $request->hasAny(['amount', 'term'])) {
            $defaultAmount = min(max(3_000_000, $terms->min_amount_kopecks), $terms->max_amount_kopecks);
            $amount = number_format($defaultAmount / 100, $defaultAmount % 100 === 0 ? 0 : 2, ',', '');
            $term = (string) min(max(12, $terms->min_term_months), $terms->max_term_months);
        }

        $amountKopecks = $this->amountInKopecks($amount);
        $validator = Validator::make(
            ['amount' => $amountKopecks, 'term' => $term],
            [
                'amount' => ['bail', 'required', 'integer', "between:{$terms->min_amount_kopecks},{$terms->max_amount_kopecks}"],
                'term' => ['bail', 'required', 'integer', "between:{$terms->min_term_months},{$terms->max_term_months}"],
            ],
            [
                'amount.required' => 'Введите сумму в рублях, до двух знаков после запятой.',
                'amount.between' => 'Введите сумму в допустимом диапазоне.',
                'term.required' => 'Укажите срок вклада.',
                'term.integer' => 'Введите целое число месяцев.',
                'term.between' => 'Введите срок в допустимом диапазоне.',
            ],
        );

        $estimate = null;
        if ($validator->passes()) {
            // Делим на 10 000 × 12, прибавляя половину делителя для округления до копейки.
            $income = intdiv($amountKopecks * (int) $terms->rate_bps * (int) $term + 60_000, 120_000);
            $estimate = ['income' => $income, 'total' => $amountKopecks + $income];
        }

        if ($request->expectsJson()) {
            return response()->json([
                'version' => (int) $terms->version,
                'estimate' => $estimate,
                'errors' => $validator->errors()->toArray(),
            ], $estimate === null ? 422 : 200)->header('Cache-Control', 'no-store');
        }

        return view('private', [
            'terms' => $terms,
            'amount' => is_string($amount) ? $amount : '',
            'term' => is_string($term) ? $term : '',
            'estimate' => $estimate,
            'calculationErrors' => $validator->errors(),
        ]);
    }

    private function amountInKopecks(mixed $amount): ?int
    {
        if (! is_string($amount) || ! preg_match('/\A[0-9]{1,8}(?:[,.][0-9]{1,2})?\z/', $amount)) {
            return null;
        }

        $parts = explode('.', str_replace(',', '.', $amount), 2);
        $kopecks = str_pad($parts[1] ?? '', 2, '0');

        return (int) $parts[0] * 100 + (int) $kopecks;
    }
}
