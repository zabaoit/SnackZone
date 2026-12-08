@php $levels = array_keys(\App\Models\ProductVariant::SPICE_LEVELS); $idx = array_search($level, $levels, true) ?: 0; @endphp
<span class="spice" title="Độ cay: {{ \App\Models\ProductVariant::SPICE_LEVELS[$level] ?? $level }}">
  <span class="spice-dots" aria-hidden="true">@for ($i = 1; $i <= 4; $i++)<i @class(['on' => $i <= $idx])></i>@endfor</span>
  <span>{{ \App\Models\ProductVariant::SPICE_LEVELS[$level] ?? $level }}</span>
</span>
