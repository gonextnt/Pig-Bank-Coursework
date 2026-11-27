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
      <h1 id="verify-title">Введите учебный код</h1>
      <p id="code-hint">Введите четырёхзначный код для номера {{ $phone }}.</p>
      <form method="post" action="{{ route('login.confirm') }}">
        @csrf
        <div class="code-row">
          <input class="training-code" type="password" name="code" inputmode="numeric" maxlength="4"
                 pattern="[0-9]{4}" autocomplete="one-time-code" required aria-label="Учебный код"
                 aria-describedby="code-hint @error('code') code-error @enderror"
                 @error('code') aria-invalid="true" @enderror>
        </div>
        @error('code')
          <p id="code-error" class="auth-error" role="alert">{{ $message }}</p>
        @enderror
        <button class="auth-submit auth-submit--verify" type="submit">Войти</button>
      </form>
      <a class="resend-link" href="{{ route('login.phone') }}">Изменить номер</a>
    </section>
  </main>
</body>
</html>
