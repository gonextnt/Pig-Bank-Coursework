<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
  <header class="topbar">
    <nav class="topbar__nav" aria-label="Главная навигация">
      <a href="{{ route('home.legacy') }}">Главная</a>
      <a href="{{ route('deposits.show') }}">Частным лицам</a>
      <a href="{{ route('business') }}">Бизнесу</a>
    </nav>
    <a class="logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
    @auth
      <a class="login" href="{{ route('cabinet') }}">Кабинет</a>
    @else
      <a class="login" href="{{ route('login.phone') }}">Войти</a>
    @endauth
  </header>

  <main>
    <section class="hero">
      <h1>Pig <span>bank</span></h1>
      <p>Ваш надёжный финансовый партнёр.</p>

      <div class="hero-art" aria-label="Копилка Pig Bank">
        <img class="hero-art__coin hero-art__coin--top" src="{{ asset('assets/0650de4b311ac8bc6d924da4c96c969aa8fd5bd1.png') }}" alt="">
        <img class="hero-art__coin hero-art__coin--left" src="{{ asset('assets/0ecd9378953dcd86683dfd8b85cd398d08fb73fa.png') }}" alt="">
        <img class="hero-art__coin hero-art__coin--right" src="{{ asset('assets/b7286f3106a64d8594e8d1ee4ade657c94f648da.png') }}" alt="">
        <img class="hero-art__pig" src="{{ asset('assets/371e60d268f8507596e38f43b424365ca56a9b45.png') }}" alt="Розовая копилка">
        <a class="hero-art__button" href="#">Открыть счёт</a>
      </div>
    </section>

    <section class="news section">
      <div class="section-title">
        <h2>Будьте в курсе</h2>
        <p>Актуальные предложения, новые функции приложения и<br>важные события из жизни банка.</p>
      </div>

      <div class="news-grid">
        <article class="ai-card">
          <div class="dots" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
          <div class="ai-card__text">
            <h3>Питти, готов помочь<br>тебе в любой момент.</h3>
            <p>Наш умный AI - ассистент,<br>Питти, станет твоим личным<br>бухгалтером.</p>
            <div class="round-buttons">
              <button class="round-buttons__prev" type="button" aria-label="Предыдущая новость"></button>
              <button class="round-buttons__next" type="button" aria-label="Следующая новость"></button>
            </div>
          </div>
          <img src="{{ asset('assets/7448000ae98bdd974a46737fdfd0d2b773be8eaf.png') }}" alt="Питти">
        </article>

        <div class="side-news">
          <article class="mini-card mini-card--dark">
            <p>Рассказываем,<br>как накопить.</p>
            <img src="{{ asset('assets/1b5b411318fc920f1cfe96a0b0f027890ed1c073.png') }}" alt="">
          </article>
          <article class="mini-card mini-card--pink">
            <p>Как включить<br>уведомления?</p>
            <div class="notifications" aria-hidden="true">
              <span>За покупку начислено 500 баллов</span>
              <span>Спасибо, что выбрали нас</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="benefits section">
      <div class="section-title">
        <h2>Наши преимущества</h2>
        <p>Банкинг нового поколения в вашем кармане.</p>
      </div>

      <div class="benefits-grid">
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-percent.svg') }}" alt=""></span>
          <h3>Выгодный процент</h3>
          <p>Начисляем повышенный доход на остаток по карте каждый месяц.</p>
        </article>
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-ai.svg') }}" alt=""></span>
          <h3>AI - Бухгалтер</h3>
          <p>Питти станет вашим личным экономистом, бухгалтером. Он поможет вам копить.</p>
        </article>
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-calendar.svg') }}" alt=""></span>
          <h3>Льготный период</h3>
          <p>Используйте кредитные средства до 120 дней без уплаты процентов.</p>
        </article>
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-cashback.svg') }}" alt=""></span>
          <h3>Быстрый кэшбэк</h3>
          <p>Начисление вознаграждения происходит сразу после подтверждения операции.</p>
        </article>
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-payments.svg') }}" alt=""></span>
          <h3>Бесшовные платежи</h3>
          <p>Оплачивайте покупки смартфоном или QR-кодом быстро и безопасно.</p>
        </article>
        <article class="benefit-card">
          <span class="icon" aria-hidden="true"><img src="{{ asset('assets/icons/benefit-support.svg') }}" alt=""></span>
          <h3>Поддержка 24/7</h3>
          <p>Наши специалисты на связи в чате и по телефону в любое время.</p>
        </article>
      </div>
    </section>

    <section class="aesthetic section">
      <div class="section-title">
        <h2>Ваша новая эстетика</h2>
        <p>Карта, в которой безупречный минимализм встречается с<br>максимальными финансовыми привилегиями.</p>
      </div>

      <article class="card-showcase">
        <div class="card-showcase__text">
          <h3>Познакомьтесь с своей<br>новой картой</h3>
          <p>Управляйте финансами с выгодой.<br>Получайте кэшбэк до 30% у партнёров,<br>бесплатное обслуживание и переводы без<br>комиссий</p>
          <a href="#">Получить карту</a>
        </div>
        <img class="card-showcase__art" src="{{ asset('assets/70196744dba0c26785cf313fc74000e813b2dfa3.png') }}" alt="Карта Pig Bank">
      </article>
    </section>

    <section class="smart section">
      <div class="section-title">
        <h2>Ваша копилка стала умнее</h2>
        <p>Полная аналитика ваших финансов, мгновенные платежи и поддержка 24/7 в<br>вашем смартфоне.</p>
      </div>

      <article class="app-card">
        <div class="phone-art">
          <img class="phone-art__front" src="{{ asset('assets/bfad3157f0e195f853aefe902e33bd3fe220e970.png') }}" alt="Главный экран приложения">
          <img class="phone-art__back" src="{{ asset('assets/ea0f6e1d776b05692f84b63e68d6cbc2f41c304b.png') }}" alt="Экран платежей">
          <img class="phone-art__coin" src="{{ asset('assets/fdc117716e0661a11664e0efa15dc8d2fedc5fcd.png') }}" alt="">
        </div>
        <div class="app-card__text">
          <h3>Мобильное приложение<br>Pig Банка</h3>
          <p>Управляйте кэшбэком, открывайте вклады<br>и следите за ростом накоплений в<br>реальном времени.</p>
          <div class="stores" aria-label="Скачать приложение">
            <a href="#"><span class="store-icon" aria-hidden="true"><img src="{{ asset('assets/icons/store-android.svg') }}" alt=""></span>android</a>
            <a href="#"><span class="store-icon" aria-hidden="true"><img src="{{ asset('assets/icons/store-ios.svg') }}" alt=""></span>iOS</a>
            <a href="#"><span class="store-icon" aria-hidden="true"><img src="{{ asset('assets/icons/store-appgalery.svg') }}" alt=""></span>AppGallery</a>
          </div>
        </div>
      </article>
    </section>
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
</body>
</html>
