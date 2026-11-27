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
      <a class="login" href="{{ route('login.phone') }}">Войти</a>
    </header>

    <main>
      <h1>Добрый день, Иван</h1>

      <section class="balance-card" aria-label="Счёт Business">
        <div class="balance-card__info">
          <p>Business</p>
          <strong>357,92₽</strong>
        </div>
        <img src="{{ asset('assets/322f7d233a0315a1ff9078c919086508d140242a.png') }}" alt="Карта Pig Bank">
      </section>

      <div class="dashboard-grid">
        <section class="operations-card">
          <h2>Операции по счету в марте</h2>
          <div class="operations-card__content">
            <ul class="tags" aria-label="Категории расходов">
              <li class="tag tag--pink">Цифровые товары 13 000₽</li>
              <li class="tag tag--rose">Супермаркеты 6 400₽</li>
              <li class="tag tag--yellow">Такси 3 000₽</li>
              <li class="tag tag--violet">Одежда и обувь 2 420₽</li>
              <li class="tag tag--lilac">Цифровые товары 1 600₽</li>
              <li class="tag tag--gray">Остальное 1 600₽</li>
            </ul>
            <div class="donut" aria-label="Итого трат 26 395 рублей">
              <div class="donut__center">
                <strong>26 395 ₽</strong>
                <span>Траты</span>
              </div>
            </div>
          </div>
        </section>

        <aside class="deposit-promo">
          <div class="deposit-promo__image">
            <img src="{{ asset('assets/7448000ae98bdd974a46737fdfd0d2b773be8eaf.png') }}" alt="Помощник Pig Bank">
          </div>
          <h2>Открыть вклад</h2>
          <p>Поможем откладывать по чуть-чуть<br>и копить регулярно</p>
        </aside>

        <section class="details-card">
          <h2>Реквизиты</h2>
          <dl>
            <dt>Получатель</dt>
            <dd>Иван Иван Иванович</dd>
            <dt>Номер счёта</dt>
            <dd>4000 7000 7000 8000 3000</dd>
            <dt>БИК</dt>
            <dd>004 005 004</dd>
            <dt>Банк получателя</dt>
            <dd>АО "ПигБанк"</dd>
            <dt>Корр. счёт</dt>
            <dd>3000 1000 1000 5000 0004</dd>
            <dt>ИНН</dt>
            <dd>7000 1000 70</dd>
            <dt>КПП</dt>
            <dd>770 100 700</dd>
            <dt>Номер договора</dt>
            <dd>5000 4008 21</dd>
          </dl>
        </section>
      </div>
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
