@php
  use App\Models\ProductVariant;
  $n = "variants[$i]";
  $err = fn ($f) => $errors->first("variants.$i.$f");
@endphp
<tr>
  <td>
    <input type="hidden" name="{{ $n }}[id]" value="{{ $v['id'] ?? '' }}">
    <label class="visually-hidden" for="v{{ $i }}-sku">SKU</label>
    <input class="form-control form-control-sm mono @if ($err('sku')) is-invalid @endif" id="v{{ $i }}-sku" name="{{ $n }}[sku]" value="{{ $v['sku'] ?? '' }}" required style="min-width: 120px">
    @if ($err('sku'))<div class="field-error">{{ $err('sku') }}</div>@endif
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-flavor">Hương vị</label>
    <input class="form-control form-control-sm @if ($err('flavor')) is-invalid @endif" id="v{{ $i }}-flavor" name="{{ $n }}[flavor]" value="{{ $v['flavor'] ?? '' }}" required style="min-width: 120px">
    @if ($err('flavor'))<div class="field-error">{{ $err('flavor') }}</div>@endif
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-spice">Độ cay</label>
    <select class="form-select form-select-sm" id="v{{ $i }}-spice" name="{{ $n }}[spice_level]">
      @foreach (ProductVariant::SPICE_LEVELS as $k => $l)<option value="{{ $k }}" @selected(($v['spice_level'] ?? 'none') === $k)>{{ $l }}</option>@endforeach
    </select>
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-w">Khối lượng (g)</label>
    <input class="form-control form-control-sm mono @if ($err('net_weight_g')) is-invalid @endif" type="number" step="0.01" min="0" id="v{{ $i }}-w" name="{{ $n }}[net_weight_g]" value="{{ isset($v['net_weight_g']) && $v['net_weight_g'] !== '' ? (is_numeric($v['net_weight_g']) ? rtrim(rtrim(number_format((float) $v['net_weight_g'], 2, '.', ''), '0'), '.') : $v['net_weight_g']) : '' }}" required>
    @if ($err('net_weight_g'))<div class="field-error">{{ $err('net_weight_g') }}</div>@endif
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-pk">Đóng gói</label>
    <select class="form-select form-select-sm" id="v{{ $i }}-pk" name="{{ $n }}[packaging_type]">
      @foreach (ProductVariant::PACKAGING as $k => $l)<option value="{{ $k }}" @selected(($v['packaging_type'] ?? 'bag') === $k)>{{ $l }}</option>@endforeach
    </select>
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-price">Giá</label>
    <input class="form-control form-control-sm mono @if ($err('price')) is-invalid @endif" type="number" min="0" step="1000" id="v{{ $i }}-price" name="{{ $n }}[price]" value="{{ $v['price'] ?? '' }}" required style="min-width: 100px">
    @if ($err('price'))<div class="field-error">{{ $err('price') }}</div>@endif
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-stock">Tồn kho</label>
    <input class="form-control form-control-sm mono @if ($err('stock_quantity')) is-invalid @endif" type="number" min="0" id="v{{ $i }}-stock" name="{{ $n }}[stock_quantity]" value="{{ $v['stock_quantity'] ?? 0 }}" required>
    @if ($err('stock_quantity'))<div class="field-error">{{ $err('stock_quantity') }}</div>@endif
  </td>
  <td>
    <label class="visually-hidden" for="v{{ $i }}-low">Ngưỡng cảnh báo</label>
    <input class="form-control form-control-sm mono" type="number" min="0" id="v{{ $i }}-low" name="{{ $n }}[low_stock_threshold]" value="{{ $v['low_stock_threshold'] ?? 10 }}" required>
  </td>
  <td>
    <div class="form-check form-switch mt-1">
      <input class="form-check-input" type="checkbox" role="switch" id="v{{ $i }}-act" name="{{ $n }}[is_active]" value="1" @checked(!empty($v['is_active']))>
      <label class="visually-hidden" for="v{{ $i }}-act">Đang bán</label>
    </div>
  </td>
  <td>
    <button type="button" class="btn btn-ghost btn-icon btn-sm" data-remove-variant aria-label="Xoá phân loại"><i class="bi bi-x-lg"></i></button>
  </td>
</tr>
