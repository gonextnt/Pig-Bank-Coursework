<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Бизнесу</title>
  <link rel="stylesheet" href="{{ asset('business.css') }}">
</head>
<body>
  <header class="topbar">
    <nav class="topbar__nav" aria-label="Главная навигация">
      <a href="{{ route('home.legacy') }}">Главная</a>
      <a href="{{ route('deposits.show') }}">Частным лицам</a>
      <a href="{{ route('business') }}" aria-current="page">Бизнесу</a>
    </nav>
    <a class="logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
    @auth
      <a class="login" href="{{ route('cabinet') }}">Кабинет</a>
    @else
      <a class="login" href="{{ route('login.phone') }}">Войти</a>
    @endauth
  </header>

  <main>
    <section class="business-hero">
      <div class="business-hero__content">
        <h1>Pig <span>bank</span></h1>
        <p>Для бизнеса</p>
        <a href="#deposits">Открыть счёт</a>
      </div>
      <div class="business-hero__art" aria-label="Pig Bank для бизнеса">
        <img class="hero-coin hero-coin--top" src="{{ asset('assets/business/0650de4b311ac8bc6d924da4c96c969aa8fd5bd1.png') }}" alt="">
        <img class="hero-coin hero-coin--left" src="{{ asset('assets/business/8b233e73ccf114d3ddeda65f223b63125849c3c4.png') }}" alt="">
        <img class="hero-coin hero-coin--right" src="{{ asset('assets/business/b7286f3106a64d8594e8d1ee4ade657c94f648da.png') }}" alt="">
        <img class="hero-pig" src="{{ asset('assets/business/371e60d268f8507596e38f43b424365ca56a9b45.png') }}" alt="Розовая копилка Pig Bank">
      </div>
    </section>

    <section class="section deposits" id="deposits">
      <div class="section-title">
        <h2>Вклады</h2>
        <p>Математика вашей выгоды в реальном времени.</p>
      </div>

      <div class="deposit-layout">
        <article class="calc-card calc-card--deposit">
          <h3>Рассчитайте свой вклад</h3>
          <p>Настройте параметры вклада и узнайте, сколько заработает ваша «копилка» к концу срока. И главное - никаких скрытых условий.</p>

          <label class="range-field">
            <span>Сумма вклада</span>
            <b>30 000 ₽</b>
            <input type="range" min="1000" max="10000000" value="30000">
          </label>
          <div class="range-scale">
            <span>1 000 ₽</span>
            <span>10 000 000 ₽</span>
          </div>

          <label class="range-field">
            <span>Срок вклада</span>
            <b>36 месяцев</b>
            <input type="range" min="1" max="36" value="36">
          </label>
          <div class="range-scale range-scale--months">
            <span>1 мес.</span>
            <span>3 мес.</span>
            <span>6 мес.</span>
            <span>9 мес.</span>
            <span>12 мес.</span>
            <span>18 мес.</span>
            <span>24 мес.</span>
            <span>30 мес.</span>
            <span>36 мес.</span>
          </div>

          <img src="{{ asset('assets/business/a8eb48e24dc624b80e703845be511a2affd8a82a.png') }}" alt="">
        </article>

        <article class="offer-card">
          <h3>Наше предложение</h3>
          <p>Расчет является предварительным.</p>
          <ul>
            <li><span>Ставка в год</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Мин. гарантированная ставка</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Доход по вкладу</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Сумма в конце срока</span><b>36 720 ₽</b><b>37 650 ₽</b></li>
          </ul>
          <a href="{{ route('account') }}">Оформить вклад</a>
        </article>
      </div>
    </section>

    <section class="section credits">
      <div class="section-title">
        <h2>Кредиты</h2>
        <p>Идеально для тех, кому деньги нужны «в моменте».</p>
      </div>

      <div class="credit-layout">
        <article class="offer-card offer-card--credit">
          <h3>Наше предложение</h3>
          <p>Расчет является предварительным.</p>
          <ul>
            <li><span>Ставка в год</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Мин. гарантированная ставка</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Ежемесячный платеж</span><b>5.0%</b><b>8.5%</b></li>
            <li><span>Сумма к возврату</span><b>36 720 ₽</b><b>37 650 ₽</b></li>
          </ul>
          <a href="#">Оформить кредит</a>
        </article>
        <article class="calc-card calc-card--credit">
          <h3>Рассчитайте свой кредит</h3>
          <p>Рассчитайте параметры кредита и получите одобрение онлайн. Без лишних бумаг и долгих ожиданий.</p>

          <label class="range-field">
            <span>Сумма кредита</span>
            <b>30 000 ₽</b>
            <input type="range" min="1000" max="10000000" value="30000">
          </label>
          <div class="range-scale">
            <span>1 000 ₽</span>
            <span>10 000 000 ₽</span>
          </div>

          <label class="range-field">
            <span>Срок кредита</span>
            <b>36 месяцев</b>
            <input type="range" min="1" max="36" value="36">
          </label>
          <div class="range-scale range-scale--months">
            <span>1 мес.</span>
            <span>3 мес.</span>
            <span>6 мес.</span>
            <span>9 мес.</span>
            <span>12 мес.</span>
            <span>18 мес.</span>
            <span>24 мес.</span>
            <span>30 мес.</span>
            <span>36 мес.</span>
          </div>

          <img src="{{ asset('assets/business/e4d38c4c8a8cb1da17ada51d45c6778d4f54f538.png') }}" alt="">
        </article>
      </div>
    </section>

    <section class="section business-app">
      <div class="section-title">
        <h2>Ваша копилка стала умнее</h2>
        <p>Платежи, аналитика и поддержка бизнеса в одном приложении.</p>
      </div>

      <article class="app-panel">
        <div class="phones">
          <img class="phones__front" src="{{ asset('assets/business/bfad3157f0e195f853aefe902e33bd3fe220e970.png') }}" alt="Приложение Pig Bank">
          <img class="phones__back" src="{{ asset('assets/business/ea0f6e1d776b05692f84b63e68d6cbc2f41c304b.png') }}" alt="Операции Pig Bank">
          <img class="phones__coin" src="{{ asset('assets/business/fdc117716e0661a11664e0efa15dc8d2fedc5fcd.png') }}" alt="">
        </div>
        <div class="app-panel__text">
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
