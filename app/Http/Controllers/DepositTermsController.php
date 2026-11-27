<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DepositTermsController extends Controller
{
    public function show(): View
    {
        $terms = DB::table('deposit_terms')
            ->join('deposits', 'deposit_terms.deposit_id', '=', 'deposits.id')
            ->where('deposits.code', 'standard')
            ->orderByDesc('deposit_terms.version')
            ->first([
                'deposits.name',
                'deposit_terms.rate_bps',
                'deposit_terms.min_amount_kopecks',
                'deposit_terms.max_amount_kopecks',
                'deposit_terms.min_term_months',
                'deposit_terms.max_term_months',
            ]);

        return view('private', ['terms' => $terms]);
    }
}
