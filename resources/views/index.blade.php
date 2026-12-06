<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
  @include('partials.topbar')

  <main>
    <section class="hero">
      <h1>Pig <span>bank</span></h1>
      <p>Учебный сервис заявок на вклады и кредиты.</p>

      <div class="hero-art" aria-label="Копилка Pig Bank">
        <img class="hero-art__coin hero-art__coin--top" src="{{ asset('assets/0650de4b311ac8bc6d924da4c96c969aa8fd5bd1.png') }}" alt="">
        <img class="hero-art__coin hero-art__coin--left" src="{{ asset('assets/0ecd9378953dcd86683dfd8b85cd398d08fb73fa.png') }}" alt="">
        <img class="hero-art__coin hero-art__coin--right" src="{{ asset('assets/b7286f3106a64d8594e8d1ee4ade657c94f648da.png') }}" alt="">
        <img class="hero-art__pig" src="{{ asset('assets/371e60d268f8507596e38f43b424365ca56a9b45.png') }}" alt="Розовая копилка">
        <a class="hero-art__button" href="{{ route('deposits.show') }}">Посмотреть условия</a>
      </div>
    </section>

    <section class="benefits section">
      <div class="section-title">
        <h2>Вклады и кредиты</h2>
      </div>
      <div class="benefits-grid">
        <article class="benefit-card">
          <h3><a href="{{ route('deposits.show') }}#deposits">Вклады</a></h3>
          <p>Посмотрите условия, рассчитайте доход и подайте заявку.</p>
        </article>
        <article class="benefit-card">
          <h3><a href="{{ route('deposits.show') }}#credits">Кредиты</a></h3>
          <p>Рассчитайте ежемесячный платёж и переплату.</p>
        </article>
        <article class="benefit-card">
          <h3><a href="{{ route('business') }}">Для бизнеса</a></h3>
          <p>Посмотрите условия вкладов и кредитов для бизнеса.</p>
        </article>
      </div>
    </section>
  </main>

  @include('partials.footer')
</body>
</html>
