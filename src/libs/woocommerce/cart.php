<?php
add_action( 'woocommerce_before_cart', 'cart_icon_2', 20 );

function cart_icon_2(){

        ?>
        <div class="cart_top">
            <div class="cart_col active_cart">
                <div class="text_side">
                    <?php
                        echo  'Twój koszyk' ;    
                    ?>  
                </div>
            </div>

            <div class="cart_col">
                <div class="text_side">
                <?php
                        echo  'Dostawa i płatność' ;
                ?>  
                </div>
            </div>
            
            <div class="cart_col">
                <div class="text_side">
                    <?php
                        echo  'Gotowe' ;
                    ?>  
                </div>
            </div>
        </div>


    <?php
    
}

add_action( 'woocommerce_before_checkout_form', 'cart_icon_checkout', 10 );

function cart_icon_checkout(){

    ?>
    <div class="cart_top">
        <div class="cart_col">
            <div class="text_side">
               <?php
                    echo  '<a href="/koszyk/">Twój koszyk</a>' ;
                ?>  
            </div>
        </div>

        <div class="cart_col active_cart">
            <div class="text_side">
                <?php
                    echo  'Dostawa i płatność' ;
                ?>
            </div>
        </div>
        
        <div class="cart_col">
            <div class="text_side">
                 <?php
                    echo  'Gotowe' ;
                ?>  
            </div>
        </div>
    </div>
    
<?php

}

add_action( 'woocommerce_before_thankyou', 'cart_icon_thanupage', 10 );

function cart_icon_thanupage(){

    ?>
    
    <div class="cart_top">
        <div class="cart_col">
            <div class="text_side">
                <?php
                        echo  'Twój koszyk' ;
                ?>  
            </div>
        </div>

        <div class="cart_col">
            <div class="text_side">
                <?php
                        echo  'Dostawa i płatność' ;
                ?>
            </div>
        </div>
        
        <div class="cart_col active_cart">
            <div class="text_side">
                 <?php
                        echo  'Gotowe' ;
                ?>  
            </div>
        </div>
    </div>

<?php

}

// add_action('woocommerce_before_cart_table','upcart_title');
function upcart_title(){
    echo "<h3 class='section__title section__title--verylow'>Zawartość koszyka</h3>";
}

add_action('woocommerce_after_cart_totals','continue_shopping');
function continue_shopping(){
	?>
    <div class="backtoshopdiv">
        <a href="/sklep" class="bactoshopbtn">Kontynuuj zakupy</a>
    </div>

    <?php
}
add_action( 'wp_loaded', 'custom_woocommerce_empty_cart_action', 20 );
function custom_woocommerce_empty_cart_action() {
    if ( isset( $_GET['empty_cart'] ) && 'yes' === esc_html( $_GET['empty_cart'] ) ) {
        WC()->cart->empty_cart();

        $referer  = wp_get_referer() ? esc_url( remove_query_arg( 'empty_cart' ) ) : wc_get_cart_url();
        wp_safe_redirect( $referer );
    }
}


// add_action( 'woocommerce_review_order_before_submit', 'bbloomer_add_checkout_privacy_policy', 9 );
// add_action( 'woocommerce_checkout_process', 'bbloomer_not_approved_privacy' );
// add_action( 'woocommerce_review_order_before_submit', 'bbloomer_add_checkout_regulation', 9 );
// add_action( 'woocommerce_checkout_process', 'bbloomer_not_approved_regulation' );




function bbloomer_add_checkout_privacy_policy() {

	woocommerce_form_field( 'privacy_policy', array(
	'type'          => 'checkbox',
	'class'         => array('form-row privacy'),
	'label_class'   => array('woocommerce-form__label woocommerce-form__label-for-checkbox checkbox'),
	'input_class'   => array('woocommerce-form__input woocommerce-form__input-checkbox input-checkbox'),
	'required'      => true,
	'label'         => 'Twoje dane osobowe będą wykorzystywane do przetwarzania Twoich zamówień, obsługi Twojego serwisu oraz do innych celów opisanych w naszej <a href="/polityka-prywatnosci/" target="_blank">polityce prywatności</a>.',
	));

}
function bbloomer_not_approved_privacy() {
    if ( ! (int) isset( $_POST['privacy_policy'] ) ) {
        wc_add_notice( __( 'Wymagane zaznaczenie zgody dotyczące polityki prywatności' ), 'error' );
    }
}
function bbloomer_add_checkout_regulation() {

	woocommerce_form_field( 'regulation', array(
	'type'          => 'checkbox',
	'class'         => array('form-row privacy'),
	'label_class'   => array('woocommerce-form__label woocommerce-form__label-for-checkbox checkbox'),
	'input_class'   => array('woocommerce-form__input woocommerce-form__input-checkbox input-checkbox'),
	'required'      => true,
	'label'         => 'Akceptuję warunki zawarte w <a href="/regulamin/" target="_blank">regulaminie</a>',
	));

}
function bbloomer_not_approved_regulation() {
    if ( ! (int) isset( $_POST['regulation'] ) ) {
        wc_add_notice( __( 'Wymagane zaznaczenie zgody dotyczące regulaminu' ), 'error' );
    }
}



add_action( 'woocommerce_before_cart_totals', 'display_title_form_below_proceed_checkout', 25 );
 
function display_title_form_below_proceed_checkout() {
   ?> 
   <h3 class="hyc"><div class="hycbox"> <div class="section__title section__title--verylow">TWOJE ZAMÓWIENIE</div> <div class="shopcoupon"></div></div></h3>
      
   <?php
}
add_action( 'woocommerce_after_cart_totals', 'display_coupon_form_after_proceed_checkout', 25 );
 
function display_coupon_form_after_proceed_checkout() {
   ?> 
      <form class="woocommerce-coupon-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
         <?php if ( wc_coupons_enabled() ) { ?>
            <div class="coupon under-proceed">
                <b>Masz kupon rabatowy?</b>
               <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Wprowadź kod kuponu', 'woocommerce' ); ?>" style="width: 100%" /> 
               <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>" style="width: 100%"><?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?></button>
               <small>Kod zostanie zastosowany na stronie kasy</small>
            </div>
         <?php } ?>
      </form>
   <?php
}


//  function njengah_regularsale_price_at_cart( $old_display, $cart_item, $cart_item_key ) {
// 	$product = $cart_item['data'];
// 	if ( $product ) {
// 		return $product->get_price_html();
// 	}
// 	return $old_display;
//      }
//     add_filter( 'woocommerce_cart_item_price', 'njengah_regularsale_price_at_cart', 10, 3 );
    


    








    add_filter( 'woocommerce_cart_item_price', 'filter_cart_item_price', 10, 3 );
function filter_cart_item_price( $price_html, $cart_item, $cart_item_key ) {
    if( $cart_item['data']->is_on_sale() ) {
        return $cart_item['data']->get_price_html();
    }
    return $price_html;
}

// add_filter( 'woocommerce_cart_item_subtotal', 'filter_cart_item_subtotal', 10, 3 );
function filter_cart_item_subtotal( $subtotal_html, $cart_item, $cart_item_key ){
    $product    = $cart_item['data'];
    $quantity   = $cart_item['quantity'];
    $tax_string = '';
    if ( $product->is_taxable() ) {
        if ( WC()->cart->display_prices_including_tax() ) {
            $regular_price = wc_get_price_including_tax( $product, array( 'qty' => $quantity, 'price' => $product->get_regular_price() ) );
            $active_price  = wc_get_price_including_tax( $product, array( 'qty' => $quantity ) );
            
            if ( ! wc_prices_include_tax() && WC()->cart->get_subtotal_tax() > 0 ) {
                $tax_string = ' <small class="tax_label">' . WC()->countries->inc_tax_or_vat() . '</small>';
            }
        } else {
            $regular_price = wc_get_price_excluding_tax( $product, array( 'qty' => $quantity, 'price' => $product->get_regular_price() ) );
            $row_price     = wc_get_price_excluding_tax( $product, array( 'qty' => $quantity ) );

            if ( wc_prices_include_tax() && WC()->cart->get_subtotal_tax() > 0 ) {
                $tax_string = ' <small class="tax_label">' . WC()->countries->ex_tax_or_vat() . '</small>';
            }
        }
    } else {
        $regular_price = $product->get_regular_price() * $quantity;
        $active_price  = $product->get_price() * $quantity;
    }

    if( $product->is_on_sale() ) {
        return wc_format_sale_price( $regular_price, $active_price ) . $product->get_price_suffix() . $tax_string;
    }

    return $subtotal_html;
}








/**
 * @snippet    WooCommerce Show Product Image @ Checkout Page
*/

add_filter( 'woocommerce_cart_item_name', 'ts_product_image_on_checkout', 10, 3 );

function ts_product_image_on_checkout( $name, $cart_item, $cart_item_key ) {  

    /* Return if not checkout page */
    if ( ! is_checkout() ) {
        return $name;
    }

    /* Get product object */
    $_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );

    /* Get product thumbnail */
    $thumbnail = $_product->get_image();

    /* Add wrapper to image and add some css */
    $image = '<div class="ts-product-image" style="width: 52px; height: 45px; display: inline-block; padding-right: 7px; vertical-align: middle;">'
                . $thumbnail .
            '</div>';

    /* Prepend image to name and return it */
    return $image . $name;

}

    function disable_shipping_calc_on_cart( $show_shipping ) {
        // var_dump($show_shipping);
        if( is_cart() ) {
             return false;
        }
        return $show_shipping;
    }
    add_filter( 'woocommerce_cart_ready_to_calc_shipping', 'disable_shipping_calc_on_cart', 99 );
    
   
    // add_filter( 'woocommerce_package_rates' , 'businessbloomer_sort_shipping_methods', 10, 2 );
   
    function businessbloomer_sort_shipping_methods( $rates, $package ) {
        if ( empty( $rates ) ) return;
        
        if ( ! is_array( $rates ) ) return;
        
        uasort( $rates, function ( $a, $b ) { 
            
            if ( $a == $b ) return 0;
            return ( $a->cost < $b->cost ) ? -1 : 1; 
        } );
        
        return $rates;
       
        // NOTE: BEFORE TESTING EMPTY YOUR CART
           
    }


   

    // add_filter( 'woocommerce_cart_item_name', 'divi_engine_sku_cart_page', 99, 3 );
    function divi_engine_sku_cart_page( $item_name, $cart_item, $cart_item_key  ) {
        // The WC_Product object
        $product = $cart_item['data'];
        // Get the  SKU
        $sku = $product->get_sku();
    
        // When sku doesn't exist
        if(empty($sku)) return $item_name;
    
        // Add the sku
        $item_name .= '<br><small class="product-sku">' . __( "SKU: ", "woocommerce") . $sku . '</small>';
    
        return $item_name;
    }

    // add_filter( 'woocommerce_cart_item_subtotal', 'change_checkout_item_subtotal_html', 10, 3 );
    function change_checkout_item_subtotal_html( $subtotal_html, $cart_item, $cart_item_key ) {
        $subtotal = $cart_item['line_total'];
        
        return '<span class="nettoprice">'.__("netto ", "woocommerce").number_format( round($subtotal, 1), 2,'.', ' ' ).' zł</span><br />brutto '. $subtotal_html;
    }

    
    function add_free_shipinfo_top() {
        global $woocommerce;
        $how_in_cart =  $woocommerce->cart->cart_contents_total+$woocommerce->cart->tax_total;
    
        $freeship = 250;
        $how_brakuje = $freeship - $how_in_cart;
        // $perc = 100 - $how_brakuje ;
        $perc1 = ($how_in_cart / $freeship) * 100;
        $perc = 100 - $perc1;
        echo "<div class='topcartboxmain'>";
        echo "<h3 class='section__title section__title--verylow'>ZAWARTOŚĆ KOSZYKA</h3>";
        
        echo '</div>';
        
        }
    add_action( 'woocommerce_before_cart_table', 'add_free_shipinfo_top', 30 );



    // add_filter( 'woocommerce_cart_shipping_method_full_label', 'filter_woocommerce_cart_shipping_method_full_label', 10, 2 );

    function filter_woocommerce_cart_shipping_method_full_label( $label, $method ) {
       // Use the condition here with $method to apply the image to a specific method.
    
        if(( $method->instance_id == "7" )) {
            $label = "<div class='shipwrap'><img src='/wp-content/themes/coffee/assets/gfx/inpost.svg' alt='inpost' width='50' /><div class='shipname'>" . $label ."</div></div>";
        }else if(( $method->instance_id == "6" ))  {
            $label = "<div class='shipwrap'><img src='/wp-content/themes/coffee/assets/gfx/paczkomat.png' alt='paczkomat' width='50' /><div class='shipname'>" . $label."</div></div>";
        }
       return $label;
    }



// add_filter( 'woocommerce_cart_item_price', 'kd_custom_price_message' );
// add_filter( 'woocommerce_cart_total', 'kd_custom_price_message' ); 

function kd_custom_price_message( $price ) {
    $afterPriceSymbol = ' <span class="pricesuffix"> /szt</span>';
    
    return $price . $afterPriceSymbol;
}



function cw_discount() {
    global $woocommerce;
    $cw_discount = 0;
    foreach ( $woocommerce->cart->get_cart() as $cw_cart_key => $values) {
        $_product = $values['data'];
        if ( $_product->is_on_sale() ) {
             $regular_price = $_product->get_regular_price();
             $sale_price = $_product->get_sale_price();
             $discount = ($regular_price - $sale_price) * $values['quantity'];
             $cw_discount += $discount;
         }
    }
    if ( $cw_discount > 0 ) {
         echo '<tr class="cart-discount">
     <th>'. __( 'Oszczędzasz', 'woocommerce' ) .'</th>
     <td data-title=" '. __( 'Oszczędzasz', 'woocommerce' ) .' ">'
             . wc_price( $cw_discount + $woocommerce->cart->discount_cart ) .'</td>
     </tr>';
     }
 }
 add_action( 'woocommerce_cart_totals_after_order_total', 'cw_discount');
 add_action( 'woocommerce_review_order_after_order_total', 'cw_discount');




// Change button text
function ts_change_proceed_to_checkout_text($translated_text, $text, $domain) {
    if ($text === 'Proceed to checkout') {
    $translated_text = 'Adres i dostawa'; // Change to your desired text
    }
    return $translated_text;
    }
    
    add_filter('gettext', 'ts_change_proceed_to_checkout_text', 20, 3);



    function get_lowest_price_last_30_days($product_id) {
        $lowest_price_data = get_post_meta($product_id, '_iwo_price_lowest', true);
    
        if (!$lowest_price_data) {
            return false;
        }
    
        $lowest_price = maybe_unserialize($lowest_price_data);
    
        if (!isset($lowest_price['price'], $lowest_price['timestamp'])) {
            return false;
        }
    
        $price = $lowest_price['price'];
        $timestamp = $lowest_price['timestamp'];
    
        // Sprawdzenie, czy nie minęło 30 dni
        if ($timestamp >= strtotime('-30 days')) {
            return wc_price($price); // Formatowanie ceny WooCommerce
        }
    
        return false;
    }
    
    function display_lowest_price_if_on_sale($product_id) {
        $product = wc_get_product($product_id);
    
        if ($product && $product->is_on_sale()) {
            $lowest_price = get_lowest_price_last_30_days($product_id);
    
            if ($lowest_price) {
                echo '<p class="lowest-price">Najniższa cena z 30 dni: ' . $lowest_price . '</p>';
            }
        }
    }

add_filter( 'woocommerce_cart_item_subtotal', function( $subtotal, $cart_item, $cart_item_key ) {
    $product = $cart_item['data'];

    // Sprawdź, czy jest przecena
    $regular_price = $product->get_regular_price();
    $sale_price = $product->get_price();

    if ( $regular_price > $sale_price ) {
        // Oblicz cenę oryginalną razy ilość
        $regular_total = wc_price( $regular_price * $cart_item['quantity'] );
        $sale_total    = wc_price( $sale_price * $cart_item['quantity'] );

        $subtotal = '<del class="product-subtotal--regular">' . $regular_total . '</del> <ins class="product-subtotal--sale">' . $sale_total . '</ins>';
    }

    return $subtotal;
}, 10, 3 );
add_filter( 'woocommerce_product_tabs', 'zmien_tytul_zakladki_dodatkowe_info', 98 );
function zmien_tytul_zakladki_dodatkowe_info( $tabs ) {
    if ( isset( $tabs['additional_information'] ) ) {
        $tabs['additional_information']['title'] = 'Dane techniczne';
    }
    return $tabs;
}







/**
 * @snippet       Plus Minus Quantity Buttons @ WooCommerce Product Page & Cart
 */
  
// -------------
// 1. Show plus minus buttons
  
add_action( 'woocommerce_after_quantity_input_field', 'silva_display_quantity_plus' );

function silva_display_quantity_plus() {
        if (is_cart()){
        echo '<button type="button" class="plus" >+</button>';
        echo "</div>";
        echo "</div>";
      }
   }

  
add_action( 'woocommerce_before_quantity_input_field', 'silva_display_quantity_minus' );
function silva_display_quantity_minus() {
         if (is_cart()){
         echo "<div class='quantity__wrapp'>";
         echo "<div class='start_quantity'>";
         echo '<button type="button" class="minus" >-</button>';
      }
   }
// -------------





/**
 * Cross-selle w koszyku jako slider produktów.
 */

remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );

add_action( 'woocommerce_after_cart', 'demoshop_cart_cross_sell_slider', 50 );

function demoshop_cart_cross_sell_slider() {

    if ( ! WC()->cart || WC()->cart->is_empty() ) {
        return;
    }

    $cross_sell_ids = [];
    $cart_product_ids = [];

    foreach ( WC()->cart->get_cart() as $cart_item ) {

        $product = $cart_item['data'];

        if ( ! $product || ! $product->exists() ) {
            continue;
        }

        // Cross-selle przypisane do produktu.
        $cross_sell_ids = array_merge(
            $cross_sell_ids,
            $product->get_cross_sell_ids()
        );

        // Produkty już znajdujące się w koszyku.
        $cart_product_ids[] = $cart_item['product_id'];

        if ( ! empty( $cart_item['variation_id'] ) ) {
            $cart_product_ids[] = $cart_item['variation_id'];
        }
    }

    // Usuń duplikaty.
    $cross_sell_ids = array_unique(
        array_map( 'absint', $cross_sell_ids )
    );

    // Wyklucz produkty znajdujące się już w koszyku.
    $cross_sell_ids = array_diff(
        $cross_sell_ids,
        $cart_product_ids
    );

    if ( empty( $cross_sell_ids ) ) {
        return;
    }
    echo "<div class='separator'></div>";
    echo do_shortcode(
        '[woo_products_slider ids="' . implode( ',', $cross_sell_ids ) . '" title="ZOBACZ RÓWNIEŻ" columns="4" tablet="3" mobile="2"]'
    );
}
