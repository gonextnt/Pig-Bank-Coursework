<?php

namespace App\Services;

use App\Models\DepositTerm;
use App\Models\LoanTerm;
use Illuminate\Support\Facades\Validator;

class OfferCalculator
{
    public function calculate(DepositTerm|LoanTerm $terms, mixed $amount, mixed $term): array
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
                'term.required' => 'Укажите срок.',
                'term.integer' => 'Введите целое число месяцев.',
                'term.between' => 'Введите срок в допустимом диапазоне.',
            ],
        );

        $estimate = null;
        if ($validator->passes()) {
            $estimate = $terms instanceof LoanTerm
                ? $this->loan($amountKopecks, (int) $term, $terms->rate_bps)
                : $this->deposit($amountKopecks, (int) $term, $terms->rate_bps);
        }

        return [
            'amount' => $amountKopecks,
            'term' => $estimate === null ? null : (int) $term,
            'estimate' => $estimate,
            'errors' => $validator->errors(),
        ];
    }

    private function deposit(int $amount, int $months, int $rate): array
    {
        // Половина делителя нужна для округления до ближайшей копейки.
        $income = intdiv($amount * $rate * $months + 60_000, 120_000);

        return ['income' => $income, 'total' => $amount + $income];
    }

    private function loan(int $amount, int $months, int $rate): array
    {
        $monthlyRate = $rate / 120_000;
        $payment = $rate === 0
            ? $amount / $months
            : $amount * $monthlyRate / (1 - (1 + $monthlyRate) ** -$months);

        // Итог считается до округления одного платежа. Последний платёж может отличаться.
        $total = (int) round($payment * $months);

        return ['payment' => (int) round($payment), 'overpayment' => $total - $amount, 'total' => $total];
    }

    private function amountInKopecks(mixed $amount): ?int
    {
        if (! is_string($amount) || ! preg_match('/\A[0-9]{1,8}(?:[,.][0-9]{1,2})?\z/', $amount)) {
            return null;
        }

        $parts = explode('.', str_replace(',', '.', $amount), 2);

        return (int) $parts[0] * 100 + (int) str_pad($parts[1] ?? '', 2, '0');
    }
}
