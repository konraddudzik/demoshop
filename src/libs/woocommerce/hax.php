<?php

add_action( 'woocommerce_update_product', 'update_product_set_sale_cat', 10, 2 );

function update_product_set_sale_cat( $product_id, $product ) {
   if ( $product->is_on_sale() ) {
       wp_add_object_terms($product_id, "promocje", 'product_cat');
   } else { // this will also remove the sale category when the product in no longer on sale
       wp_remove_object_terms($product_id, "promocje", 'product_cat');
   }
}

// add_filter( 'use_block_editor_for_post_type', 'enable_gutenberg_for_products', 10, 2 );
function enable_gutenberg_for_products( $use_block_editor, $post_type ) {
    if ( $post_type === 'product' ) {
        return true;
    }
    return $use_block_editor;
}



add_shortcode('ti_wishlist_loop_button', function ($atts) {

    $atts = shortcode_atts([
        'product_id' => 0,
    ], $atts);

    $product_id = absint($atts['product_id']);

    if (
        !$product_id ||
        !function_exists('tinvwl_view_addto_htmlloop')
    ) {
        return '';
    }

    global $product;

    // Zapamiętujemy aktualny globalny produkt.
    $original_product = $product ?? null;

    // Ustawiamy produkt z aktualnej karty.
    $product = wc_get_product($product_id);

    if (!$product) {
        $product = $original_product;
        return '';
    }

    ob_start();

    tinvwl_view_addto_htmlloop();

    $output = ob_get_clean();

    // Przywracamy poprzedni produkt.
    $product = $original_product;

    return $output;
});