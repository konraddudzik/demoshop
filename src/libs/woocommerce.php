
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
        'title'   => 'Układ galerii produktu',
        'desc'    => 'Wybierz sposób wyświetlania zdjęć na stronie produktu.',
        'id'      => 'demoshop_gallery_layout',
        'type'    => 'select',
        'default' => 'below',
        'options' => [
            'below' => 'Miniatury pod głównym zdjęciem',
            'side'  => 'Miniatury obok głównego zdjęcia',
            'grid'  => 'Kafelki – siatka 2 kolumny',
        ],
    ];
    // Ustawienia koszyka.
        $settings[] = [
            'type' => 'title',
            'title' => 'Ustawienia koszyka',
            'id' => 'demoshop_cart_options',
        ];

        $settings[] = [
            'title'   => 'Sposób wyświetlania po dodaniu produktu',
            'desc'    => 'Wybierz, co ma się wyświetlać po dodaniu produktu do koszyka.',
            'id'      => 'demoshop_cart_display_mode',
            'type'    => 'select',
            'default' => 'popup',
            'options' => [
                'popup'     => 'Popup – okno potwierdzenia',
                'slidecart' => 'Slidecart – wysuwany koszyk',
            ],
        ];

        $settings[] = [
            'type' => 'sectionend',
            'id'   => 'demoshop_cart_options',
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





// Budowanie listy kategorii na menu cats_menu

add_filter( 'timber/context', function ( $context ) {

	$top = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
	] );

	$context['product_cat_menu_mb'] = array_map(
		'build_term_item_mb',
		$top
	);

	return $context;
} );

/**
 * Rekurencyjnie buduje strukturę kategorii
 * kompatybilną z Timber\MenuItem.
 *
 * @param WP_Term $term
 * @param int     $depth
 * @return array
 */
function build_term_item_mb( WP_Term $term, int $depth = 0 ): array {

	$item = [
		'id'      => $term->term_id,
		'title'   => $term->name,
		'link'    => get_term_link( $term ),
		'target'  => '_self',

		// klasy w formacie z wp_nav_menu()
		'classes' => [
			'menu-item',
			'menu-item-' . $term->term_id,
			'menu-item-type-taxonomy',
			'menu-item-object-product_cat',
			'menu-item-depth-' . $depth,
		],

		// a11y
		'aria'    => [
			'haspopup' => 'false',
		],

		'children' => [],
	];

	/* ------ rekurencja ------ */
	$children = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,      // zwykle chcesz pomijać puste
		'parent'     => $term->term_id,
	] );

	if ( $children ) {
		$item['classes'][]      = 'menu-item-has-children';
		$item['aria']['haspopup'] = 'true';

		$item['children'] = array_map(
			function ( $child ) use ( $depth ) {
				return build_term_item_mb( $child, $depth + 1 );   // ← tu była pomyłka
			},
			$children
		);
	}

	return $item;
}


function build_term_item( WP_Term $term ) {
	$icon_id  = get_term_meta( $term->term_id, 'thumbnail_id', true );
	$icon_url = $icon_id ? wp_get_attachment_image_url( $icon_id, 'thumbnail' ) : '';
	return [
		'id'       => $term->term_id,
		'title'    => $term->name,
		'link'     => get_term_link( $term ),
		'icon'     => $icon_url,
		'children' => array_map(
			'build_term_item',
			get_terms( [
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => $term->term_id,
			] )
		),
	];
}

add_filter( 'timber/context', function ( $context ) {
	$parent_terms = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
	] );

	$context['product_cat_menu'] = array_map( 'build_term_item', $parent_terms );

	return $context;
} );


/**
 * Aktualizacja fragmentów koszyka AJAX.
 */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {

    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return $fragments;
    }

    $fragments['span.cart-count'] = sprintf(
        '<span class="cart-count">%s</span>',
        WC()->cart->get_cart_contents_count()
    );

    $fragments['span.cart-amount'] = sprintf(
        '<span class="cart-amount">%s</span>',
        WC()->cart->get_cart_total()
    );

    $fragments['span.slidecart__count'] = sprintf(
        '<span class="slidecart__count">(%s)</span>',
        WC()->cart->get_cart_contents_count()
    );

    $fragments['strong.slidecart__total-value'] = sprintf(
        '<strong class="slidecart__total-value">%s</strong>',
        WC()->cart->get_cart_total()
    );

    ob_start();
    woocommerce_mini_cart();
    $mini_cart = ob_get_clean();

    $fragments['div.widget_shopping_cart_content'] =
        '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>';

    return $fragments;
});
/**
 * Własna kontrolka ilości w slidecarcie.
 */
add_filter( 'woocommerce_widget_cart_item_quantity', function ( $html, $cart_item, $cart_item_key ) {

    $product = $cart_item['data'];

    if ( ! $product || ! $product->exists() ) {
        return $html;
    }

    $quantity = $cart_item['quantity'];

    $price = apply_filters(
    'woocommerce_cart_item_price',
    WC()->cart->get_product_price( $product ),
    $cart_item,
    $cart_item_key
);

    return sprintf(
        '<div class="slidecart-product-quantity">
            <div class="slidecart-qty">
                <button type="button" class="slidecart-qty__minus" aria-label="Zmniejsz ilość">−</button>
                <input
                    type="number"
                    class="slidecart-qty__input"
                    value="%1$d"
                    min="1"
                    step="1"
                    data-cart-item-key="%2$s"
                    aria-label="Ilość produktu"
                >
                <button type="button" class="slidecart-qty__plus" aria-label="Zwiększ ilość">+</button>
            </div>
            <span class="slidecart-product-quantity__price">%3$s</span>
        </div>',
        $quantity,
        esc_attr( $cart_item_key ),
        $price
    );

}, 10, 3 );
/**
 * AJAX – aktualizacja ilości produktu w slidecarcie.
 */
add_action( 'wp_ajax_demoshop_update_cart_quantity', 'demoshop_update_cart_quantity' );
add_action( 'wp_ajax_nopriv_demoshop_update_cart_quantity', 'demoshop_update_cart_quantity' );

function demoshop_update_cart_quantity() {

    check_ajax_referer( 'demoshop_update_cart', 'nonce' );

    if ( ! WC()->cart ) {
        wp_send_json_error();
    }

    $cart_item_key = isset( $_POST['cart_item_key'] )
        ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) )
        : '';

    $quantity = isset( $_POST['quantity'] )
        ? absint( $_POST['quantity'] )
        : 1;

    if ( ! $cart_item_key || ! isset( WC()->cart->get_cart()[ $cart_item_key ] ) ) {
        wp_send_json_error([
            'message' => 'Nie znaleziono produktu w koszyku.',
        ]);
    }

    WC()->cart->set_quantity( $cart_item_key, $quantity, true );

    // Pobieramy aktualne fragmenty WooCommerce.
    $fragments = apply_filters( 'woocommerce_add_to_cart_fragments', [] );

    wp_send_json_success([
        'fragments' => $fragments,
    ]);
}