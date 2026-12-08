/* Product listing: filters and pagination are applied on the server; this only swaps the result HTML. */
(function ($) {
  'use strict';
  var $form = $('#shop-filters');
  if (!$form.length) { return; }
  var $results = $('#results');
  var request = null, skeletonTimer = null, page = null;
  var base = $form.attr('action');

  function query() {
    var params = $form.serializeArray().filter(function (p) { return p.value !== ''; });
    if (page && page > 1) { params.push({ name: 'page', value: page }); }
    return $.param(params);
  }

  function load(opts) {
    opts = opts || {};
    var qs = query();
    if (request) { request.abort(); }
    $results.addClass('is-loading').attr('aria-busy', 'true');
    clearTimeout(skeletonTimer);
    // Only show the skeleton when the response is slow, so fast responses do not flash.
    skeletonTimer = setTimeout(function () { $results.html($('#tpl-skeleton').html()); }, 250);

    request = $.ajax({ url: base + (qs ? '?' + qs : ''), data: { partial: 1 }, dataType: 'json' })
      .done(function (res) {
        clearTimeout(skeletonTimer);
        $results.html(res.html);
        $('[data-summary-count]').html(res.summary);
        $('[data-total]').text(res.total);
        var n = $('[data-chips] [data-remove-filter]').length;
        $('[data-filter-count]').text(n).prop('hidden', n === 0);
        window.TV.kit($results); window.TV.kit($('[data-summary-count]'));
        var url = base + (qs ? '?' + qs : '');
        if (!opts.fromHistory) { history[opts.replace ? 'replaceState' : 'pushState']({ qs: qs }, '', url); }
        if (opts.scroll) {
          var top = $results.offset().top - 150;
          if (window.scrollY > top) { window.scrollTo({ top: top, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); }
        }
      })
      .fail(function (xhr, status) {
        if (status === 'abort') { return; }
        clearTimeout(skeletonTimer);
        $results.html($('#tpl-error').html());
        window.TV.kit($results);
      })
      .always(function (_, status) {
        if (status === 'abort') { return; }
        $results.removeClass('is-loading').attr('aria-busy', 'false');
        request = null;
      });
  }

  var debounce;
  $form.on('change', 'input[type=checkbox], input[type=radio], select', function () { page = null; load(); });
  $('#f-sort, #f-per').on('change', function () { page = null; load(); });
  $form.on('input', 'input[type=number], input[type=search]', function () {
    clearTimeout(debounce); page = null;
    debounce = setTimeout(function () { load({ replace: true }); }, 450);
  });
  $form.on('submit', function (e) { e.preventDefault(); page = null; load(); });

  $form.on('click', '[data-price]', function () {
    var parts = String($(this).data('price')).split('|');
    $('#f-pmin').val(parts[0] === '0' ? '' : parts[0]);
    $('#f-pmax').val(parts[1] || '');
    page = null; load();
  });

  // Pagination links inside the results.
  $results.on('click', '.pager-list a', function (e) {
    e.preventDefault();
    page = parseInt($(this).data('page'), 10) || 1;
    load({ scroll: true });
  });
  $results.on('click', '[data-retry]', function () { load({ replace: true }); });

  // Removing one active filter chip.
  $(document).on('click', '[data-remove-filter]', function () {
    var name = $(this).data('removeFilter'), value = String($(this).data('value'));
    var $inputs = $form.find('[name="' + name + '"]');
    $inputs.each(function () {
      if (this.type === 'checkbox' || this.type === 'radio') {
        if (!value || this.value === value) { this.checked = false; }
        if (this.type === 'radio' && this.value === '') { this.checked = true; }
      } else { this.value = ''; }
    });
    if (name === 'q') { $('#q-top, #q-mobile').val(''); }
    page = null; load();
  });
  $(document).on('click', '[data-clear-filters]', function (e) {
    e.preventDefault();
    $form.find('input[type=checkbox], input[type=radio]').prop('checked', false);
    $form.find('#rt-0').prop('checked', true);
    $form.find('input[type=number], input[type=search]').val('');
    $('#q-top, #q-mobile').val('');
    page = null; load();
  });

  // Back/forward restores the filters from the URL.
  window.addEventListener('popstate', function () { window.location.reload(); });

  var initial = new URLSearchParams(window.location.search).get('page');
  page = initial ? parseInt(initial, 10) : null;
})(jQuery);
