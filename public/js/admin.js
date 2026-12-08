/* Admin forms: slug preview, variant rows, image drop zone. */
(function ($) {
  'use strict';

  /* Slug follows the name until the admin edits it by hand. */
  function slugify(s) {
    return s.toLowerCase().replace(/đ/g, 'd').normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }
  var $slug = $('[data-slug-target]');
  var manual = $slug.val() !== '' && $slug.val() !== slugify($('[data-slug-source]').val() || '');
  $slug.on('input', function () { manual = this.value !== ''; });
  $('[data-slug-source]').on('input', function () { if (!manual) { $slug.val(slugify(this.value)); } });

  /* Variant rows */
  var $rows = $('[data-variants]');
  var next = $rows.children().length + 100;
  $('[data-add-variant]').on('click', function () {
    var html = $('#tpl-variant').html().replace(/__i__/g, String(next++));
    var $row = $(html).addClass('is-new');
    $rows.append($row);
    window.TV.kit($row);
    $row.find('input').first().trigger('focus');
  });
  $rows.on('click', '[data-remove-variant]', function () {
    if ($rows.children().length <= 1) { window.TV.toast('Sản phẩm cần ít nhất một phân loại.', 'error'); return; }
    var $tr = $(this).closest('tr');
    $tr.css('opacity', 0.3);
    setTimeout(function () { $tr.remove(); }, 160);
  });

  /* Existing images: mark for removal, undoable until saved. */
  $(document).on('click', '[data-remove-image]', function () {
    var $t = $(this).closest('.thumb'), $cb = $t.find('input[type=checkbox]');
    var on = !$cb.prop('checked');
    $cb.prop('checked', on);
    $t.toggleClass('is-removed', on);
    $(this).attr('aria-pressed', on).attr('aria-label', on ? 'Giữ lại ảnh này' : 'Xoá ảnh này')
      .find('.bi').toggleClass('bi-trash3', !on).toggleClass('bi-arrow-counterclockwise', on);
  });

  /* Drop zone: drag files from the desktop, or use the button. */
  var $zone = $('[data-dropzone]');
  if (!$zone.length) { return; }
  var input = document.getElementById('images');
  var $err = $zone.find('[data-drop-error]');
  var MAX = 3 * 1024 * 1024, TYPES = ['image/jpeg', 'image/png', 'image/webp'];
  var dt = new DataTransfer();
  var depth = 0;

  function showError(msg) { $err.text(msg).prop('hidden', !msg); }
  function preview() {
    $('[data-thumbs] [data-new]').remove();
    Array.prototype.forEach.call(dt.files, function (f, i) {
      var url = URL.createObjectURL(f);
      var $t = $('<div class="thumb" data-new><img alt=""><span class="tag">Mới</span><button type="button" class="btn btn-sm" aria-label="Bỏ ảnh ' + $('<i>').text(f.name).html() + '"><i class="bi bi-x-lg"></i></button></div>');
      $t.find('img').attr('src', url);
      $t.find('button').on('click', function () {
        var keep = new DataTransfer();
        Array.prototype.forEach.call(dt.files, function (g, j) { if (j !== i) { keep.items.add(g); } });
        dt = keep; input.files = dt.files; preview();
      });
      $('[data-thumbs]').append($t);
    });
    $('[data-no-images]').prop('hidden', dt.files.length > 0 || $('[data-thumbs] [data-existing]').length > 0);
    window.TV.kit($('[data-thumbs]'));
  }
  function add(files) {
    var rejected = [];
    Array.prototype.forEach.call(files, function (f) {
      if (TYPES.indexOf(f.type) === -1) { rejected.push(f.name + ' (không phải JPG/PNG/WEBP)'); return; }
      if (f.size > MAX) { rejected.push(f.name + ' (lớn hơn 3 MB)'); return; }
      if (dt.files.length >= 8) { rejected.push(f.name + ' (đã đủ 8 ảnh)'); return; }
      dt.items.add(f);
    });
    input.files = dt.files;
    showError(rejected.length ? 'Bỏ qua: ' + rejected.join(', ') + '.' : '');
    preview();
  }

  input.addEventListener('change', function () { var files = Array.prototype.slice.call(input.files); dt = new DataTransfer(); add(files); });

  function hasFiles(e) { return e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types, 'Files') !== -1; }
  window.addEventListener('dragenter', function (e) { if (!hasFiles(e)) { return; } depth++; $zone.addClass('is-window-drag'); });
  window.addEventListener('dragleave', function () { depth = Math.max(0, depth - 1); if (!depth) { $zone.removeClass('is-window-drag'); } });
  // A drop anywhere else must not open the file in the tab.
  window.addEventListener('dragover', function (e) { if (hasFiles(e)) { e.preventDefault(); } });
  window.addEventListener('drop', function (e) { if (hasFiles(e)) { e.preventDefault(); } depth = 0; $zone.removeClass('is-window-drag is-over is-reject'); });

  $zone.on('dragover', function (e) {
    e.preventDefault();
    var items = e.originalEvent.dataTransfer.items || [];
    var bad = Array.prototype.some.call(items, function (it) { return it.kind === 'file' && it.type && TYPES.indexOf(it.type) === -1; });
    $zone.addClass('is-over').toggleClass('is-reject', bad);
  });
  $zone.on('dragleave', function (e) { if (!$zone[0].contains(e.originalEvent.relatedTarget)) { $zone.removeClass('is-over is-reject'); } });
  $zone.on('drop', function (e) {
    e.preventDefault();
    $zone.removeClass('is-over is-reject is-window-drag'); depth = 0;
    add(e.originalEvent.dataTransfer.files);
  });
  // Paste an image from the clipboard.
  document.addEventListener('paste', function (e) {
    var files = Array.prototype.filter.call((e.clipboardData && e.clipboardData.files) || [], function (f) { return /^image\//.test(f.type); });
    if (files.length) { add(files); }
  });
})(jQuery);
