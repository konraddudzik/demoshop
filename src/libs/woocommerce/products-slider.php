
<?php

use Timber\Timber;

/**
 * Shortcode:
 * [woo_products_slider type="popular" limit="8" columns="4"]
 *
 * Dostępne typy:
 * popular, category, sale, latest, featured, ids
 */

add_shortcode( 'woo_products_slider', function ( $atts ) {

    if ( ! class_exists( 'WooCommerce' ) ) {
        return '';
    }

    $atts = shortcode_atts(
        [
            'type'     => 'popular',
            'category' => '',
            'ids'      => '',
            'limit'    => 8,
            'columns'  => 4,
            'tablet'   => 3,
            'mobile'   => 2,
            'title'    => '',
        ],
        $atts,
        'woo_products_slider'
    );

    $type = sanitize_key( $atts['type'] );
    $limit = max( 1, min( 50, absint( $atts['limit'] ) ) );

    $columns = max( 1, min( 6, absint( $atts['columns'] ) ) );
    $tablet  = max( 1, min( 6, absint( $atts['tablet'] ) ) );
    $mobile  = max( 1, min( 6, absint( $atts['mobile'] ) ) );

    $args = [
        'status'  => 'publish',
        'limit'   => $limit,
        'orderby' => 'date',
        'order'   => 'DESC',
        'return'  => 'objects',
    ];

    switch ( $type ) {

        case 'popular':
            $args['orderby'] = 'popularity';
            $args['order'] = 'DESC';
            break;

        case 'category':
            if ( empty( $atts['category'] ) ) {
                return '';
            }

            $args['category'] = [
                sanitize_title( $atts['category'] )
            ];
            break;

        case 'sale':
            $args['on_sale'] = true;
            break;

        case 'featured':
            $args['featured'] = true;
            break;

        case 'latest':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;

        case 'ids':
            $ids = array_filter(
                array_map( 'absint', explode( ',', $atts['ids'] ) )
            );

            if ( empty( $ids ) ) {
                return '';
            }

            $args['include'] = $ids;
            $args['orderby'] = 'include';
            break;

        default:
            return '';
    }

    $found_products = wc_get_products( $args );

    if ( empty( $found_products ) ) {
        return '';
    }

    $show_quantity = (
        'yes' === get_option( 'demoshop_archive_quantity_enabled', 'no' )
    );

    $products = [];

    foreach ( $found_products as $product ) {

        $post = Timber::get_post( $product->get_id() );

        if ( ! $post ) {
            continue;
        }

        $quantity_html = '';

        if (
            $show_quantity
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

    if ( empty( $products ) ) {
        return '';
    }

    $context = [
        'slider_id' => wp_unique_id( 'woo-products-slider-' ),
        'title'     => sanitize_text_field( $atts['title'] ),
        'products'  => $products,
        'columns'   => $columns,
        'tablet'    => $tablet,
        'mobile'    => $mobile,
    ];

    return Timber::compile(
        'woocommerce/components/products-slider.twig',
        $context
    );
} );
