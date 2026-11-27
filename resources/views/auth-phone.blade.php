<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Авторизация</title>
  <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body>
  <main class="auth-page">
    <a class="auth-logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
    <a class="auth-close" href="{{ route('home.legacy') }}" aria-label="Закрыть">×</a>

    <section class="auth-card" aria-labelledby="phone-title">
      <h1 id="phone-title">Войти в Pig <span>bank</span></h1>
      <form class="auth-phone-form" action="{{ route('login.verify') }}">
        <label class="phone-field">
          <span>+7</span>
          <input type="tel" name="phone" inputmode="tel" placeholder="(000) 00-00-00" aria-label="Номер телефона">
        </label>
        <a class="auth-submit" href="{{ route('login.verify') }}" aria-label="Продолжить">›</a>
      </form>
    </section>
  </main>
</body>
</html>
