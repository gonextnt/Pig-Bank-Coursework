@php
  $rate = rtrim(rtrim(number_format($details['rate_bps'] / 100, 2, ',', ' '), '0'), ',');
  $money = static fn ($kopecks) => number_format($kopecks / 100, 2, ',', ' ') . ' ₽';
@endphp
<dl class="application-details">
  @isset($details['id'])
    <div><dt>Статус</dt><dd>{{ __('applications.status.' . ($details['status'] ?? 'UNKNOWN')) }}</dd></div>
  @endisset
  <div><dt>Сумма вклада</dt><dd>{{ $money($details['amount_kopecks']) }}</dd></div>
  <div><dt>Срок вклада</dt><dd>{{ $details['term_months'] }} мес.</dd></div>
  <div><dt>Годовая ставка</dt><dd>{{ $rate }} %</dd></div>
  <div><dt>Расчётный доход</dt><dd>{{ $money($details['income_kopecks']) }}</dd></div>
  @isset($details['total_kopecks'])
    <div><dt>Итоговая сумма</dt><dd>{{ $money($details['total_kopecks']) }}</dd></div>
  @endisset
</dl>
