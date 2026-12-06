@php
  $title = isset($details['id']) ? $type->label() . ' — заявка № ' . $details['id'] : 'Подтверждение заявки · ' . $type->label();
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
  @include('partials.topbar')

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
        <a href="{{ route('account', ['product' => $type->value]) }}#my-applications">К моим заявкам</a>
        <a href="{{ $calculatorUrl }}">Повторить заявку</a>
        @if ($details['status'] === 'NEW')
          <form action="{{ $type->clientRoute('cancel', $details['id']) }}" method="post">
            @csrf
            <button type="submit" class="application-cancel">Отменить заявку</button>
          </form>
        @endif
      </div>
      @include('applications.history')
    @endisset
  </main>
</body>
</html>
