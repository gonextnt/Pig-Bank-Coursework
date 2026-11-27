<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Личный кабинет</title>
  <link rel="stylesheet" href="{{ asset('account.css') }}">
</head>
<body>
  <div class="page-shell">
    <header class="topbar">
      <nav class="topbar__nav" aria-label="Главная навигация">
        <a href="{{ route('home.legacy') }}">Главная</a>
        <a href="{{ route('deposits.show') }}">Частным лицам</a>
        <a href="{{ route('business') }}">Бизнесу</a>
      </nav>
      <a class="logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
      <form class="logout-form" method="post" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="login">Выйти</button>
      </form>
    </header>

    <main>
      @php
        $employee = session('auth_role') === \App\Models\User::ROLE_EMPLOYEE;
      @endphp
      <h1>{{ $employee ? 'Кабинет сотрудника' : 'Кабинет клиента' }}</h1>

      <section class="balance-card cabinet-profile" aria-label="Профиль">
        <div class="balance-card__info">
          <p>{{ auth()->user()->full_name }}</p>
          @unless ($employee)
            <a href="{{ route('deposits.show') }}#deposits">Посмотреть вклады</a>
          @endunless
        </div>
        <img src="{{ asset('assets/322f7d233a0315a1ff9078c919086508d140242a.png') }}" alt="">
      </section>

      @isset($applications)
        @include('applications.list')
      @endisset
    </main>

    <footer class="footer">
      <div class="footer__left">
        <a class="logo footer__logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
        <div>
          <p>Все права защищены, 2026 - 2026</p>
          <small>Политика конфиденциальности</small>
        </div>
      </div>
      <div class="footer__right">
        <nav class="footer__nav" aria-label="Навигация в подвале">
          <a href="{{ route('home.legacy') }}">Главная</a>
          <a href="{{ route('deposits.show') }}">Частным лицам</a>
          <a href="{{ route('business') }}">Бизнесу</a>
        </nav>
        <address>
          +7 (900) 000-00-00<br>
          <span>г. Томск, улица Герцена 18</span>
        </address>
      </div>
    </footer>
  </div>
</body>
</html>
