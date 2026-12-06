<section class="application-history">
  <h2>История статусов</h2>
  @forelse ($history as $event)
    <p>
      <time datetime="{{ $event->created_at->toAtomString() }}">{{ $event->created_at->format('d.m.Y H:i') }}</time>
      — <strong>{{ __('applications.status.' . $event->status) }}</strong>, {{ $event->actor->full_name }}
      @if ($event->reason)
        <br>Причина отказа: {{ $event->reason }}
      @endif
    </p>
  @empty
    <p>История пока пуста.</p>
  @endforelse
</section>
