@extends('staff.layout')

@section('title', 'Условия вкладов и кредитов')

@section('content')
  @foreach ($products as $type => $offers)
    @foreach ($offers as $product)
      @php
        $terms = $product->currentTerms;
        $submitted = session('terms_form') === $type . '-' . $product->id;
        $fields = [
          'rate' => ['Годовая ставка, %', '0.01', $terms?->rate_bps / 100],
          'min_amount' => ['Минимальная сумма, ₽', '0.01', $terms?->min_amount_kopecks / 100],
          'max_amount' => ['Максимальная сумма, ₽', '0.01', $terms?->max_amount_kopecks / 100],
          'min_term' => ['Минимальный срок, мес.', '1', $terms?->min_term_months],
          'max_term' => ['Максимальный срок, мес.', '1', $terms?->max_term_months],
        ];
      @endphp
      <section class="staff-record">
        <h2>{{ $product->name }}</h2>
        @if ($terms) <p>Текущая версия № {{ $terms->version }}</p> @endif
        <form method="post" action="{{ route('staff.terms.store', [$type, $product->id]) }}" class="staff-form">
          @csrf
          @foreach ($fields as $name => [$label, $step, $value])
            <label class="calculator-field">{{ $label }}
              <input name="{{ $name }}" type="number" step="{{ $step }}" required value="{{ $submitted ? old($name, $value) : $value }}">
              @if ($submitted)
                @error($name) <span class="calculator-error">{{ $message }}</span> @enderror
              @endif
            </label>
          @endforeach
          <div class="calculator-actions"><button type="submit">Опубликовать новую версию</button></div>
        </form>
      </section>
    @endforeach
  @endforeach
@endsection
