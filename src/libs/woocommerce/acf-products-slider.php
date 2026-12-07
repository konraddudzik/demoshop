
<?php

/**
 * Pobieranie produktów WooCommerce dla bloku ACF produkty-slider.
 */
function get_woo_products($fields = []) {

    if (!function_exists('wc_get_products')) {
        return [];
    }

    $source = $fields['source'] ?? 'latest';
    $limit  = absint($fields['limit'] ?? 8);

    $args = [
        'status'  => 'publish',
        'limit'   => $limit ?: 8,
        'orderby' => 'date',
        'order'   => 'DESC',
    ];

    switch ($source) {

        case 'popular':
            $args['orderby'] = 'popularity';
            break;

        case 'latest':
            $args['orderby'] = 'date';
            break;

        case 'sale':
            $ids = wc_get_product_ids_on_sale();

            if (!$ids) {
                return [];
            }

            $args['include'] = $ids;
            break;

        case 'featured':
            $args['featured'] = true;
            break;

        case 'category':
            $category_id = absint($fields['category'] ?? 0);

            if (!$category_id) {
                return [];
            }

            $slug = get_term_field('slug', $category_id, 'product_cat');

            if (is_wp_error($slug)) {
                return [];
            }

            $args['category'] = [$slug];
            break;

        case 'manual':
            $ids = array_filter(
                array_map('absint', (array) ($fields['selected_products'] ?? []))
            );

            if (!$ids) {
                return [];
            }

            $args['include'] = $ids;
            $args['orderby'] = 'include';
            break;
    }

    $woo_products = wc_get_products($args);

    if (!$woo_products) {
        return [];
    }

    $items = [];

    foreach ($woo_products as $product) {

        $post = \Timber\Timber::get_post($product->get_id());

        if (!$post) {
            continue;
        }

        $quantity_html = '';

        if (!empty($fields['show_quantity'])) {

            ob_start();

            woocommerce_quantity_input(
                [
                    'min_value'   => $product->get_min_purchase_quantity(),
                    'max_value'   => $product->get_max_purchase_quantity(),
                    'input_value' => 1,
                ],
                $product,
                true
            );

            $quantity_html = ob_get_clean();
        }

        $items[] = [
            'product'       => $product,
            'post'          => $post,
            'quantity_html' => $quantity_html,
        ];
    }

    return $items;
}


/**
 * Udostępnienie funkcji w Twig.
 */
add_filter('timber/twig', function ($twig) {

    $twig->addFunction(
        new \Twig\TwigFunction('get_woo_products', 'get_woo_products')
    );

    return $twig;
});
