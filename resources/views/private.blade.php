<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - {{ $segment === 'BUSINESS' ? 'Бизнесу' : 'Частным лицам' }}</title>
  <link rel="stylesheet" href="{{ asset('private.css') }}">
  <script src="{{ asset('offer-calculator.js') }}" defer></script>
</head>
<body>
  @include('partials.topbar')

  <main>
    <section @class(['business-hero', 'business-hero--dark' => $segment === 'BUSINESS'])>
      <div class="business-hero__content">
        <h1>Pig <span>bank</span></h1>
        <p>{{ $segment === 'BUSINESS' ? 'Для бизнеса' : 'Для частных лиц' }}</p>
        <a href="#deposits">Посмотреть условия</a>
      </div>
      <div class="business-hero__art" aria-label="Pig Bank {{ $segment === 'BUSINESS' ? 'для бизнеса' : 'для частных лиц' }}">
        <img class="hero-coin hero-coin--top" src="{{ asset('assets/business/0650de4b311ac8bc6d924da4c96c969aa8fd5bd1.png') }}" alt="">
        <img class="hero-coin hero-coin--left" src="{{ asset('assets/business/8b233e73ccf114d3ddeda65f223b63125849c3c4.png') }}" alt="">
        <img class="hero-coin hero-coin--right" src="{{ asset('assets/business/b7286f3106a64d8594e8d1ee4ade657c94f648da.png') }}" alt="">
        <img class="hero-pig" src="{{ asset('assets/business/371e60d268f8507596e38f43b424365ca56a9b45.png') }}" alt="Розовая копилка Pig Bank">
      </div>
    </section>

    @include('offers.section', ['type' => 'deposit', 'offer' => $offers['deposit']])
    @include('offers.section', ['type' => 'loan', 'offer' => $offers['loan']])
  </main>

  @include('partials.footer')
</body>
</html>
