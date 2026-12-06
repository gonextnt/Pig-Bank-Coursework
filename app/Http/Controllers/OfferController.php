<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use App\Services\OfferCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function show(Request $request, OfferCalculator $calculator): View|JsonResponse
    {
        $segment = $request->route('segment', 'PERSONAL');
        $selected = $request->query('product') === 'loan' ? ProductType::Loan : ProductType::Deposit;
        $offers = [];

        foreach (ProductType::cases() as $type) {
            if ($request->expectsJson() && $type !== $selected) {
                continue;
            }

            $product = $type->products()->where('segment', $segment)->with('currentTerms')->first();
            $terms = $product?->currentTerms;

            if (! $terms) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Условия пока не опубликованы.'], 503);
                }

                $offers[$type->value] = null;

                continue;
            }

            $amount = $type === $selected ? $request->query('amount') : null;
            $term = $type === $selected ? $request->query('term') : null;
            if (! $request->expectsJson() && $amount === null && $term === null) {
                $defaultAmount = min(max(3_000_000, $terms->min_amount_kopecks), $terms->max_amount_kopecks);
                $amount = number_format($defaultAmount / 100, 2, ',', '');
                $term = (string) min(max(12, $terms->min_term_months), $terms->max_term_months);
            }

            $calculation = $calculator->calculate($terms, $amount, $term);
            if ($request->expectsJson()) {
                return response()->json([
                    'version' => (int) $terms->version,
                    'estimate' => $calculation['estimate'],
                    'errors' => $calculation['errors']->toArray(),
                ], $calculation['estimate'] === null ? 422 : 200)->header('Cache-Control', 'no-store');
            }

            $offers[$type->value] = [
                'product' => $product,
                'terms' => $terms,
                'amount' => is_string($amount) ? $amount : '',
                'term' => is_string($term) ? $term : '',
                'estimate' => $calculation['estimate'],
                'errors' => $calculation['errors'],
            ];
        }

        return view('private', compact('offers', 'segment', 'selected'));
    }
}
