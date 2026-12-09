/* SnackZone — storefront and admin behaviour (jQuery). */
(function ($) {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var csrf = $('meta[name="csrf-token"]').attr('content');
  $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });

  var vnd = function (n) { return Number(n || 0).toLocaleString('vi-VN') + 'đ'; };
  var esc = function (s) { return $('<div>').text(s == null ? '' : s).html(); };

  window.TV = { toast: toast, vnd: vnd };

  /* ── Theme ──────────────────────────────────────────────────────────── */
  $(document).on('click', '[data-theme-toggle]', function () {
    var next = $('html').attr('data-bs-theme') === 'dark' ? 'light' : 'dark';
    var $html = $('html');
    if (!reduceMotion) { $html.addClass('theme-fade'); setTimeout(function () { $html.removeClass('theme-fade'); }, 320); }
    $html.attr('data-bs-theme', next);
    try { localStorage.setItem('tv-theme', next); } catch (e) { /* private mode */ }
    $(this).attr('aria-label', next === 'dark' ? 'Chuyển sang giao diện sáng' : 'Chuyển sang giao diện tối');
  });

  /* ── Header shadow once the page scrolls ────────────────────────────── */
  var $header = $('.site-header');
  $(window).on('scroll', function () { $header.toggleClass('is-scrolled', window.scrollY > 8); }).trigger('scroll');

  /* ── Toasts ─────────────────────────────────────────────────────────── */
  function toast(message, type, action) {
    var $stack = $('.toast-stack');
    var icon = type === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill';
    var $t = $('<div class="toast-msg" role="status">').addClass(type === 'error' ? 'is-error' : 'is-success')
      .append('<i class="bi ' + icon + ' bi-icon" aria-hidden="true"></i>')
      .append($('<div>').html(esc(message) + (action ? ' <a href="' + action.href + '">' + esc(action.label) + '</a>' : '')))
      .append('<button type="button" aria-label="Đóng thông báo"><i class="bi bi-x-lg"></i></button>');
    if (type === 'error') { $t.attr('role', 'alert'); }
    $stack.append($t);
    var close = function () { $t.addClass('is-leaving'); setTimeout(function () { $t.remove(); }, 200); };
    $t.find('button').on('click', close);
    var timer = setTimeout(close, type === 'error' ? 7000 : 4500);
    $t.on('mouseenter focusin', function () { clearTimeout(timer); }).on('mouseleave focusout', function () { timer = setTimeout(close, 2500); });
    if ($stack.children().length > 3) { $stack.children().first().remove(); }
  }

  /* ── Cart badge: number rolls to the new value, bag bumps ───────────── */
  function setCartCount(count) {
    var $badge = $('.cart-count');
    var old = parseInt($badge.attr('data-count'), 10) || 0;
    $badge.attr('data-count', count);
    $('.cart-btn').attr('aria-label', 'Giỏ hàng, ' + count + ' sản phẩm');
    if (reduceMotion || old === count) { $badge.html('<span class="roll">' + count + '</span>'); return; }
    var dir = count > old ? 1 : -1;
    var $old = $badge.find('.roll');
    var $new = $('<span class="roll">' + count + '</span>');
    $badge.append($new);
    $badge.css('position', 'absolute');
    $new.css({ position: 'absolute', left: 0, right: 0, top: 0, transform: 'translateY(' + (dir * 100) + '%)' });
    $new[0].animate([{ transform: 'translateY(' + (dir * 100) + '%)' }, { transform: 'translateY(0)' }], { duration: 260, easing: 'cubic-bezier(0.2,0,0,1)', fill: 'forwards' });
    var a = $old[0] && $old[0].animate([{ transform: 'translateY(0)' }, { transform: 'translateY(' + (-dir * 100) + '%)' }], { duration: 200, easing: 'cubic-bezier(0.3,0,1,1)', fill: 'forwards' });
    setTimeout(function () { $old.remove(); $new.css({ position: '', transform: '' }); }, 270);
    var $btn = $('.cart-btn').removeClass('is-bumped');
    void $btn[0].offsetWidth; $btn.addClass('is-bumped');
  }
  window.TV.setCartCount = setCartCount;

  /* A small kraft parcel flies from the button into the bag. */
  function flyToBag(fromEl) {
    var $target = $('.cart-btn:visible').first();
    if (reduceMotion || !fromEl || !$target.length || !document.body.animate) { return; }
    var a = fromEl.getBoundingClientRect(), b = $target[0].getBoundingClientRect();
    var $dot = $('<div class="fly-dot" aria-hidden="true">').appendTo('body');
    var x0 = a.left + a.width / 2 - 14, y0 = a.top + a.height / 2 - 14, x1 = b.left + b.width / 2 - 14, y1 = b.top + b.height / 2 - 14;
    var midX = (x0 + x1) / 2, midY = Math.min(y0, y1) - 80;
    $dot[0].animate([
      { transform: 'translate(' + x0 + 'px,' + y0 + 'px) rotate(0deg) scale(1)' },
      { transform: 'translate(' + midX + 'px,' + midY + 'px) rotate(-14deg) scale(1)', offset: 0.55 },
      { transform: 'translate(' + x1 + 'px,' + y1 + 'px) rotate(8deg) scale(0.4)', opacity: 0.6 }
    ], { duration: 560, easing: 'cubic-bezier(0.4, 0, 0.2, 1)' }).onfinish = function () { $dot.remove(); };
  }

  function setPending($btn, on) {
    if (on) {
      if (!$btn.find('.btn-spinner').length) { $btn.append('<span class="btn-spinner" aria-hidden="true"></span>'); }
      $btn.addClass('is-pending').attr('aria-busy', 'true');
    } else {
      $btn.removeClass('is-pending').removeAttr('aria-busy');
    }
  }
  window.TV.setPending = setPending;

  /* Add to cart (cards and product page) */
  $(document).on('submit', 'form[data-add-to-cart]', function (e) {
    e.preventDefault();
    var $form = $(this), $btn = $form.find('[type="submit"]').first();
    if ($btn.hasClass('is-pending')) { return; }
    setPending($btn, true);
    $.post($form.attr('action'), $form.serialize())
      .done(function (res) {
        flyToBag($btn[0]);
        setTimeout(function () { setCartCount(res.count); }, reduceMotion ? 0 : 480);
        toast(res.message, 'success', { href: $('.cart-btn').attr('href'), label: 'Xem giỏ' });
        $form.trigger('cart:added', res);
      })
      .fail(function (xhr) {
        var msg = (xhr.responseJSON && (xhr.responseJSON.message)) || 'Chưa thêm được vào giỏ. Vui lòng thử lại.';
        if (xhr.status === 419) { msg = 'Phiên làm việc đã hết hạn. Tải lại trang rồi thử lại.'; }
        toast(msg, 'error');
      })
      .always(function () { setPending($btn, false); });
  });

  /* Pending state for normal form submits (prevents double submit). */
  $(document).on('submit', 'form:not([data-add-to-cart]):not([data-no-pending])', function () {
    var $btn = $(this).find('[type="submit"]').filter(':focus').first();
    if (!$btn.length) { $btn = $(this).find('[type="submit"]').first(); }
    if ($btn.hasClass('is-pending')) { return false; }
    setPending($btn, true);
  });
  $(window).on('pageshow', function () { $('.is-pending').each(function () { setPending($(this), false); }); });

  /* Confirm dialog: replaces window.confirm with a themed modal.
     data-confirm = question (title), data-confirm-text = detail, data-confirm-ok = action label,
     data-confirm-tone = danger | primary, data-confirm-icon = Bootstrap icon name. */
  var $confirm = null, confirmTarget = null;
  function confirmModal() {
    if ($confirm) { return $confirm; }
    $confirm = $(
      '<div class="modal fade confirm-modal" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-describedby="confirmText" aria-hidden="true">' +
        '<div class="modal-dialog modal-dialog-centered"><div class="modal-content">' +
          '<div class="modal-body">' +
            '<span class="confirm-icon" aria-hidden="true"><i class="bi"></i></span>' +
            '<h2 class="confirm-title" id="confirmTitle"></h2>' +
            '<p class="confirm-text" id="confirmText"></p>' +
          '</div>' +
          '<div class="modal-footer">' +
            '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-confirm-cancel></button>' +
            '<button type="button" class="btn" data-confirm-ok></button>' +
          '</div>' +
        '</div></div>' +
      '</div>').appendTo('body');
    $confirm.on('click', '[data-confirm-ok]', function () {
      var el = confirmTarget; confirmTarget = null;
      bootstrap.Modal.getOrCreateInstance($confirm[0]).hide();
      if (!el) { return; }
      if (el.form && el.type === 'submit') {
        if (el.form.requestSubmit) { el.form.requestSubmit(el); } else { $(el.form).trigger('submit'); }
      } else if (el.href) {
        window.location.href = el.href;
      }
    });
    $confirm.on('shown.bs.modal', function () {
      $confirm.find($confirm.data('tone') === 'danger' ? '[data-confirm-cancel]' : '[data-confirm-ok]').trigger('focus');
    });
    return $confirm;
  }
  $(document).on('click', '[data-confirm]', function (e) {
    e.preventDefault(); e.stopImmediatePropagation();
    var $el = $(this), tone = $el.data('confirmTone') || 'danger', $m = confirmModal();
    confirmTarget = this;
    $m.data('tone', tone).attr('data-tone', tone);
    $m.find('.confirm-icon .bi').attr('class', 'bi bi-' + ($el.data('confirmIcon') || (tone === 'danger' ? 'exclamation-triangle' : 'question-circle')));
    $m.find('.confirm-title').text($el.data('confirm'));
    $m.find('.confirm-text').text($el.data('confirmText') || '').prop('hidden', !$el.data('confirmText'));
    $m.find('[data-confirm-ok]').text($el.data('confirmOk') || 'Đồng ý')
      .removeClass('btn-primary btn-danger').addClass(tone === 'danger' ? 'btn-danger' : 'btn-primary');
    $m.find('[data-confirm-cancel]').text($el.data('confirmCancel') || 'Quay lại');
    bootstrap.Modal.getOrCreateInstance($m[0]).show();
  });

  /* Show / hide password */
  $(document).on('click', '[data-toggle-password]', function () {
    var $input = $(this).closest('.pw-field').find('input');
    var show = $input.attr('type') === 'password';
    $input.attr('type', show ? 'text' : 'password');
    $(this).attr('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu').attr('aria-pressed', show)
      .find('.bi').toggleClass('bi-eye', !show).toggleClass('bi-eye-slash', show);
  });

  /* Quantity steppers */
  $(document).on('click', '.qty [data-step]', function () {
    var $input = $(this).closest('.qty').find('input');
    var min = parseInt($input.attr('min'), 10) || 0, max = parseInt($input.attr('max'), 10) || 99;
    var v = (parseInt($input.val(), 10) || 0) + parseInt($(this).data('step'), 10);
    $input.val(Math.max(min, Math.min(max, v))).trigger('change');
  });
  $(document).on('change input', '.qty input', function () {
    var $q = $(this).closest('.qty');
    var min = parseInt(this.min, 10) || 0, max = parseInt(this.max, 10) || 99, v = parseInt(this.value, 10);
    $q.find('[data-step="-1"]').prop('disabled', !(v > min));
    $q.find('[data-step="1"]').prop('disabled', !(v < max));
  });

  /* Copy a code, account number or amount */
  $(document).on('click', '[data-copy]', function () {
    var $b = $(this), text = $b.data('copy');
    var done = function () { var old = $b.html(); $b.html('<i class="bi bi-check2"></i> Đã chép'); setTimeout(function () { $b.html(old); }, 1600); };
    if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done, function () { toast('Đã chép: ' + text, 'success'); }); }
    else { toast('Đã chép: ' + text, 'success'); }
  });

  /* Số điện thoại: chỉ giữ chữ số, báo lỗi khi rời ô hoặc khi đã gõ đủ 10 số. */
  var PHONE_MSG = 'Số điện thoại cần đúng 10 chữ số, bắt đầu bằng 03, 05, 07, 08 hoặc 09.';
  function checkPhone($i, force) {
    var v = $i.val();
    var bad = v !== '' && !/^0[35789][0-9]{8}$/.test(v);
    if (bad && (force || v.length >= 10)) {
      $i.addClass('is-invalid').attr('aria-invalid', 'true');
      $('#' + $i.attr('id') + '-error').text(PHONE_MSG);
    } else if (!bad) {
      $i.removeClass('is-invalid').removeAttr('aria-invalid');
    }
  }
  $(document).on('input', '[data-phone]', function () {
    var $i = $(this), v = $i.val().replace(/[^0-9+]/g, '');
    if (v.indexOf('+84') === 0) { v = '0' + v.slice(3); }
    v = v.replace(/\+/g, '').slice(0, 10);
    if (v !== $i.val()) { $i.val(v); }
    checkPhone($i, false);
  });
  $(document).on('blur', '[data-phone]', function () { checkPhone($(this), true); });

  /* Flash messages from the server arrive as data attributes on <body>. */
  $(function () {
    var $b = $('body');
    if ($b.data('toast')) { toast($b.data('toast'), 'success'); }
    if ($b.data('toastError')) { toast($b.data('toastError'), 'error'); }
    $('.qty input').trigger('input');
  });
})(jQuery);
