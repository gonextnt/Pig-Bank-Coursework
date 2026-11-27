@php
  $title = isset($details['id']) ? 'Заявка № ' . $details['id'] : 'Подтверждение заявки';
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

    @include('applications.details')

    @isset($confirmationToken)
      <form class="calculator-actions" action="{{ route('applications.store') }}" method="post">
        @csrf
        <input type="hidden" name="confirmation_token" value="{{ $confirmationToken }}">
        <button type="submit">Подтвердить заявку</button>
        <a href="{{ $calculatorUrl }}">Изменить сумму и срок</a>
      </form>
    @else
      <div class="calculator-actions">
        <a href="{{ route('account') }}#my-applications">К моим заявкам</a>
        @if ($details['status'] === 'NEW')
          <form action="{{ route('applications.cancel', $details['id']) }}" method="post">
            @csrf
            <button type="submit" class="application-cancel">Отменить заявку</button>
          </form>
        @endif
      </div>
    @endisset
  </main>
</body>
</html>
