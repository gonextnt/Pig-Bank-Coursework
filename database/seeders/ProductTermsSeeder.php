<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\LoanProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductTermsSeeder extends Seeder
{
    public function run(): void
    {
        $limits = [
            'min_amount_kopecks' => 100000,
            'max_amount_kopecks' => 1000000000,
            'min_term_months' => 1,
            'max_term_months' => 36,
        ];

        $products = [
            [Deposit::class, 'standard', 'Стандартный вклад', 'PERSONAL', 1500],
            [Deposit::class, 'business', 'Вклад для бизнеса', 'BUSINESS', 850],
            [LoanProduct::class, 'personal', 'Кредит для частных лиц', 'PERSONAL', 1900],
            [LoanProduct::class, 'business', 'Кредит для бизнеса', 'BUSINESS', 1700],
        ];

        DB::transaction(function () use ($products, $limits) {
            foreach ($products as [$model, $code, $name, $segment, $rate]) {
                $product = $model::firstOrCreate(['code' => $code], ['name' => $name, 'segment' => $segment]);
                $product->terms()->firstOrCreate(['version' => 1], $limits + ['rate_bps' => $rate]);
            }
        }, 3);
    }
}
