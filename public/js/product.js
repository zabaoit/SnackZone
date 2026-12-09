/* Product page: pick a variant by flavor / spice / weight, keep price, stock and quantity in sync. */
(function ($) {
  'use strict';
  var variants = window.PD_VARIANTS || [];
  if (!variants.length) { return; }
  var $form = $('#buy-form');
  var current = variants.find(function (v) { return String(v.id) === $('#variant-id').val(); }) || variants[0];
  var pick = { flavor: current.flavor, spice: current.spice, weight: current.weight };
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function match(sel) {
    return variants.filter(function (v) {
      return (!sel.flavor || v.flavor === sel.flavor) && (!sel.spice || v.spice === sel.spice) && (!sel.weight || v.weight === sel.weight);
    });
  }

  // Choose the closest real variant to the selection, changing the fewest axes.
  function resolve(changedAxis) {
    var exact = match(pick);
    if (exact.length) { return exact[0]; }
    var axes = ['flavor', 'spice', 'weight'].filter(function (a) { return a !== changedAxis; });
    for (var i = 0; i < axes.length; i++) {
      var sel = $.extend({}, pick); sel[axes[i]] = null;
      var m = match(sel);
      if (m.length) { return m[0]; }
    }
    var only = {}; only[changedAxis] = pick[changedAxis];
    return match(only)[0] || variants[0];
  }

  function rollPrice($el, text) {
    if ($el.text().trim() === text) { return; }
    $el.text(text);
    if (!reduceMotion && $el[0].animate) {
      $el[0].animate([{ transform: 'rotate(-6deg)' }, { transform: 'rotate(2deg)', offset: 0.6 }, { transform: 'rotate(0deg)' }], { duration: 520, easing: 'cubic-bezier(0.2,0,0,1)' });
    }
  }

  function render() {
    $('#variant-id').val(current.id);
    rollPrice($('#pd-price'), window.TV.vnd(current.price));
    $('[data-bar-price]').text(window.TV.vnd(current.price));
    $('#pd-sku').text('SKU ' + current.sku);
    $('[data-current="flavor"]').text(current.flavor);
    $('[data-current="spice"]').text(current.spiceLabel);
    $('[data-current="weight"]').text(current.weight);
    $('[data-current="packaging"]').text(current.packaging);
    $('.sticker').text(current.weight);

    $('.opt').each(function () {
      var axis = $(this).data('axis'), val = String($(this).data('value'));
      $(this).attr('aria-checked', pick[axis] === val ? 'true' : 'false');
      var sel = $.extend({}, pick); sel[axis] = val;
      var found = match(sel);
      // 'other': this option exists, but not together with the other choices (click switches them).
      // 'out': this exact combination exists but is out of stock.
      var state = !found.length ? 'other' : (found.some(function (v) { return v.stock > 0; }) ? 'ok' : 'out');
      $(this).attr('data-state', state)
        .attr('title', state === 'out' ? 'Loại này đang hết hàng' : state === 'other' ? 'Không có cùng lựa chọn hiện tại, bấm để chuyển' : '');
    });

    var left = Math.max(0, current.stock - current.inCart);
    var $qty = $('#qty');
    $qty.attr('max', Math.max(1, left));
    if (parseInt($qty.val(), 10) > left) { $qty.val(Math.max(1, left)); }
    $qty.trigger('change');

    var $line = $('#stock-line').removeClass('ok low out');
    var $btn = $('#buy-btn');
    if (current.stock <= 0) {
      $line.addClass('out').html('<i class="bi bi-x-circle" aria-hidden="true"></i> Phân loại này đã hết hàng. Thử khối lượng hoặc vị khác.');
      $btn.prop('disabled', true).find('span').text('Hết hàng');
    } else if (left <= 0) {
      $line.addClass('low').html('<i class="bi bi-bag-check" aria-hidden="true"></i> Giỏ của bạn đã có toàn bộ ' + current.stock + ' gói còn lại.');
      $btn.prop('disabled', true).find('span').text('Đã đủ trong giỏ');
    } else {
      $line.addClass(current.low ? 'low' : 'ok').html(current.low
        ? '<i class="bi bi-hourglass-split" aria-hidden="true"></i> Sắp hết, chỉ còn ' + current.stock + ' gói'
        : '<i class="bi bi-check-circle" aria-hidden="true"></i> Còn ' + current.stock + ' gói' + (current.inCart ? ' · giỏ đang có ' + current.inCart : ''));
      $btn.prop('disabled', false).find('span').text('Thêm vào giỏ');
    }
  }

  $(document).on('click', '.opt', function () {
    var axis = $(this).data('axis');
    var wanted = $.extend({}, pick);
    pick[axis] = String($(this).data('value'));
    current = resolve(axis);
    pick = { flavor: current.flavor, spice: current.spice, weight: current.weight };
    // Say which other choice changed, so the switch is never silent.
    var names = { flavor: 'vị', spice: 'độ cay', weight: 'khối lượng' };
    var values = { flavor: current.flavor, spice: current.spiceLabel, weight: current.weight };
    var changed = ['flavor', 'spice', 'weight'].filter(function (a) { return a !== axis && wanted[a] !== pick[a]; });
    $('#variant-note').text(changed.length
      ? 'Loại ' + $(this).text().trim() + ' chỉ có ' + changed.map(function (a) { return names[a] + ' ' + values[a]; }).join(', ') + ', đã chuyển sang loại này.'
      : '').prop('hidden', !changed.length);
    render();
  });
  // Arrow keys move inside each radiogroup.
  $(document).on('keydown', '.opts .opt', function (e) {
    var dir = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
    if (!dir) { return; }
    e.preventDefault();
    var $all = $(this).closest('.opts').find('.opt');
    var $next = $all.eq(($all.index(this) + dir + $all.length) % $all.length);
    $next.trigger('focus').trigger('click');
  });

  $form.on('cart:added', function (_, res) {
    current.inCart = res.inCart;
    $('#qty').val(1);
    render();
  });

  // Thumbnails
  $(document).on('click', '.pd-thumbs button', function () {
    $('.pd-thumbs button').attr('aria-pressed', 'false');
    $(this).attr('aria-pressed', 'true');
    $('#pd-main').attr('src', $(this).data('src'));
  });

  // Sticky buy bar on phones once the main button scrolls away.
  var $bar = $('#buy-bar');
  if ($bar.length && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      var hidden = !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
      $bar.toggleClass('is-visible', hidden).attr('aria-hidden', hidden ? 'false' : 'true');
      $bar.find('button').attr('tabindex', hidden ? '0' : '-1');
    }).observe(document.getElementById('buy-btn'));
    $bar.on('click', '[data-bar-buy]', function () { $form.trigger('submit'); });
  }

  render();
})(jQuery);
