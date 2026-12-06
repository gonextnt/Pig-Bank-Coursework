<header class="topbar">
  <nav class="topbar__nav" aria-label="Главная навигация">
    <a href="{{ route('home') }}" @if(Route::is('home', 'home.legacy')) aria-current="page" @endif>Главная</a>
    <a href="{{ route('deposits.show') }}" @if(Route::is('deposits.show')) aria-current="page" @endif>Частным лицам</a>
    <a href="{{ route('business') }}" @if(Route::is('business')) aria-current="page" @endif>Бизнесу</a>
  </nav>
  <a class="logo" href="{{ route('home') }}">Pig <span>bank</span></a>
  @auth
    @if (Route::is('account', 'staff.*'))
      <form class="logout-form" method="post" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="login">Выйти</button>
      </form>
    @else
      <a class="login" href="{{ route('cabinet') }}">Кабинет</a>
    @endif
  @else
    <a class="login" href="{{ route('login.phone') }}">Войти</a>
  @endauth
</header>
