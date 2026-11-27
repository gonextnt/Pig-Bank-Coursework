<?php

namespace App\Http\Controllers;

use App\Services\DepositOffer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepositTermsController extends Controller
{
    public function show(Request $request, DepositOffer $offer): View|JsonResponse
    {
        $terms = $offer->current();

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

        $calculation = $offer->calculate($terms, $amount, $term);
        $estimate = $calculation['estimate'];

        if ($request->expectsJson()) {
            return response()->json([
                'version' => (int) $terms->version,
                'estimate' => $estimate,
                'errors' => $calculation['errors']->toArray(),
            ], $estimate === null ? 422 : 200)->header('Cache-Control', 'no-store');
        }

        return view('private', [
            'terms' => $terms,
            'amount' => is_string($amount) ? $amount : '',
            'term' => is_string($term) ? $term : '',
            'estimate' => $estimate,
            'calculationErrors' => $calculation['errors'],
        ]);
    }
}
