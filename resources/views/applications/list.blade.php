<section class="my-applications" id="my-applications" aria-labelledby="my-applications-title">
  <h2 id="my-applications-title">Мои заявки</h2>

  <nav class="section-tabs" aria-label="Виды заявок">
    <a href="{{ route('account') }}#my-applications" @if($type->value === 'deposit') aria-current="page" @endif>Вклады</a>
    <a href="{{ route('account', ['product' => 'loan']) }}#my-applications" @if($type->value === 'loan') aria-current="page" @endif>Кредиты</a>
  </nav>

  @if ($applications->isEmpty())
    <div class="application-empty">
      @if ($applications->onFirstPage())
        <p>У вас пока нет заявок на {{ $type->value === 'loan' ? 'кредит' : 'вклад' }}.</p>
        <a href="{{ $type->calculatorUrl('PERSONAL') }}">Перейти к калькулятору</a>
      @else
        <p>На этой странице нет заявок.</p>
        <a href="{{ route('account', ['product' => $type->value]) }}#my-applications">К первой странице</a>
      @endif
    </div>
  @else
    <ul class="application-list" role="list">
      @foreach ($applications as $application)
        <li class="application-item">
          <h3><a href="{{ $type->clientRoute('receipt', $application->id) }}">Заявка № {{ $application->id }}</a></h3>
          @include('applications.details', ['details' => $application->details()])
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
