<?php
// SHORTCODE DO KARUZELI PRODUKTOW - PRODUCTS SLIDER

use Timber\Timber;

add_shortcode('woo_products_slider', function ($atts) {

    if (!class_exists('WooCommerce')) {
        return '';
    }

    $atts = shortcode_atts([
        'ids'         => '',
        'title'       => '',
        'limit'       => 8,
        'columns'     => 4,
        'tablet'      => 3,
        'mobile'      => 2,
        'show_arrows' => 'yes',
    ], $atts, 'woo_products_slider');

    $ids = array_filter(
        array_map('absint', explode(',', $atts['ids']))
    );

    if (empty($ids)) {
        return '';
    }

    $ids = array_slice(array_unique($ids), 0, absint($atts['limit']));

    $found_products = wc_get_products([
        'include' => $ids,
        'status'  => 'publish',
        'limit'   => count($ids),
        'orderby' => 'include',
        'return'  => 'objects',
    ]);

    if (empty($found_products)) {
        return '';
    }

    $show_quantity = (
        'yes' === get_option('demoshop_archive_quantity_enabled', 'no')
    );

    $products = [];

    foreach ($found_products as $product) {

        if (!$product->is_visible()) {
            continue;
        }

        $post = Timber::get_post($product->get_id());

        if (!$post) {
            continue;
        }

        $quantity_html = '';

        if (
            $show_quantity
            && $product->is_type('simple')
            && $product->is_purchasable()
            && $product->is_in_stock()
            && !$product->is_sold_individually()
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

    if (empty($products)) {
        return '';
    }

    return Timber::compile(
        'woocommerce/components/products-slider.twig',
        [
            'slider_id'   => wp_unique_id('woo-products-slider-'),
            'title'       => sanitize_text_field($atts['title']),
            'products'    => $products,
            'columns'     => max(1, min(6, absint($atts['columns']))),
            'tablet'      => max(1, min(6, absint($atts['tablet']))),
            'mobile'      => max(1, min(6, absint($atts['mobile']))),
            'show_arrows' => $atts['show_arrows'] === 'yes',
        ]
    );
});
