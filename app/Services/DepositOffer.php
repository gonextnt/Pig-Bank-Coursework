<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DepositOffer
{
    public function current(bool $lockDeposit = false): ?object
    {
        if ($lockDeposit) {
            // Публикация условий должна брать ту же блокировку строки вклада.
            DB::table('deposits')->where('code', 'standard')->lockForUpdate()->first(['id']);
        }

        return DB::table('deposit_terms')
            ->join('deposits', 'deposit_terms.deposit_id', '=', 'deposits.id')
            ->where('deposits.code', 'standard')
            ->orderByDesc('deposit_terms.version')
            ->first([
                'deposits.name',
                'deposit_terms.id',
                'deposit_terms.version',
                'deposit_terms.rate_bps',
                'deposit_terms.min_amount_kopecks',
                'deposit_terms.max_amount_kopecks',
                'deposit_terms.min_term_months',
                'deposit_terms.max_term_months',
            ]);
    }

    public function calculate(object $terms, mixed $amount, mixed $term): array
    {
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

        return [
            'amount' => $amountKopecks,
            'term' => $estimate === null ? null : (int) $term,
            'estimate' => $estimate,
            'errors' => $validator->errors(),
        ];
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
