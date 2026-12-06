/*! Carafity — jQuery behaviours */
(function ($) {
  'use strict';

  var C = window.CARAFITY || { i18n: {}, routes: {} };
  var $html = $('html');
  var $body = $('body');
  var csrf = $('meta[name="csrf-token"]').attr('content');

  $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' } });

  /* ---------------- Theme (light / dark) ---------------- */
  function applyTheme(theme) {
    $html.attr('data-theme', theme);
    try { localStorage.setItem('theme', theme); } catch (e) {}
    $('[data-theme-toggle]').attr('aria-label', theme === 'dark' ? C.i18n.lightMode : C.i18n.darkMode);
  }
  applyTheme($html.attr('data-theme') || 'light');

  $(document).on('click', '[data-theme-toggle]', function () {
    applyTheme($html.attr('data-theme') === 'dark' ? 'light' : 'dark');
  });

  /* ---------------- Drawer ---------------- */
  var $drawer = $('#drawer');
  function toggleMenu(open) {
    $body.toggleClass('menu-open', open);
    $drawer.attr('aria-hidden', !open);
  }
  $('#openMenu').on('click', function () { toggleMenu(true); });
  $('#closeMenu, #drawerOverlay').on('click', function () { toggleMenu(false); });
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
      toggleMenu(false);
      toggleCart(false);
    }
  });

  /* ---------------- Cart sidebar ---------------- */
  var $cartDrawer = $('#cartDrawer');
  function toggleCart(open) {
    $body.toggleClass('cart-open', open);
    $cartDrawer.attr('aria-hidden', !open);
    $('[data-cart-open]').attr('aria-expanded', open);
  }
  $(document).on('click', '[data-cart-open]', function (e) {
    e.preventDefault();
    toggleMenu(false);
    toggleCart(true);
  });
  $(document).on('click', '[data-cart-close]', function () { toggleCart(false); });

  // accordion inside drawer
  $drawer.on('click', '.js-acc', function (e) {
    e.preventDefault();
    var $li = $(this).parent();
    var $sub = $li.find('> .drawer-sub');
    var opening = !$li.hasClass('open');
    $drawer.find('li.open').removeClass('open').find('> .drawer-sub').css('max-height', 0);
    if (opening) { $li.addClass('open'); $sub.css('max-height', $sub[0].scrollHeight); }
  });

  /* ---------------- Generic fade slider ---------------- */
  function FadeSlider(opts) {
    var $items = $(opts.items), index = 0, timer = null;
    if ($items.length < 2) return { go: $.noop };

    function go(i) {
      index = (i + $items.length) % $items.length;
      $items.removeClass('is-active').eq(index).addClass('is-active');
      if (opts.dots) $(opts.dots).removeClass('is-active').eq(index).addClass('is-active');
    }
    function start() { stop(); timer = setInterval(function () { go(index + 1); }, opts.delay); }
    function stop() { clearInterval(timer); }

    $(opts.hoverRoot).on('mouseenter focusin', stop).on('mouseleave focusout', start);
    start();
    return { go: go, next: function () { go(index + 1); start(); }, prev: function () { go(index - 1); start(); } };
  }

  var top = FadeSlider({ items: '.topbar-item', hoverRoot: '#topbarSlider', delay: 5000 });
  $('#topbarSlider').on('click', '.topbar-arrow', function () {
    var dir = +$(this).data('dir');
    (dir > 0 ? top.next : top.prev)();
  });

  var hero = FadeSlider({ items: '.hero-slide', dots: '.hero-dots button', hoverRoot: '#hero', delay: 6500 });
  $('.hero-dots').on('click', 'button', function () { hero.go(+$(this).data('slide')); });

  /* ---------------- Product image gallery ---------------- */
  $(document).on('click', '[data-gallery-step]', function () {
    var $gallery = $(this).closest('[data-gallery-images]');
    var images = JSON.parse($gallery.attr('data-gallery-images'));
    var index = Number($gallery.attr('data-gallery-index')) || 0;
    var nextIndex = (index + Number($(this).data('gallery-step')) + images.length) % images.length;

    $gallery.attr('data-gallery-index', nextIndex);
    $gallery.find('.product-gallery-main').attr('src', images[nextIndex]);
    $('#productGalleryCounter').text((nextIndex + 1) + ' / ' + images.length);
  });

  /* ---------------- Frontend shop filters ---------------- */
  var $shop = $('[data-shop]');
  if ($shop.length) {
    var $grid = $shop.find('[data-shop-grid]');
    var $cards = $grid.find('[data-product-card]');
    var $search = $shop.find('[data-shop-search]');
    var $category = $shop.find('[data-shop-category]');
    var $sort = $shop.find('[data-shop-sort]');
    var $price = $shop.find('[data-shop-price]');
    var $priceOutput = $shop.find('[data-shop-price-output]');
    var $sale = $shop.find('[data-shop-sale]');
    var $count = $shop.find('[data-shop-count]');
    var $empty = $shop.find('[data-shop-empty]');
    var initialCategory = new URLSearchParams(window.location.search).get('category');

    if (initialCategory && $category.find('option').filter(function () {
      return this.value === initialCategory;
    }).length) {
      $category.val(initialCategory);
    }

    function updateShop() {
      var query = $.trim($search.val()).toLocaleLowerCase();
      var category = $category.val();
      var maxPrice = Number($price.val());
      var saleOnly = $sale.is(':checked');
      var sort = $sort.val();
      var cards = $cards.get().sort(function (a, b) {
        var priceDifference = Number(a.dataset.price) - Number(b.dataset.price);
        if (sort === 'price-asc') return priceDifference;
        if (sort === 'price-desc') return -priceDifference;
        if (sort === 'rating') return Number(b.dataset.rating) - Number(a.dataset.rating);
        return Number(a.dataset.productId) - Number(b.dataset.productId);
      });
      var visibleCount = 0;

      $.each(cards, function (_, card) {
        var $card = $(card);
        var matches = (!query || card.dataset.search.toLocaleLowerCase().indexOf(query) !== -1)
          && (category === 'all' || card.dataset.category === category)
          && Number(card.dataset.price) <= maxPrice
          && (!saleOnly || card.dataset.discount === '1');

        $grid.append(card);
        $card.prop('hidden', !matches);
        if (matches) visibleCount++;
      });

      $priceOutput.text(maxPrice.toFixed(2) + '$');
      $count.text($count.data('count-template').replace(':count', visibleCount).replace(':total', cards.length));
      $empty.prop('hidden', visibleCount !== 0);
    }

    $shop.on('input change', '[data-shop-search], [data-shop-category], [data-shop-sort], [data-shop-price], [data-shop-sale]', updateShop);
    updateShop();
  }

  /* ---------------- Toast ---------------- */
  var toastTimer;
  function toast(msg) {
    var $t = $('#toast').text(msg).addClass('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { $t.removeClass('show'); }, 2600);
  }

  /* ---------------- Newsletter (AJAX) ---------------- */
  $('#newsletterForm').on('submit', function (e) {
    e.preventDefault();
    var $form = $(this), $btn = $form.find('button[type=submit]'), $msg = $('#nlMsg');

    $btn.prop('disabled', true);
    $msg.removeClass('is-error').text('');

    $.ajax({ url: $form.attr('action'), method: 'POST', data: $form.serialize(), dataType: 'json' })
      .done(function (res) {
        $msg.text(res.message);
        $form[0].reset();
      })
      .fail(function (xhr) {
        var res = xhr.responseJSON || {};
        var msg = (res.errors && res.errors.email && res.errors.email[0]) || res.message || C.i18n.nlError;
        $msg.addClass('is-error').text(msg);
      })
      .always(function () { $btn.prop('disabled', false); });
  });

  /* ---------------- Add to cart (AJAX) ---------------- */
  function refreshCart(res) {
    $('.cart-count').text(res.count);
    $('#cartItems').html(res.cartHtml);
    $('#cartSubtotal').text(res.subtotal + '$');
  }

  $(document).on('click', '.cart-quantity-action, .cart-remove-action', function () {
    var $button = $(this);
    var $item = $button.closest('.cart-item').addClass('is-loading');
    var $actions = $item.find('button').prop('disabled', true);

    $.post(C.routes.cartUpdate, {
      product_id: $button.data('id'),
      action: $button.data('cart-action'),
    }, null, 'json')
      .done(refreshCart)
      .fail(function () { toast(C.i18n.nlError); })
      .always(function () {
        $item.removeClass('is-loading');
        $actions.prop('disabled', false);
      });
  });

  $(document).on('click', '.add-cart', function () {
    var $btn = $(this).addClass('is-loading');

    $.post(C.routes.cart, { product_id: $btn.data('id') }, null, 'json')
      .done(function (res) {
        refreshCart(res);
        toast(res.message);
      })
      .fail(function () { toast(C.i18n.nlError); })
      .always(function () { $btn.removeClass('is-loading'); });
  });

  /* ---------------- Image fallback (لو الصورة مش موجودة) ---------------- */
  var placeholder = 'data:image/svg+xml;utf8,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">' +
    '<rect width="600" height="600" fill="#e9e2d6"/><path d="M180 390l80-100 60 70 40-50 60 80z" fill="#cfc4b2"/>' +
    '<circle cx="230" cy="230" r="28" fill="#cfc4b2"/></svg>'
  );
  document.addEventListener('error', function (e) {
    var img = e.target;
    if (img.tagName === 'IMG' && !img.dataset.fallback) {
      img.dataset.fallback = '1';
      img.src = placeholder;
    }
  }, true);

})(jQuery);
