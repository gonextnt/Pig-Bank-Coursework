<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank — @yield('title')</title>
  <link rel="stylesheet" href="{{ asset('private.css') }}">
  <link rel="stylesheet" href="{{ asset('section-tabs.css') }}">
</head>
<body class="staff-page">
  @include('partials.topbar')
  <main class="application-summary staff-panel">
    <nav class="section-tabs" aria-label="Кабинет сотрудника">
      <a href="{{ route('staff.account') }}" @if(Route::is('staff.account', 'staff.applications.*')) aria-current="page" @endif>Очередь заявок</a>
      <a href="{{ route('staff.terms.index') }}" @if(Route::is('staff.terms.*')) aria-current="page" @endif>Условия</a>
    </nav>
    <h1>@yield('title')</h1>
    @if (session('application_notice'))
      <p class="application-notice" role="status">{{ session('application_notice') }}</p>
    @endif
    @yield('content')
  </main>
</body>
</html>
