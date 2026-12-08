@extends('staff.layout')

@section('title', $type->label() . ' — заявка № ' . $record->id)

@section('content')
  <p>{{ $record->user->full_name }} · {{ $record->terms->product->name }} · версия условий № {{ $record->terms->version }}</p>
  <p>Телефон клиента: {{ $record->user->phone }}</p>
  @include('applications.details', ['details' => $record->details()])

  @error('status') <p class="application-notice" role="alert">{{ $message }}</p> @enderror

  @if ($status === 'NEW')
    <form method="post" class="calculator-actions" action="{{ route('staff.applications.update', [$type->value, $record->id]) }}">
      @csrf
      <button type="submit" name="status" value="IN_WORK">Взять в работу</button>
    </form>
  @elseif ($canDecide)
    <form method="post" action="{{ route('staff.applications.update', [$type->value, $record->id]) }}">
      @csrf
      <label class="calculator-field">Причина отказа
        <textarea name="reason" maxlength="500" rows="3">{{ old('reason') }}</textarea>
        @error('reason') <span class="calculator-error">{{ $message }}</span> @enderror
      </label>
      <div class="calculator-actions">
        <button type="submit" name="status" value="APPROVED">Одобрить</button>
        <button type="submit" name="status" value="REJECTED">Отклонить</button>
      </div>
    </form>
  @endif

  @include('applications.history')
  <div class="calculator-actions">
    <a href="{{ route('staff.account', ['product' => $type->value]) }}">Вернуться в очередь</a>
  </div>
@endsection
