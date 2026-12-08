<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Личный кабинет</title>
  <link rel="stylesheet" href="{{ asset('account.css') }}">
  <link rel="stylesheet" href="{{ asset('section-tabs.css') }}">
</head>
<body>
  <div class="page-shell">
    @include('partials.topbar')

    <main>
      <h1>Кабинет клиента</h1>

      <section class="balance-card cabinet-profile" aria-label="Профиль">
        <div class="balance-card__info">
          <p>{{ auth()->user()->full_name }}</p>
          <a href="{{ route('deposits.show') }}#deposits">Посмотреть вклады</a>
          <a href="{{ route('deposits.show') }}#credits">Посмотреть кредиты</a>
        </div>
        <img src="{{ asset('assets/322f7d233a0315a1ff9078c919086508d140242a.png') }}" alt="">
      </section>

      @include('applications.list')
    </main>

    @include('partials.footer')
  </div>
</body>
</html>
