<?php
add_action( 'add_attachment', 'my_set_image_meta_upon_image_upload' );
function my_set_image_meta_upon_image_upload( $post_ID ) {
    if ( wp_attachment_is_image( $post_ID ) ) {
        $my_image_title = get_post( $post_ID )->post_title;
        $my_image_title = preg_replace( '%\s*[-_\s]+\s*%', ' ',
        $my_image_title );
        $my_image_title = ucwords( strtolower( $my_image_title ) );
        $my_image_meta = array(
            'ID' => $post_ID,
            'post_title' => $my_image_title,
            'post_content' => $my_image_title,
        );
        update_post_meta( $post_ID, '_wp_attachment_image_alt', $my_image_title );
        wp_update_post( $my_image_meta );
    }
}

 function post_cat_top( ) { 

    ob_start();
    get_template_part( 'src/libs/libss/post_cat_top' );
    return ob_get_clean();
}

function real_cat_top( ) { 

    ob_start();
    get_template_part( 'src/libs/libss/real_cat_top' );
    return ob_get_clean();
}
add_shortcode( 'real_cat_top', 'real_cat_top' ); 


function searchpost( ) { 

    ob_start();
    get_template_part( 'src/libs/libss/searchform' );
    return ob_get_clean();
}
add_shortcode( 'searchpost', 'searchpost' ); 
function defer_parsing_of_js( $url ) {
    if ( is_user_logged_in() ) return $url; //don't break WP Admin
    if ( FALSE === strpos( $url, '.js' ) ) return $url;
    if ( strpos( $url, 'jquery.js' ) ) return $url;
    if ( strpos( $url, 'jquery.min.js' ) ) return $url;
    return str_replace( ' src', ' defer src', $url );
}
add_filter( 'script_loader_tag', 'defer_parsing_of_js', 10 );


function post_cat( ) { 

    ob_start();
    get_template_part( 'src/libs/libss/post_cat' );
    return ob_get_clean();
}
add_shortcode( 'post_cat', 'post_cat' ); 

function socialshare( ) { 

    ob_start();
    get_template_part( 'src/libs/libss/socialshare' );
    return ob_get_clean();
}
add_shortcode( 'socialshare', 'socialshare' ); 

add_filter( 'wpseo_breadcrumb_links', 'wpseo_breadcrumb_remove_limited' );

function wpseo_breadcrumb_remove_limited( $breadcrumbs ) {
    if ( is_single ( 123456 ) ) {
		return array(
			'url' => '',
			'text' => ''
		);
    }
	else {
		return $breadcrumbs;
	}
}

add_filter('wpseo_breadcrumb_links', function($links) {
    if (is_page()) {
        $ancestors = get_post_ancestors(get_the_ID());
        $ancestors = array_reverse($ancestors); // od najwyższego do najbliższego rodzica

        $new_links = [];
        foreach ($links as $link) {
            // wstawiamy rodziców przed bieżącą stroną
            if ($link['text'] === get_the_title()) {
                foreach ($ancestors as $ancestor_id) {
                    $new_links[] = [
                        'url' => get_permalink($ancestor_id),
                        'text' => get_the_title($ancestor_id)
                    ];
                }
            }
            $new_links[] = $link;
        }

        return $new_links;
    }

    if (is_single()) {
        $categories = get_the_category();
        if ($categories) {
            $category = $categories[0]; // bierzemy pierwszą kategorię
            $new_links = [];
            foreach ($links as $link) {
                // wstawiamy kategorię przed tytułem posta
                if ($link['text'] === get_the_title()) {
                    $new_links[] = [
                        'url' => get_category_link($category->term_id),
                        'text' => $category->name
                    ];
                }
                $new_links[] = $link;
            }
            return $new_links;
        }
    }

    return $links;
});


add_action('template_redirect', function () {
    if (is_search() && get_query_var('post_type') === 'product') {
        // Wymuszamy użycie szablonu search.php
        add_filter('template_include', function ($template) {
            return locate_template('search.php'); // Timber sam załaduje search.twig
        });
    }
});
add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        if (isset($_GET['post_type']) && $_GET['post_type'] === 'product') {
            $query->set('post_type', 'product');

            // Jeśli product_cat istnieje i NIE jest pusty, ustaw filtr
            if (!empty($_GET['product_cat'])) {
                $query->set('tax_query', [
                    [
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field($_GET['product_cat']),
                    ],
                ]);
            }
        }
    }
});
