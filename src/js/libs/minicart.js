import $ from 'jquery';


jQuery(function ($) {

    const $popup = $('#cart-popup');
    const $slidecart = $('#slidecart');
    const $body = $('body');

    if (!$slidecart.length) return;

    // ==========================================
    // POPUP
    // ==========================================

    function openCartPopup() {
        if (!$popup.length) return;

        closeSlidecart();

        $popup.addClass('is-open').attr('aria-hidden', 'false');
        $body.addClass('cart-popup-open');
    }

    function closeCartPopup() {
        if (!$popup.length) return;

        $popup.removeClass('is-open').attr('aria-hidden', 'true');
        $body.removeClass('cart-popup-open');
    }

    // ==========================================
    // SLIDECART
    // ==========================================

    function openSlidecart() {
        closeCartPopup();

        $slidecart.addClass('is-open').attr('aria-hidden', 'false');
        $body.addClass('slidecart-open');
    }

    function closeSlidecart() {
        $slidecart.removeClass('is-open').attr('aria-hidden', 'true');
        $body.removeClass('slidecart-open');
    }

    // ==========================================
    // KLIKNIĘCIE IKONY KOSZYKA W HEADERZE
    // Zawsze otwiera slidecart.
    // ==========================================

    $(document).on('click', '.js-cart-toggle', function (e) {
        e.preventDefault();
        openSlidecart();
    });

    // ==========================================
    // DODANIE PRODUKTU AJAX
    // ==========================================

    $(document.body).on('added_to_cart', function () {

        const mode = $slidecart.data('cart-mode');

        if (mode === 'slidecart') {
            openSlidecart();
        } else {
            openCartPopup();
        }

    });

    // ==========================================
    // ZAMYKANIE POPUP
    // ==========================================

    $popup.on(
        'click',
        '.cart-popup__continue, .cart-popup__close, .cart-popup__overlay',
        closeCartPopup
    );

    // ==========================================
    // ZAMYKANIE SLIDECART
    // ==========================================

    $slidecart.on('click', '.js-slidecart-close', closeSlidecart);

    // ==========================================
    // ESC
    // ==========================================

    $(document).on('keydown', function (e) {

        if (e.key !== 'Escape') return;

        closeCartPopup();
        closeSlidecart();

    });




    

// ==========================================
// ZMIANA ILOŚCI PRODUKTÓW
// ==========================================

        let cartUpdating = false;

        function updateCartQuantity($input, quantity) {

            if (cartUpdating) return;

            const cartItemKey = $input.data('cart-item-key');
            const ajaxUrl = $slidecart.data('ajax-url');
            const nonce = $slidecart.data('cart-nonce');

            if (!cartItemKey) return;

            quantity = Math.max(0, parseInt(quantity, 10) || 0);

            cartUpdating = true;
            $slidecart.addClass('is-loading');

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: {
                    action: 'demoshop_update_cart_quantity',
                    nonce: nonce,
                    cart_item_key: cartItemKey,
                    quantity: quantity
                },

                success: function (response) {

                    if (!response.success || !response.data.fragments) {
                        return;
                    }

                    // Aktualizacja wszystkich fragmentów WooCommerce.
                    $.each(response.data.fragments, function (selector, html) {
                        $(selector).replaceWith(html);
                    });

                    // Informacja dla innych skryptów WooCommerce.
                    $(document.body).trigger('wc_fragments_refreshed');

                },

                error: function () {
                    console.error('Nie udało się zaktualizować koszyka.');
                },

                complete: function () {
                    cartUpdating = false;
                    $slidecart.removeClass('is-loading');
                }
            });
        }


        // PLUS
        $slidecart.on('click', '.slidecart-qty__plus', function () {

            const $input = $(this).siblings('.slidecart-qty__input');
            const quantity = parseInt($input.val(), 10) || 0;

            updateCartQuantity($input, quantity + 1);

        });


        // MINUS
        $slidecart.on('click', '.slidecart-qty__minus', function () {

            const $input = $(this).siblings('.slidecart-qty__input');
            const quantity = parseInt($input.val(), 10) || 0;

            updateCartQuantity($input, quantity - 1);

        });


        // Ręczna zmiana ilości
        $slidecart.on('change', '.slidecart-qty__input', function () {

            const $input = $(this);

            updateCartQuantity($input, parseInt($input.val(), 10) || 1);

        });
});
