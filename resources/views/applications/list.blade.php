<section class="my-applications" id="my-applications" aria-labelledby="my-applications-title">
  <h2 id="my-applications-title">Мои заявки</h2>

  @if ($applications->isEmpty())
    <div class="application-empty">
      @if ($applications->onFirstPage())
        <p>У вас пока нет заявок на вклад.</p>
        <a href="{{ route('deposits.show') }}#deposits">Перейти к калькулятору</a>
      @else
        <p>На этой странице нет заявок.</p>
        <a href="{{ route('account') }}#my-applications">К первой странице</a>
      @endif
    </div>
  @else
    <ul class="application-list" role="list">
      @foreach ($applications as $application)
        <li class="application-item">
          <h3><a href="{{ route('applications.receipt', $application->id) }}">Заявка № {{ $application->id }}</a></h3>
          @include('applications.details', ['details' => (array) $application])
        </li>
      @endforeach
    </ul>

    @if ($applications->hasPages())
      <nav class="application-pages" aria-label="Страницы заявок">
        @if ($applications->previousPageUrl())
          <a href="{{ $applications->previousPageUrl() }}" rel="prev">Предыдущая</a>
        @endif
        <span>Страница {{ $applications->currentPage() }}</span>
        @if ($applications->nextPageUrl())
          <a href="{{ $applications->nextPageUrl() }}" rel="next">Следующая</a>
        @endif
      </nav>
    @endif
  @endif
</section>
