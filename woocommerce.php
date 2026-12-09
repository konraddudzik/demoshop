
<?php

use Timber\Timber;

if ( ! class_exists( Timber::class ) || ! class_exists( 'WooCommerce' ) ) {
    return;
}

$context = Timber::context();

// Liczba produktów w koszyku.
$context['cart_count'] = (
    WC()->cart
    ? WC()->cart->get_cart_contents_count()
    : 0
);


// SINGLE PRODUCT
if ( is_product() ) {

    $post = Timber::get_post();

    if ( ! $post ) {
        return;
    }

    $product = wc_get_product( $post->ID );
    $product_id = $context['post']->ID;
    $context['product'] = $product;
    if ( ! $product ) {
        return;
    }
    // Get related products
    // Pobierz powiązane ID
   $terms = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'ids']);

    $args = [
        'post_type'      => 'product',
        'posts_per_page' => 8,
        'post__not_in'   => [$product_id],
        'tax_query'      => [
            [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $terms,
            ],
        ],
        'orderby'        => 'rand',
    ];

    $context['related_products'] = Timber::get_posts($args);
    // Restore the context and loop back to the main query loop.

    $powiazane_produkty = get_field('produkty_powiazane', $product_id);

    if ($powiazane_produkty) {
        $powiazane_produkty_ar = array_map('trim', explode(' | ', $powiazane_produkty));
        $powiazane_produkty_ids = [];

        foreach ($powiazane_produkty_ar as $sku) {
            $found_id = wc_get_product_id_by_sku($sku);
            if ($found_id) {
                $powiazane_produkty_ids[] = $found_id;
            }
        }

        if (!empty($powiazane_produkty_ids)) {
            $args_powiazane = [
                'post_type'      => 'product',
                'post__in'       => $powiazane_produkty_ids,
                'orderby'        => 'post__in', // zachowaj kolejność z ACF
                'posts_per_page' => -1
            ];

            $context['powiazane_produkty'] = Timber::get_posts($args_powiazane);
        }
    }
    $content = apply_filters('the_content', $post->post_content);
    $context['post'] = $post;
    $context['product'] = $product;

    $GLOBALS['product'] = $product;

    Timber::render( 'woocommerce/single-product.twig', $context );

    return;
}


// CART
if ( is_cart() ) {

    $context['post'] = Timber::get_post();

    Timber::render( 'woocommerce/cart.twig', $context );

    return;
}


// CHECKOUT
if ( is_checkout() ) {

    $context['post'] = Timber::get_post();

    Timber::render( 'woocommerce/checkout.twig', $context );

    return;
}


// MY ACCOUNT
if ( is_account_page() ) {

    Timber::render( 'woocommerce/my-account.twig', $context );

    return;
}


// SHOP / PRODUCT CATEGORY / PRODUCT TAG / PRODUCT SEARCH
if (
    is_shop()
    || is_product_taxonomy()
    || is_post_type_archive( 'product' )
    || ( is_search() && get_query_var( 'post_type' ) === 'product' )
) {

    global $wp_query;

    // Inicjalizacja natywnej pętli WooCommerce.
    wc_setup_loop();

    // Pobieramy posty z głównego zapytania WordPressa.
    // Nie tworzymy osobnego WP_Query.
    $posts = Timber::get_posts( $wp_query );

    $products = [];

    foreach ( $posts as $post ) {

        $product = wc_get_product( $post->ID );

        if ( ! $product ) {
            continue;
        }

        $show_archive_quantity = (
            'yes' === get_option( 'demoshop_archive_quantity_enabled', 'no' )
        );

        $quantity_html = '';

        if (
            $show_archive_quantity
            && $product->is_type( 'simple' )
            && $product->is_purchasable()
            && $product->is_in_stock()
            && ! $product->is_sold_individually()
        ) {
            $quantity_html = woocommerce_quantity_input(
                [],
                $product,
                false
            );
        }

        $products[] = [
            'post'          => $post,
            'product'       => $product,
            'quantity_html' => $quantity_html,
        ];
    }

    $context['products'] = $products;

    // Globalny układ filtrów produktów.
    $context['filters_layout'] = get_option(
        'demoshop_filters_layout',
        'sidebar'
    );

    ob_start();

    if (is_active_sidebar('shop-filters')) {
        dynamic_sidebar('shop-filters');
    }

    $context['filters_widgets'] = ob_get_clean();
    // Tytuł i opis archiwum.
    
    if ( is_product_taxonomy() ) {

        $term = get_queried_object();

        // Domyślna nazwa kategorii
        $context['title'] = single_term_title('', false);

        // Standardowy opis kategorii WooCommerce
        $context['description'] = term_description(
            $term->term_id,
            $term->taxonomy
        );

        // Pola ACF kategorii
        if ( function_exists('get_field') ) {

            $custom_h1 = get_field(
                'custom_h1',
                $term->taxonomy . '_' . $term->term_id
            );

            $short_description = get_field(
                'opis_gorny_kategorii',
                $term->taxonomy . '_' . $term->term_id
            );

            // Nadpisanie H1, jeśli pole jest uzupełnione
            if ( ! empty($custom_h1) ) {
                $context['title'] = $custom_h1;
            }

            // Krótki opis nad produktami
            $context['short_description'] = $short_description;
        }
    } elseif ( is_search() ) {

        $context['title'] = sprintf(
            'Wyniki wyszukiwania: %s',
            get_search_query()
        );

        $context['description'] = '';

    } else {

        $context['title'] = get_the_title(
            wc_get_page_id( 'shop' )
        );

        $context['description'] = '';
    }
    if ( $show_archive_quantity ) {

        wp_add_inline_script(
            'scripts',
            "
            jQuery(function($) {

                $(document).on(
                    'input change',
                    '.product-card .quantity .qty',
                    function() {

                        const input = $(this);
                        const card = input.closest('.product-card');
                        const button = card.find(
                            'a.add_to_cart_button.ajax_add_to_cart'
                        ).first();

                        let quantity = parseFloat(input.val()) || 1;
                        quantity = Math.max(1, quantity);

                        button
                            .data('quantity', quantity)
                            .attr('data-quantity', quantity);
                    }
                );

            });
            ",
            'after'
        );
    }
    Timber::render(
        'woocommerce/archive-product.twig',
        $context
    );

    // Sprzątanie parametrów pętli WooCommerce.
    wc_reset_loop();

    return;
}


// Pozostałe strony WooCommerce.
Timber::render( 'page.twig', $context );
