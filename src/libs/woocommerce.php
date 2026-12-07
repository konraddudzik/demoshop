
<?php

/**
 * Ustawienia dodatkowe WooCommerce.
 */

// WooCommerce → Ustawienia → Produkty.
add_filter( 'woocommerce_get_settings_products', function ( $settings ) {

    $settings[] = [
        'title' => 'Ustawienia listingu produktów',
        'type'  => 'title',
        'id'    => 'demoshop_archive_options',
    ];
    $settings[] = [
        'title'   => 'Układ filtrów produktów',
        'desc'    => 'Wybierz położenie filtrów na stronie sklepu i kategorii produktów.',
        'id'      => 'demoshop_filters_layout',
        'type'    => 'select',
        'default' => 'sidebar',
        'options' => [
            'sidebar' => 'Lewy sidebar',
            'top'     => 'Nad produktami',
        ],
    ];
    $settings[] = [
        'title'   => 'Pole ilości na listingu',
        'desc'    => 'Pokaż pole wyboru ilości przy przycisku Dodaj do koszyka.',
        'id'      => 'demoshop_archive_quantity_enabled',
        'type'    => 'checkbox',
        'default' => 'no',
    ];

    $settings[] = [
        'type' => 'sectionend',
        'id'   => 'demoshop_archive_options',
    ];

    return $settings;
} );
add_action( 'wp_footer', function () {
    ?>
    <script>
    jQuery(function($) {

        $(document).on('click', '.product-card .quantity-minus, .product-card .quantity-plus', function() {

            const button = $(this);
            const wrapper = button.closest('.product-card__quantity');
            const input = wrapper.find('.qty');

            const step = parseFloat(input.attr('step')) || 1;
            const min = parseFloat(input.attr('min')) || 1;
            const max = parseFloat(input.attr('max')) || Infinity;

            let value = parseFloat(input.val()) || min;

            if (button.hasClass('quantity-plus')) {
                value = Math.min(value + step, max);
            } else {
                value = Math.max(value - step, min);
            }

            input.val(value).trigger('change');
        });

    });
    </script>
    <?php
});
add_action( 'wp_enqueue_scripts', function () {

    if ( ! is_shop() && ! is_product_taxonomy() ) {
        return;
    }

    $js = "
    jQuery(function($) {

        // Synchronizacja ilości z przyciskiem.
        $(document).on('input change', '.product-card .qty', function() {

            const input = $(this);
            const card = input.closest('.product-card');
            const button = card.find('.add_to_cart_button');

            const quantity = Math.max(
                1,
                parseFloat(input.val()) || 1
            );

            button.attr('data-quantity', quantity);
            button.data('quantity', quantity);
        });

        // Bezpośrednie ustawienie ilości przed AJAX.
        $(document).on('click', '.product-card .add_to_cart_button', function() {

            const button = $(this);
            const card = button.closest('.product-card');
            const input = card.find('.qty');

            if (input.length) {

                const quantity = Math.max(
                    1,
                    parseFloat(input.val()) || 1
                );

                button.attr('data-quantity', quantity);
                button.data('quantity', quantity);
            }
        });

    });
    ";

    wp_add_inline_script( 'wc-add-to-cart', $js, 'after' );

}, 20 );



/**
 * Pobiera pierwsze zdjęcie z galerii produktu.
 */
function get_product_gallery_image($product_id) {

    $product = wc_get_product($product_id);

    if (!$product) {
        return '';
    }

    $gallery_ids = $product->get_gallery_image_ids();

    if (empty($gallery_ids)) {
        return '';
    }

    return wp_get_attachment_image(
        $gallery_ids[0],
        'woocommerce_thumbnail',
        false,
        [
            'class'   => 'product-card__gallery-image',
            'loading' => 'lazy',
        ]
    );
}

add_filter('timber/twig', function ($twig) {
    $twig->addFunction(
        new \Twig\TwigFunction('get_product_gallery_image', 'get_product_gallery_image')
    );

    return $twig;
});