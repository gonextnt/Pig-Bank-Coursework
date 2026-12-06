<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank — @yield('title')</title>
  <link rel="stylesheet" href="{{ asset('private.css') }}">
</head>
<body>
  @include('partials.topbar')
  <main class="application-summary staff-panel">
    <nav class="calculator-actions" aria-label="Кабинет сотрудника">
      <a href="{{ route('staff.account') }}">Очередь заявок</a>
      <a href="{{ route('staff.terms.index') }}">Условия</a>
    </nav>
    <h1>@yield('title')</h1>
    @if (session('application_notice'))
      <p class="application-notice" role="status">{{ session('application_notice') }}</p>
    @endif
    @yield('content')
  </main>
</body>
</html>
