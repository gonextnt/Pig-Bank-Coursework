<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Частным лицам</title>
  <link rel="stylesheet" href="{{ asset('private.css') }}">
  <script src="{{ asset('deposit-calculator.js') }}" defer></script>
</head>
<body>
  <header class="topbar">
    <nav class="topbar__nav" aria-label="Главная навигация">
      <a href="{{ route('home.legacy') }}">Главная</a>
      <a href="{{ route('deposits.show') }}" aria-current="page">Частным лицам</a>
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
    <section class="business-hero">
      <div class="business-hero__content">
        <h1>Pig <span>bank</span></h1>
        <p>Для частных лиц</p>
        <a href="#deposits">Посмотреть условия</a>
      </div>
      <div class="business-hero__art" aria-label="Pig Bank Для частных лиц">
        <img class="hero-coin hero-coin--top" src="{{ asset('assets/business/0650de4b311ac8bc6d924da4c96c969aa8fd5bd1.png') }}" alt="">
        <img class="hero-coin hero-coin--left" src="{{ asset('assets/business/8b233e73ccf114d3ddeda65f223b63125849c3c4.png') }}" alt="">
        <img class="hero-coin hero-coin--right" src="{{ asset('assets/business/b7286f3106a64d8594e8d1ee4ade657c94f648da.png') }}" alt="">
        <img class="hero-pig" src="{{ asset('assets/business/371e60d268f8507596e38f43b424365ca56a9b45.png') }}" alt="Розовая копилка Pig Bank">
      </div>
    </section>

    <section class="section deposits" id="deposits">
      <div class="section-title">
        <h2>Вклады</h2>
        <p>Актуальные условия вклада для частных лиц.</p>
      </div>

      @if (session('application_notice'))
        <p class="application-notice" role="alert">{{ session('application_notice') }}</p>
      @endif

      @if ($terms)
        @php
          $formatAmount = static fn ($kopecks) => number_format($kopecks / 100, $kopecks % 100 === 0 ? 0 : 2, ',', ' ');
          $rate = rtrim(rtrim(number_format($terms->rate_bps / 100, 2, ',', ' '), '0'), ',');
        @endphp
        <div class="deposit-layout">
          <article class="calc-card calc-card--deposit">
            <h3>{{ $terms->name }}</h3>
            <form id="deposit-calculator" class="deposit-calculator" method="get"
                  action="{{ route('deposits.show') }}#deposits"
                  data-rate="{{ $terms->rate_bps }}" data-version="{{ $terms->version }}"
                  data-min-amount="{{ $terms->min_amount_kopecks }}" data-max-amount="{{ $terms->max_amount_kopecks }}">
              <label class="calculator-field" for="deposit-amount">
                <strong>Сумма вклада, ₽</strong>
                <input id="deposit-amount" name="amount" type="text" inputmode="decimal" maxlength="11" required
                       value="{{ $amount }}" aria-describedby="deposit-amount-range deposit-amount-error"
                       aria-invalid="{{ $calculationErrors->has('amount') ? 'true' : 'false' }}">
                <span id="deposit-amount-range">
                  {{ $formatAmount($terms->min_amount_kopecks) }}–{{ $formatAmount($terms->max_amount_kopecks) }} ₽
                </span>
                <span id="deposit-amount-error" class="calculator-error" @if (!$calculationErrors->has('amount')) hidden @endif>{{ $calculationErrors->first('amount') }}</span>
              </label>
              <label class="calculator-field" for="deposit-term">
                <strong>Срок вклада, мес.</strong>
                <input id="deposit-term" name="term" type="number" min="{{ $terms->min_term_months }}"
                       max="{{ $terms->max_term_months }}" step="1" required value="{{ $term }}"
                       aria-describedby="deposit-term-range deposit-term-error"
                       aria-invalid="{{ $calculationErrors->has('term') ? 'true' : 'false' }}">
                <span id="deposit-term-range">{{ $terms->min_term_months }}–{{ $terms->max_term_months }} мес.</span>
                <span id="deposit-term-error" class="calculator-error" @if (!$calculationErrors->has('term')) hidden @endif>{{ $calculationErrors->first('term') }}</span>
              </label>
              <div class="calculator-actions">
                <button type="submit">Рассчитать</button>
                @if (!auth()->check() || session('auth_role') === \App\Models\User::ROLE_CLIENT)
                  <button type="submit" id="deposit-apply" formaction="{{ route('applications.confirm') }}">Подать заявку</button>
                @endif
              </div>
            </form>
            <img src="{{ asset('assets/business/a8eb48e24dc624b80e703845be511a2affd8a82a.png') }}" alt="">
          </article>

          <article class="offer-card">
            <h3>Проценты по вкладу</h3>
            <ul aria-live="polite">
              <li><span>Годовая ставка</span><b>{{ $rate }} %</b></li>
              <li><span>Предварительный доход</span><b id="deposit-income">{{ $estimate ? number_format($estimate['income'] / 100, 2, ',', ' ') . ' ₽' : '—' }}</b></li>
              <li><span>Итоговая сумма</span><b id="deposit-total">{{ $estimate ? number_format($estimate['total'] / 100, 2, ',', ' ') . ' ₽' : '—' }}</b></li>
            </ul>
            <p>Проценты начисляются на сумму вклада пропорционально сроку. Капитализация не применяется.</p>
            <p id="deposit-calculate-status" role="status" hidden></p>
          </article>
        </div>
      @else
        <p>Условия вклада пока не опубликованы.</p>
      @endif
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
