@php
  $title = isset($details['id']) ? 'Заявка № ' . $details['id'] : 'Подтверждение заявки';
  $rate = rtrim(rtrim(number_format($details['rate_bps'] / 100, 2, ',', ' '), '0'), ',');
  $money = static fn ($kopecks) => number_format($kopecks / 100, 2, ',', ' ') . ' ₽';
@endphp
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank — {{ $title }}</title>
  <link rel="stylesheet" href="{{ asset('private.css') }}">
</head>
<body>
  <header class="topbar">
    <nav class="topbar__nav" aria-label="Главная навигация">
      <a href="{{ route('home.legacy') }}">Главная</a>
      <a href="{{ route('deposits.show') }}">Частным лицам</a>
      <a href="{{ route('business') }}">Бизнесу</a>
    </nav>
    <a class="logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
    <a class="login" href="{{ route('account') }}">Кабинет</a>
  </header>

  <main class="application-summary">
    <h1>{{ $title }}</h1>
    @if (session('application_notice'))
      <p class="application-notice" role="alert">{{ session('application_notice') }}</p>
    @endif

    <dl class="application-details">
      @if (isset($details['id']))
        <div><dt>Статус</dt><dd>{{ $details['status'] === 'NEW' ? 'Новая' : $details['status'] }}</dd></div>
      @endif
      <div><dt>Сумма вклада</dt><dd>{{ $money($details['amount_kopecks']) }}</dd></div>
      <div><dt>Срок вклада</dt><dd>{{ $details['term_months'] }} мес.</dd></div>
      <div><dt>Годовая ставка</dt><dd>{{ $rate }} %</dd></div>
      <div><dt>Расчётный доход</dt><dd>{{ $money($details['income_kopecks']) }}</dd></div>
      <div><dt>Итоговая сумма</dt><dd>{{ $money($details['total_kopecks']) }}</dd></div>
    </dl>

    @isset($confirmationToken)
      <form class="calculator-actions" action="{{ route('applications.store') }}" method="post">
        @csrf
        <input type="hidden" name="confirmation_token" value="{{ $confirmationToken }}">
        <button type="submit">Подтвердить заявку</button>
        <a href="{{ $calculatorUrl }}">Изменить сумму и срок</a>
      </form>
    @else
      <div class="calculator-actions"><a href="{{ route('account') }}">Вернуться в кабинет</a></div>
    @endisset
  </main>
</body>
</html>
