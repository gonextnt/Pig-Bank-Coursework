<article class="offer-card {{ $loan ? 'offer-card--credit' : '' }}" id="{{ $type }}-result">
  <h3>{{ $loan ? 'Платёж по кредиту' : 'Проценты по вкладу' }}</h3>
  <ul aria-live="polite">
    <li><span>Годовая ставка</span><b>{{ rtrim(rtrim(number_format($terms->rate_bps / 100, 2, ',', ''), '0'), ',') }} %</b></li>
    @foreach ($loan
      ? ['payment' => 'Ежемесячный платёж', 'overpayment' => 'Переплата', 'total' => 'Сумма к возврату']
      : ['income' => 'Предварительный доход', 'total' => 'Итоговая сумма'] as $key => $label)
      <li><span>{{ $label }}</span><b data-estimate="{{ $key }}">{{ $estimate ? $format($estimate[$key]) : '—' }}</b></li>
    @endforeach
  </ul>
  <p>{{ $loan ? 'Расчёт предварительный. Платежи аннуитетные. Последний платёж может отличаться из-за округления.' : 'Проценты начисляются на сумму вклада пропорционально сроку. Капитализация не применяется.' }}</p>
  <p data-result-status role="status" hidden></p>
</article>
