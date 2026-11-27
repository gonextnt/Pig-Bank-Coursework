<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pig Bank - Код подтверждения</title>
  <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body>
  <main class="auth-page">
    <a class="auth-logo" href="{{ route('home.legacy') }}">Pig <span>bank</span></a>
    <a class="auth-close" href="{{ route('login.phone') }}" aria-label="Закрыть">×</a>

    <section class="auth-card auth-card--verify" aria-labelledby="verify-title">
      <h1 id="verify-title">Введите код</h1>
      <p>Отправленный на номер +7 900 00-00-00</p>
      <form action="{{ route('account') }}">
        <div class="code-row" aria-label="Код подтверждения">
          <input type="text" inputmode="numeric" maxlength="1" value="0" aria-label="Первая цифра кода">
          <input type="text" inputmode="numeric" maxlength="1" value="0" aria-label="Вторая цифра кода">
          <input type="text" inputmode="numeric" maxlength="1" value="0" aria-label="Третья цифра кода">
          <input type="text" inputmode="numeric" maxlength="1" value="0" aria-label="Четвёртая цифра кода">
        </div>
      </form>
      <a class="resend-link" href="{{ route('login.phone') }}">Отправить ещё раз</a>
    </section>
  </main>
</body>
</html>
