@php
  $loan = $type === 'loan';
  $section = $loan ? 'credits' : 'deposits';
  $title = $loan ? 'Кредиты' : 'Вклады';
  $kind = $loan ? 'кредита' : 'вклада';
  $format = fn ($kopecks) => number_format($kopecks / 100, 2, ',', ' ') . ' ₽';
@endphp

<section class="section {{ $section }}" id="{{ $section }}">
  <div class="section-title">
    <h2>{{ $title }}</h2>
    <p>Актуальные условия {{ $kind }} {{ $segment === 'BUSINESS' ? 'для бизнеса' : 'для частных лиц' }}.</p>
  </div>

  @if ($selected === \App\Models\ProductType::from($type) && session('application_notice'))
    <p class="application-notice" role="alert">{{ session('application_notice') }}</p>
  @endif

  @if ($offer)
    @php
      ['product' => $product, 'terms' => $terms, 'amount' => $amount, 'term' => $term, 'estimate' => $estimate, 'errors' => $calculationErrors] = $offer;
    @endphp
    <div class="{{ $loan ? 'credit-layout' : 'deposit-layout' }}">
      @if ($loan)
        @include('offers.result')
      @endif

      <article class="calc-card calc-card--{{ $loan ? 'credit' : 'deposit' }}">
        <h3>{{ $product->name }}</h3>
        <form class="deposit-calculator" method="get" data-calculator data-version="{{ $terms->version }}"
              action="{{ route($segment === 'BUSINESS' ? 'business' : 'deposits.show') }}#{{ $section }}">
          <input type="hidden" name="product" value="{{ $type }}">
          <input type="hidden" name="segment" value="{{ $segment }}">
          <label class="calculator-field" for="{{ $type }}-amount">
            <strong>Сумма {{ $kind }}, ₽</strong>
            <input id="{{ $type }}-amount" name="amount" type="text" inputmode="decimal" maxlength="11" required
                   value="{{ $amount }}" aria-describedby="{{ $type }}-amount-range {{ $type }}-amount-error"
                   aria-invalid="{{ $calculationErrors->has('amount') ? 'true' : 'false' }}">
            <span id="{{ $type }}-amount-range">{{ $format($terms->min_amount_kopecks) }} – {{ $format($terms->max_amount_kopecks) }}</span>
            <span id="{{ $type }}-amount-error" class="calculator-error" @if(!$calculationErrors->has('amount')) hidden @endif>{{ $calculationErrors->first('amount') }}</span>
          </label>
          <label class="calculator-field" for="{{ $type }}-term">
            <strong>Срок {{ $kind }}, мес.</strong>
            <input id="{{ $type }}-term" name="term" type="number" min="{{ $terms->min_term_months }}"
                   max="{{ $terms->max_term_months }}" step="1" required value="{{ $term }}"
                   aria-describedby="{{ $type }}-term-range {{ $type }}-term-error"
                   aria-invalid="{{ $calculationErrors->has('term') ? 'true' : 'false' }}">
            <span id="{{ $type }}-term-range">{{ $terms->min_term_months }}–{{ $terms->max_term_months }} мес.</span>
            <span id="{{ $type }}-term-error" class="calculator-error" @if(!$calculationErrors->has('term')) hidden @endif>{{ $calculationErrors->first('term') }}</span>
          </label>
          <div class="calculator-actions">
            <button type="submit">Рассчитать</button>
            @if (!auth()->check() || auth()->user()->role === \App\Models\User::ROLE_CLIENT)
              <button type="submit" data-apply formaction="{{ route('applications.confirm') }}">Подать заявку</button>
            @endif
          </div>
        </form>
        <img src="{{ asset('assets/business/' . ($loan ? 'e4d38c4c8a8cb1da17ada51d45c6778d4f54f538.png' : 'a8eb48e24dc624b80e703845be511a2affd8a82a.png')) }}" alt="">
      </article>

      @unless ($loan)
        @include('offers.result')
      @endunless
    </div>
  @else
    <p>Условия пока не опубликованы.</p>
  @endif
</section>
