<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffTermsController extends Controller
{
    public function index(): View
    {
        $products = [];
        foreach (ProductType::cases() as $type) {
            $products[$type->value] = $type->products()->with('currentTerms')->orderBy('id')->get();
        }

        return view('staff.terms', compact('products'));
    }

    public function store(Request $request, ProductType $type, int $product): RedirectResponse
    {
        $request->session()->flash('terms_form', $type->value.'-'.$product);
        $data = $request->validate([
            'rate' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
            'min_amount' => ['required', 'numeric', 'decimal:0,2', 'between:1,10000000'],
            'max_amount' => ['required', 'numeric', 'decimal:0,2', 'gte:min_amount', 'max:10000000'],
            'min_term' => ['required', 'integer', 'between:1,36'],
            'max_term' => ['required', 'integer', 'gte:min_term', 'max:36'],
        ], [], [
            'rate' => 'годовая ставка', 'min_amount' => 'минимальная сумма',
            'max_amount' => 'максимальная сумма', 'min_term' => 'минимальный срок',
            'max_term' => 'максимальный срок',
        ]);

        DB::transaction(function () use ($request, $type, $product, $data) {
            $offer = $type->products()->lockForUpdate()->findOrFail($product);
            $offer->terms()->create([
                'version' => ($offer->currentTerms?->version ?? 0) + 1,
                'rate_bps' => (int) round($data['rate'] * 100),
                'min_amount_kopecks' => (int) round($data['min_amount'] * 100),
                'max_amount_kopecks' => (int) round($data['max_amount'] * 100),
                'min_term_months' => $data['min_term'],
                'max_term_months' => $data['max_term'],
                'published_by' => $request->user()->id,
            ]);
        }, 3);

        return to_route('staff.terms.index')->with('application_notice', 'Новая версия условий опубликована.');
    }
}
