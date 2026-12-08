@php $r = (float) ($rating ?? 0); @endphp
<span class="stars" aria-hidden="true">@for ($i = 1; $i <= 5; $i++)<i class="bi {{ $r >= $i - 0.25 ? 'bi-star-fill' : ($r >= $i - 0.75 ? 'bi-star-half' : 'bi-star') }}"></i>@endfor</span>
