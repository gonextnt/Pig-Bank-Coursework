@extends('staff.layout')

@section('title', 'Очередь заявок')

@section('content')
  <form method="get" action="{{ route('staff.account') }}" class="staff-form">
    <label class="calculator-field">Продукт
      <select name="product">
        <option value="deposit" @selected($type->value === 'deposit')>Вклады</option>
        <option value="loan" @selected($type->value === 'loan')>Кредиты</option>
      </select>
    </label>
    <label class="calculator-field">Номер заявки
      <input type="number" name="number" min="1" value="{{ old('number', $filters['number'] ?? '') }}">
      @error('number') <span class="calculator-error">{{ $message }}</span> @enderror
    </label>
    <label class="calculator-field">Статус
      <select name="status">
        <option value="">Все статусы</option>
        @foreach (\App\Models\Application::STATUSES as $status)
          <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ __('applications.status.' . $status) }}</option>
        @endforeach
      </select>
      @error('status') <span class="calculator-error">{{ $message }}</span> @enderror
    </label>
    @error('product') <p class="calculator-error">{{ $message }}</p> @enderror
    <div class="calculator-actions">
      <button type="submit">Найти</button>
      <a href="{{ route('staff.account') }}">Сбросить</a>
    </div>
  </form>

  @forelse ($applications as $application)
    <article class="staff-record">
      <h2><a href="{{ route('staff.applications.show', [$type->value, $application->id]) }}">Заявка № {{ $application->id }}</a></h2>
      <p>{{ $application->user->full_name }} · {{ $application->terms->product->name }} · {{ __('applications.status.' . ($application->latestEvent?->status ?? 'UNKNOWN')) }}</p>
    </article>
  @empty
    <p>Заявки по выбранным фильтрам не найдены.</p>
  @endforelse
  @if ($applications->hasPages())
    <nav class="calculator-actions" aria-label="Страницы очереди">
      @if ($applications->previousPageUrl()) <a href="{{ $applications->previousPageUrl() }}" rel="prev">Предыдущая</a> @endif
      @if ($applications->nextPageUrl()) <a href="{{ $applications->nextPageUrl() }}" rel="next">Следующая</a> @endif
    </nav>
  @endif
@endsection
