<?php
// add_filter( 'woocommerce_get_price_html', function ( $price_html, $product ) {

//     // Jeżeli WooCommerce nie zwróciło HTML‑u ceny.
//     if ( '' === $price_html ) {
//         return sprintf(
//             '<a class="contact-price" href="%s">KONTAKT ZE SPRZEDAWCĄ</a>',
//             esc_url( home_url( 'javascript.void(0);' ) )
//         );
//     }

//     // Normalna cena – dodaj etykietę „Cena: ”.
//     return '<span class="custom-price-label">Cena: </span>' . $price_html;

// }, 10, 2 );


add_filter( 'woocommerce_get_price_html', function ( $price_html, $product ) {

    // Jeżeli WooCommerce nie zwróciło HTML-u ceny.
    if ( '' === $price_html ) {
        return '<a class="contact-price" href="javascript:void(0);">KONTAKT ZE SPRZEDAWCĄ</a>';
    }

    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();

    $output = '<div class="custom-price-wrapper' . ( $sale_price > 0 && $sale_price < $regular_price ? ' ispromoprice' : '' ) . '">';

    // Produkt w promocji.
    if ( $sale_price > 0 && $sale_price < $regular_price ) {

        $output .= '<div class="custom-price-regular custom-price-regulardel" style="display:block;">'
            . wc_price( $regular_price )
            . '</div>';

        $output .= '<span class="custom-price-sale" style="display:block; font-weight:bold;">'
            . wc_price( $sale_price )
            . '</span>';

    } else {

        // Produkt bez promocji.
        $output .= '<span class="custom-price-regular" style="display:block; font-weight:bold;">'
            . wc_price( $product->get_price() )
            . '</span>';

    }

    $output .= '</div>';

    return $output;

}, 10, 2 );





remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );



function remove_default_woocommerce_thumbnail() {
    remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
}
add_action( 'init', 'remove_default_woocommerce_thumbnail' );


/**
 * Dezaktywujemy domyślną galerię Woo i renderujemy własną.
 */


add_action( 'wp', function () {

	/* 1️⃣  Usuń HTML galerii WooCommerce (priority 20) */
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

	/* 2️⃣  Usuń theme-support Woo, żeby Woo nie ładował swojego JS/CSS */
	remove_theme_support( 'wc-product-gallery-zoom' );
	remove_theme_support( 'wc-product-gallery-lightbox' );
	remove_theme_support( 'wc-product-gallery-slider' );

	/* 3️⃣  Opcjonalnie wyrejestruj skrypty Photoswipe/WC Gallery
	      (pomaga odchudzić stronę, zwłaszcza gdy korzystasz z własnych bibliotek) */
	add_action( 'wp_enqueue_scripts', function () {
		if ( is_product() ) {
			wp_dequeue_script( 'photoswipe-ui-default' );
			wp_dequeue_script( 'photoswipe' );
			wp_dequeue_style ( 'photoswipe' );
			wp_dequeue_script( 'wc-product-gallery' );   // Woo 8.x
		}
	}, 99 );

	/* 4️⃣  Renderuj własny widok galerii (ten, w którym masz Swiper + miniatury) */
	add_action( 'woocommerce_before_single_product_summary', function () {

		$context            = Timber::context();
		$context['product'] = wc_get_product();   // WC_Product dla Twig-a

		Timber::render( 'woocommerce/components/custom-gallery.twig', $context );

	}, 20 );
}, 20 );


/**
 * Własna galeria zdjęć dla wariantów WooCommerce.
 * WooCommerce 11.1+ udostępnia natywne galerie wariantów.
 */

add_filter( 'woocommerce_available_variation', function ( $data, $product, $variation ) {

    if ( ! $variation instanceof WC_Product_Variation ) {
        return $data;
    }

    // Pobieramy wyłącznie zdjęcia galerii przypisane do wariantu.
    $gallery_ids = $variation->get_gallery_image_ids();

    // Brak własnej galerii wariantu = przywrócenie galerii produktu.
    	$variation_image_id = absint(
			get_post_meta( $variation->get_id(), '_thumbnail_id', true )
		);

		// Wariant nie ma ani własnego zdjęcia głównego, ani galerii.
		if ( empty( $variation_image_id ) && empty( $gallery_ids ) ) {
			$data['custom_gallery'] = array();
			return $data;
		}

		// Wariant ma przynajmniej jedno własne zdjęcie.
		$image_ids = array_merge(
			$variation_image_id ? array( $variation_image_id ) : array(),
			$gallery_ids
		);

    // Własne zdjęcie główne wariantu (bez dziedziczenia zdjęcia produktu).
    $variation_image_id = absint(
        get_post_meta( $variation->get_id(), '_thumbnail_id', true )
    );

    $image_ids = array_merge(
        $variation_image_id ? array( $variation_image_id ) : array(),
        $gallery_ids
    );

    $image_ids = array_values(
        array_unique(
            array_filter( array_map( 'absint', $image_ids ) )
        )
    );

    $gallery = array();

    foreach ( $image_ids as $image_id ) {

        if ( ! wp_attachment_is_image( $image_id ) ) {
            continue;
        }

        $single = wp_get_attachment_image_src( $image_id, 'woocommerce_single' );
        $full   = wp_get_attachment_image_src( $image_id, 'full' );
        $thumb  = wp_get_attachment_image_src( $image_id, 'woocommerce_thumbnail' );

        if ( ! $single || ! $full ) {
            continue;
        }

        $gallery[] = array(
            'id'    => $image_id,
            'src'   => $single[0],
            'full'  => $full[0],
            'thumb' => $thumb ? $thumb[0] : $single[0],
            'alt'   => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
        );
    }

    $data['custom_gallery'] = $gallery;

    return $data;

}, 10, 3 );


// zmiana miejsca titla w product
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
add_action( 'woocommerce_before_single_product', 'woocommerce_template_single_title', 15 );



/**
 * Ładujemy potrzebne skrypty tylko na stronach produktu.
 */
add_action( 'wp_enqueue_scripts', function () {
	// wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css' );

	if ( ! is_product() ) {
		return;
	}

	/* Swiper (slider) */
	wp_enqueue_style(  'swiper',    'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', [], '10.3.0' );
	wp_enqueue_script( 'swiper',    'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',  [], '10.3.0', true );

	/* GLightbox (lightbox) */
	wp_enqueue_style(  'glightbox', 'https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css', [], '3.3.0' );
	wp_enqueue_script( 'glightbox', 'https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js',  [], '3.3.0', true );

	/* Drift (zoom) */
	wp_enqueue_script( 'drift',     'https://cdn.jsdelivr.net/npm/drift-zoom@1/dist/Drift.min.js', [], '1.4.0', true );

	/* Nasz inicjalizator */
	wp_enqueue_script(
		'my-product-gallery',
		get_stylesheet_directory_uri() . '/src/js/libs/product-gallery.js',
		[ 'swiper', 'glightbox', 'drift' ],
		'1.0.0',
		true
	);
} );



// zmiana miejsc tabsow
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
add_action( 'woocommerce_before_single_product_summary', 'przenies_woocommerce_tabsy', 90 );
add_action( 'woocommerce_single_product_summary', 'przenies_woocommerce_tabsy', 90 );

function przenies_woocommerce_tabsy() {
    woocommerce_output_product_data_tabs();
}
add_filter( 'woocommerce_product_tabs', 'usun_tytuly_zakladek_woocommerce', 98 );

function usun_tytuly_zakladek_woocommerce( $tabs ) {
    foreach ( $tabs as $key => $tab ) {
        if ( isset( $tabs[ $key ]['callback'] ) ) {
            $original_callback = $tabs[ $key ]['callback'];

            $tabs[ $key ]['callback'] = function() use ( $original_callback ) {
                // Przechwyć wynik oryginalnej funkcji
                ob_start();
                call_user_func( $original_callback );
                $content = ob_get_clean();

                // Usuń pierwszy <h2> lub <h1> (typowo tytuł)
                $content = preg_replace( '/<h[1-6][^>]*>.*?<\/h[1-6]>/', '', $content, 1 );

                echo $content;
            };
        }
    }

    return $tabs;
}



// dodanie producenta

add_action('woocommerce_single_product_summary', 'add_product_data', 1);

function add_product_data() {
    global $product;
	$prod_id = $product->ID;
	$prod_sku = $product->get_sku();
	$producent_name = $product->get_attribute( 'pa_producent' );

	$teltheme = get_field('theme', 'options');
	$tel = $teltheme['telefon'];
	// $text_nad_formularz_o_zapytaj_produkt = $teltheme['text_nad_formularz_o_zapytaj_produkt'];
	$text_nad_formularz_o_zapytaj_produkt = "Zapytaj o produkt";

	if($producent_name){
		$term_producent_obj = array_shift( wc_get_product_terms( $product->id, 'pa_producent', array() ) );
		$term_producent_id = $term_producent_obj -> term_id;
		$to_logo = "pa_producent_".$term_producent_obj -> term_id;
    }
	?>
	<div class="product__atributes--row">
	 	<div class="product__atributes--item greytextprod">
			SKU: <?php echo $prod_sku; ?>
		</div>

		
	</div>
	<div class="reviewprod">
			<div class="reviewprod__star">
				<?php echo do_shortcode('[cusrev_reviews_rating color_stars="#FFBC00" product=""]'); ?>
			</div>
			<div class="reviewprod__add"><div class="gotoreview greytextprod">Dodaj opinię</div></div>
	</div>
	<div class="cusprodinfo">
		<div class="cusprodinfo__bot">
			<div class="cusprodinfo__stock">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
				<path d="M7.49984 8.33335L10.0913 10.2769C10.5097 10.5908 11.0994 10.5291 11.4438 10.1354L16.6665 4.16669" stroke="#808080" stroke-linecap="round"/>
				<path d="M17.5 10C17.5 11.5671 17.0091 13.0948 16.0964 14.3686C15.1836 15.6424 13.8947 16.5983 12.4108 17.102C10.9269 17.6057 9.32246 17.632 7.82287 17.1771C6.32327 16.7222 5.00383 15.809 4.04985 14.5657C3.09587 13.3225 2.55529 11.8116 2.50402 10.2454C2.45274 8.67916 2.89336 7.1362 3.76398 5.83322C4.6346 4.53025 5.89149 3.53271 7.35812 2.98071C8.82476 2.4287 10.4275 2.34997 11.9411 2.75556" stroke="#808080" stroke-linecap="round"/>
				</svg>
				<div class="cusprodinfo__stock--info greytextprod">Dostępność:</div>
				<?php
					$stock_status = $product->is_in_stock();
					$stock_status2 = $product->get_stock_status();
					if ($stock_status2 === 'instock'){
						echo "<div class='cusprodinfo__stock--stock_prod in'>W magazynie</div>";
					} elseif ( $stock_status2 === 'onbackorder' ) {

						// Na zamówienie (backorder)
						echo "<div class='cusprodinfo__stock--stock_prod backorder'>Na zamówienie</div>";

					}else{
						echo "<div class='cusprodinfo__stock--stock_prod out'>Brak produktu</div>";
					}
				?>
			</div>
			<div class="cusprodinfo__ship">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 20 18" fill="none">
				<path d="M17.5836 3.60376L15.5819 1.19776C15.3452 0.917259 14.9719 0.749634 14.5836 0.749634H5.4169C5.02857 0.749634 4.65523 0.917259 4.4169 1.19963L2.41732 3.60338C2.1994 3.86513 2.08398 4.17638 2.08398 4.50338V13.8746C2.08398 14.4949 2.64482 14.9996 3.33398 14.9996H4.72982C4.95982 14.9996 5.14648 14.8316 5.14648 14.6246C5.14648 14.4176 4.95982 14.2496 4.72982 14.2496H3.33398C3.1044 14.2496 2.91732 14.0813 2.91732 13.8746V4.50376C2.91732 4.50376 2.91815 4.50151 2.91815 4.50001H8.33398V6.00001C8.33398 6.41251 8.70898 6.75001 9.16732 6.75001H10.834C11.2923 6.75001 11.6673 6.41251 11.6673 6.00001V4.50001H17.0832C17.0832 4.50001 17.084 4.50226 17.084 4.50376V13.875C17.084 14.0816 16.8969 14.25 16.6673 14.25H15.2715C15.0415 14.25 14.8548 14.418 14.8548 14.625C14.8548 14.832 15.0415 15 15.2715 15H16.6673C17.3565 15 17.9173 14.4953 17.9173 13.875V4.50376C17.9173 4.17676 17.8019 3.86551 17.584 3.60413L17.5836 3.60376ZM14.9169 1.64963L16.6644 3.75001H11.6173L11.3065 1.50001H14.584C14.7136 1.50001 14.8382 1.55663 14.9169 1.64963ZM10.4669 1.50001L10.7786 3.75001H9.2219L9.53357 1.50001H10.4669ZM5.0819 1.65188C5.1619 1.55701 5.28732 1.50001 5.4169 1.50001H8.69774L8.38357 3.75001H3.33607L5.0819 1.65188ZM10.8336 6.00001H9.1669V4.50001H10.8336V6.00001Z" fill="#808080"/>
				<path d="M10.0002 9.75C7.70266 9.75 5.8335 11.4323 5.8335 13.5C5.8335 15.5677 7.70266 17.25 10.0002 17.25C12.2977 17.25 14.1668 15.5677 14.1668 13.5C14.1668 11.4323 12.2977 9.75 10.0002 9.75ZM10.0002 16.5C8.16225 16.5 6.66683 15.1541 6.66683 13.5C6.66683 11.8459 8.16225 10.5 10.0002 10.5C11.8381 10.5 13.3335 11.8459 13.3335 13.5C13.3335 15.1541 11.8381 16.5 10.0002 16.5Z" fill="#808080"/>
				<path d="M10.4168 13.3447V11.625C10.4168 11.418 10.2302 11.25 10.0002 11.25C9.77016 11.25 9.5835 11.418 9.5835 11.625V13.5C9.5835 13.5994 9.62725 13.695 9.70558 13.7651L10.5389 14.5151C10.6202 14.5883 10.7268 14.625 10.8335 14.625C10.9402 14.625 11.0468 14.5883 11.1281 14.5151C11.291 14.3685 11.291 14.1315 11.1281 13.9849L10.4168 13.3447Z" fill="#808080"/>
				</svg>
				<?php
				$shipping_class_id = $product->get_shipping_class_id();

$text = '7–14 dni roboczych'; // domyślnie

if ( $shipping_class_id ) {

    $term = get_term( $shipping_class_id, 'product_shipping_class' );

    if ( $term ) {

        if ( $term->slug === 'klasa-2' ) {

            $text = 'Do ustalenia';

        } elseif ( $term->slug === 'klasa-1' ) {

            $text = '7–14 dni roboczych';

        } else {

            // każda inna klasa → opis klasy
            $text = $term->description ?: $term->name;
        }
    }
}
?>

<div class="cusprodinfo__ship--info greytextprod">Czas wysyłki:</div>
<div class="cusprodinfo__ship--time">
    <?php echo esc_html( $text ); ?>
</div>
			</div>
		</div>
	</div>
	
	<div class="btnsprod">
		<!-- <a href="tel:<?php /* echo $tel; */?>" class="btnsprod__tel">
			<svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
			<path d="M6.67962 4.11705L6.95956 3.83711C7.35008 3.44659 7.98325 3.44659 8.37377 3.83711L11.6262 7.08956C12.0168 7.48009 12.0168 8.11325 11.6262 8.50378L10.317 9.81297C10.1277 10.0023 10.0808 10.2915 10.2005 10.531C11.5849 13.2999 13.8301 15.5451 16.599 16.9295C16.8385 17.0492 17.1277 17.0023 17.317 16.813L18.6262 15.5038C19.0168 15.1133 19.6499 15.1133 20.0404 15.5038L23.2929 18.7562C23.6834 19.1468 23.6834 19.7799 23.2929 20.1704L23.013 20.4504C20.9016 22.5617 17.559 22.7993 15.1703 21.0077L12.6286 19.1014C10.885 17.7938 9.33622 16.245 8.02857 14.5014L6.12226 11.9597C4.33072 9.57097 4.56827 6.2284 6.67962 4.11705Z" stroke="#5AFC04" stroke-width="1.5"/>
			</svg>
			<?php /* echo $tel; */?>
		</a> -->
		<div class="undertitle_b undertitle_form"><?php echo $text_nad_formularz_o_zapytaj_produkt;?></div>
		<div class="out__form">
			<?php echo do_shortcode('[contact-form-7 id="2718a31" title="Zapytaj o produkt"]');?>
		</div>
	</div>
	<div class="leasing">
		<div class="leasing__box">
			<img src="<?php echo get_template_directory_uri(); ?>/assets/gfx/leasing.jpg" alt="leasing" title="leasing"/>
		</div>
		<div class="leasing__how">
			<a href="/leasing/" target="_blank" class="leasing__how--link" title="Kliknij, aby dowiedzieć się więcej o leasingu">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
				<path d="M9.1665 8.75004H9.49984C9.77598 8.75004 9.99984 8.9739 9.99984 9.25004V12.4167C9.99984 12.6929 10.2237 12.9167 10.4998 12.9167H10.8332M9.99985 7.08337H10.0082" stroke="#808080" stroke-linecap="round" stroke-linejoin="round"/>
				<path d="M11.1575 16.5654C12.0197 16.4134 12.8435 16.093 13.5818 15.6226C14.3202 15.1523 14.9587 14.541 15.4609 13.8239C15.963 13.1067 16.319 12.2977 16.5085 11.443C16.698 10.5882 16.7172 9.70456 16.5652 8.84239C16.4132 7.98021 16.0928 7.15641 15.6224 6.41804C15.1521 5.67967 14.5408 5.04118 13.8237 4.53903C13.1065 4.03687 12.2975 3.68089 11.4428 3.4914C10.588 3.30191 9.70436 3.28263 8.84218 3.43466C7.98 3.58668 7.15621 3.90704 6.41784 4.37743C5.67947 4.84783 5.04098 5.45905 4.53882 6.1762C4.03667 6.89335 3.68069 7.70238 3.4912 8.55711C3.30171 9.41184 3.28243 10.2955 3.43445 11.1577C3.58648 12.0199 3.90683 12.8437 4.37723 13.582C4.84762 14.3204 5.45885 14.9589 6.176 15.4611C6.89315 15.9632 7.70218 16.3192 8.55691 16.5087C9.41164 16.6982 10.2953 16.7174 11.1575 16.5654L11.1575 16.5654Z" stroke="#808080"/>
				</svg>
				Jak działa leasing?
			</a>
		</div>
	</div>
	<?php

}






add_action( 'woocommerce_after_add_to_cart_quantity', 'ts_quantity_plus_sign' );
function ts_quantity_plus_sign() {
    global $product;
    $stock = $product ->get_stock_quantity();

        echo '<button type="button" class="plus" >+</button>';
        echo "</div>";
        echo "</div>";

}

add_action( 'woocommerce_before_add_to_cart_quantity', 'ts_quantity_minus_sign' );
function ts_quantity_minus_sign() {
    global $product;
    $stock = $product ->get_stock_quantity();

    echo "<div class='quantity__wrapp'>";
    echo "<div class='start_quantity'>";
        echo '<button type="button" class="minus" >-</button>';

}


remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );



add_filter('woocommerce_product_tabs', function ($tabs) {
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['priority'] = 10;
    }
    if (isset($tabs['reviews'])) {
        $tabs['reviews']['priority'] = 90;
    }
    return $tabs;
}, 99);



add_filter('woocommerce_product_tabs', 'dodaj_zakladki_acf', 20);

function dodaj_zakladki_acf($tabs) {
    global $product;

    $product_id = $product->get_id();
    $video_link = get_field('video', $product_id);
    $tabs_1 = get_field('tabs_1', $product_id);
    $tabs_2 = get_field('tabs_2', $product_id);
    $tabs_3 = get_field('tabs_3', $product_id);
    $tabs_4 = get_field('tabs_4', $product_id);
	
	$files_download = get_field('files_download', $product_id);
    // Zakładka: Do pobrania
    $has_file = false;

	if (!empty($files_download)) {
		foreach ($files_download as $file) {
			if (!empty($file['plik'])) {
				$has_file = true;
				break; // wystarczy jeden
			}
		}
	}

	if ($has_file) {
		$tabs['opis_techniczny_tab'] = [
			'title'    => 'Do pobrania',
			'priority' => 50,
			'callback' => 'do_pobrania_tab_callback',
		];
	}

    // Zakładka: Wideo
    if (!empty($video_link)) {
        $tabs['video_tab'] = array(
            'title'    => 'Wideo',
            'priority' => 20,
            'callback' => 'video_tab_callback',
        );
    }
    if (!empty($tabs_1['opis'])) {
        $tabs['tabs_1'] = array(
            'title'    => $tabs_1['tytul'],
            'priority' => 10,
            'callback' => 'tabs_1_callback',
        );
    }
    if (!empty($tabs_2['opis'])) {
        $tabs['tabs_2'] = array(
            'title'    => $tabs_2['tytul'],
            'priority' => 10,
            'callback' => 'tabs_2_callback',
        );
    }
    if (!empty($tabs_3['opis'])) {
        $tabs['tabs_3'] = array(
            'title'    => $tabs_3['tytul'],
            'priority' => 10,
            'callback' => 'tabs_3_callback',
        );
    }
    if (!empty($tabs_4['opis'])) {
        $tabs['tabs_4'] = array(
            'title'    => $tabs_4['tytul'],
            'priority' => 10,
            'callback' => 'tabs_4_callback',
        );
    }

    return $tabs;
}
function do_pobrania_tab_callback($key = '', $tab = []) {
    global $product;
    $files = get_field('files_download', $product->get_id());
	// var_dump($files);
    if ($files) {
        foreach ($files as $file) {
            if (!empty($file['plik'])) {
				?>
					<div class="downloadfile">
						<a href="<?php echo esc_url($file['plik']['url']); ?>" target="_blank" rel="noopener noreferrer">
							<span class="downloadfile--box">
								<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/gfx/document-download.svg'); ?>" alt="Pobierz" class="download-icon" />
								POBIERZ
							</span>
							<span class="downloadfile__name"><?php echo esc_html($file['tytul']); ?></span>
						</a>
					</div>
				<?php
            }
        }
    } 
}
function video_tab_callback($key = '', $tab = []) {
    global $product;
    $video = trim(get_field('video', $product->get_id()));

    if ($video){?>
		<div class="pd__gal--vid">
			<iframe width="100%" height="auto" src="https://www.youtube.com/embed/<?php echo $video;?>.ytp-scroll-min.ytp-pause-overlay" srcdoc="<style>*{padding:0;margin:0;overflow:hidden}html,body{height:100%}img,span{position:absolute;width:100%;top:0;bottom:0;margin:auto}span{height:1.5em;text-align:center;font:48px/1.5 sans-serif;color:white;text-shadow:0 0 0.5em black}</style><a href=https://www.youtube.com/embed/<?php echo $video;?>?autoplay=1><img src=https://img.youtube.com/vi/<?php echo $video;?>/sddefault.jpg alt='Doltech'><span>▶</span></a>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen="" title="Atlas" loading="lazy"></iframe>
		</div>
	<?php } 
}

function tabs_1_callback($key = '', $tab = []) {
    global $product;
    $tabs_1 = get_field('tabs_1', $product->get_id());

    if ($tabs_1['opis']){?>
		<?php echo $tabs_1['opis'];?>
	<?php } 
}
function tabs_2_callback($key = '', $tab = []) {
    global $product;
    $tabs_2 = get_field('tabs_2', $product->get_id());

    if ($tabs_2['opis']){?>
		<?php echo $tabs_2['opis'];?>
	<?php } 
}
function tabs_3_callback($key = '', $tab = []) {
    global $product;
    $tabs_3 = get_field('tabs_3', $product->get_id());

    if ($tabs_3['opis']){?>
		<?php echo $tabs_3['opis'];?>
	<?php } 
}
function tabs_4_callback($key = '', $tab = []) {
    global $product;
    $tabs_4 = get_field('tabs_4', $product->get_id());

    if ($tabs_4['opis']){?>
		<?php echo $tabs_4['opis'];?>
	<?php } 
}

// add_filter( 'woocommerce_product_tabs', 'remove_description_tab', 98 );
function remove_description_tab( $tabs ) {
    if ( isset( $tabs['description'] ) ) {
        unset( $tabs['description'] );
    }
    return $tabs;
}










// Doltech: uporządkowana karta produktu (kolejność sekcji, jeden blok leasingu, warianty z jedną ceną)
add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$p = wc_get_product( get_queried_object_id() );
	if ( ! $p ) {
		return;
	}
	$s         = '.single-product .product .single-product-details .summary.entry-summary';
	$has_price = '' !== (string) $p->get_price();
	$line      = 'border-top:1px solid #D9D9D9;padding-top:20px';
	?>
<style>
/* ===== Wspólne ===== */
<?php echo $s; ?> .woocommerce-product-details__short-description{order:1;margin-bottom:15px}
<?php echo $s; ?> p.price:empty{display:none}
/* "Na stanie" / "Produkt dostępny na zamówienie" dublują "Dostępność:" */
<?php echo $s; ?> .summary__content > .stock{display:none}
/* Porównaj: lekki link obok opinii */
<?php echo $s; ?> .reviewprod{margin-right:20px}
<?php echo $s; ?> .br_compare_button{width:auto!important;height:auto!important;margin:0 0 10px!important;padding:0!important;background:none!important;border:0!important;box-shadow:none!important;font-weight:400!important;color:#808080!important;font-size:.9em;display:inline-flex;align-items:center;gap:6px}
<?php echo $s; ?> .br_compare_button:hover{color:#000!important;text-decoration:underline}
/* Leasing: jeden blok (przycisk z ratą + "Jak działa leasing?") */
<?php echo $s; ?> .leasing{display:flex;flex-wrap:wrap;align-items:center;gap:10px 20px}
<?php echo $s; ?> .leasing.has-pkol .leasing__box{display:none}
<?php if ( $has_price ) : ?>
/* przycisk PKO doładowuje się po chwili - miejsce zarezerwowane od razu, statyczny obrazek ukryty od początku */
<?php echo $s; ?> .leasing{min-height:68px}
<?php echo $s; ?> .leasing .leasing__box{display:none}
<?php endif; ?>
<?php echo $s; ?> .leasing .pkol_widget{width:auto!important;margin:0!important}
<?php echo $s; ?> .pkol_widget #lease_click{zoom:.72;display:block!important}
<?php echo $s; ?> form.cart > br,
<?php echo $s; ?> .woocommerce-variation-add-to-cart > br{display:none}
<?php if ( $has_price ) : ?>

/* ===== Produkt z ceną: opis > cena > dostępność > SKU/marka/opinie > koszyk > leasing > negocjacje ===== */
<?php echo $s; ?> .custom-price-wrapper,
<?php echo $s; ?> p.price,
<?php echo $s; ?> .iworks-omnibus{order:2}
<?php echo $s; ?> .custom-price-wrapper{<?php echo $line; ?>;margin-top:5px}
<?php echo $s; ?> .cusprodinfo{order:3}
<?php echo $s; ?> .product__atributes--row{order:4}
<?php echo $s; ?> .reviewprod,
<?php echo $s; ?> .br_compare_button{order:5}
<?php echo $s; ?> form.cart{order:6;margin-top:10px;<?php echo $line; ?>}
<?php echo $s; ?> .leasing{order:7;margin:20px 0;padding-bottom:20px;border-bottom:1px solid #D9D9D9}
<?php echo $s; ?> .info_notscare{order:8;margin-top:10px}
<?php echo $s; ?> .btnsprod{order:9}
<?php else : ?>

/* ===== Produkt bez ceny: opis > dostępność > negocjacje i wycena (lead) > SKU/marka/opinie > leasing ===== */
<?php echo $s; ?> .cusprodinfo{order:2}
<?php echo $s; ?> .info_notscare{order:3}
<?php echo $s; ?> .btnsprod{order:4;padding-bottom:20px;margin-bottom:20px;border-bottom:1px solid #D9D9D9}
<?php echo $s; ?> .product__atributes--row{order:5}
<?php echo $s; ?> .reviewprod,
<?php echo $s; ?> .br_compare_button{order:6}
<?php echo $s; ?> .leasing{order:7;margin-top:10px;<?php echo $line; ?>}
<?php endif; ?>
<?php if ( $p->is_type( 'variable' ) ) : ?>

/* ===== Warianty ===== */
/* kontener wariantu zawsze na pełną szerokość (bez wybranego wariantu kurczył się do szerokości przycisku) */
<?php echo $s; ?> form.cart.variations_form .single_variation_wrap{width:100%;flex:1 1 100%}
/* ilość + przycisk: siatka 2 kolumny (stały układ niezależnie od stanu przycisku), na telefonie 1 kolumna */
<?php echo $s; ?> form.cart.variations_form .single_variation_wrap .woocommerce-variation-add-to-cart{display:grid!important;grid-template-columns:auto minmax(0,1fr);gap:10px;align-items:center;width:100%}
<?php echo $s; ?> form.cart.variations_form .woocommerce-variation-add-to-cart .quantity__wrapp{margin:0!important;width:auto!important;max-width:none!important}
<?php echo $s; ?> form.cart.variations_form .woocommerce-variation-add-to-cart .single_add_to_cart_button,
<?php echo $s; ?> form.cart.variations_form .woocommerce-variation-add-to-cart .single_add_to_cart_button.disabled{display:block!important;width:100%!important;min-width:100%!important;max-width:none!important;justify-self:stretch!important;margin:0!important;float:none!important;white-space:nowrap}
@media screen and (max-width:600px){
<?php echo $s; ?> form.cart.variations_form .single_variation_wrap .woocommerce-variation-add-to-cart{grid-template-columns:minmax(0,1fr)}
<?php echo $s; ?> form.cart.variations_form .woocommerce-variation-add-to-cart .quantity__wrapp{justify-self:start}
}
<?php echo $s; ?> .single_variation_wrap .woocommerce-variation-price{display:none!important}
<?php echo $s; ?> .single_variation_wrap .woocommerce-variation-availability:has(.in-stock){display:none}
<?php echo $s; ?> .single_variation_wrap .woocommerce-variation-description p{margin:0 0 15px}
<?php endif; ?>
</style>
	<?php
}, 99 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$p = wc_get_product( get_queried_object_id() );
	if ( ! $p ) {
		return;
	}
	$s         = '.single-product .product .single-product-details .summary.entry-summary';
	$has_price = '' !== (string) $p->get_price();
	$line      = 'border-top:1px solid #D9D9D9;padding-top:20px';
	?>
<script>
jQuery(function ($) {
	
<?php if ( $p->is_type( 'variable' ) ) : ?>
	// Warianty: cena na górze zmienia się po wyborze wariantu, "Wyczyść" przywraca cenę bez wariantu
	var $form = $('form.variations_form');
	var $top = $('.summary .custom-price-wrapper').filter(function () {
		return !$(this).closest('.single_variation_wrap').length;
	}).first();
	if ($form.length && $top.length) {
		var original = $top.html();
		$form.on('found_variation', function (e, v) {
			if (!v || !v.price_html) { return; }
			var $n = $('<div>').html(v.price_html).find('.custom-price-wrapper');
			$top.html($n.length ? $n.html() : v.price_html);
		});
		$form.on('reset_data', function () { $top.html(original); });
	}
<?php endif; ?>
});
</script>
	<?php
}, 99 );
