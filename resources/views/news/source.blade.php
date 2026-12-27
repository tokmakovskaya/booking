@if ($item->business)
    <a class="read mb-2" href="{{ route('businesses.show', $item->business) }}">{{ $item->business->name }} <span aria-hidden="true">→</span></a>
@else
    <strong class="d-block mb-2">Платформа Booking</strong>
@endif
