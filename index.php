<?php
$context = Timber::context();

// ------ 1. Odczyt i walidacja parametru ?sort= ------
$allowed_sorts = [
	'date_desc'  => [ 'orderby' => 'date',          'order' => 'DESC',  'label' => 'Najnowsze' ],
	'date_asc'   => [ 'orderby' => 'date',          'order' => 'ASC',   'label' => 'Najstarsze' ],
	'title_asc'  => [ 'orderby' => 'title',         'order' => 'ASC',   'label' => 'Tytuł A‑Z' ],
	'title_desc' => [ 'orderby' => 'title',         'order' => 'DESC',  'label' => 'Tytuł Z‑A' ],
	'popular'    => [ 'orderby' => 'comment_count', 'order' => 'DESC',  'label' => 'Najpopularniejsze' ],
];

$sort_key = isset( $_GET['sort'] ) && array_key_exists( $_GET['sort'], $allowed_sorts )
	? $_GET['sort']
	: 'date_desc'; // domyślnie
$context['is_paged'] = is_paged();
$sort_args   = $allowed_sorts[ $sort_key ];
$context['sort_key']   = $sort_key;        // do zaznaczenia <option selected>
$context['sort_label'] = $sort_args['label'];
$context['allowed_sorts'] = $allowed_sorts; // przyda się w Twig
$context['elko'] = 'dpa'; // przyda się w Twig

// ------ 2. Budujemy zapytanie --------
$paged = max( 1, (int) get_query_var( 'paged' ) ?: (int) get_query_var( 'page' ) );

$query_args = array_merge(
	$wp_query->query,            // zachowujemy wszystkie dotychczasowe parametry (kategoria, wyszukiwarka itd.)
	[
		'orderby' => $sort_args['orderby'],
		'order'   => $sort_args['order'],
		'paged'   => $paged,
	]
);

$wyrpost1 = get_field('theme', 'options');
$wyrpost_ids = $wyrpost1['wyroznione_wpisy'] ?? [];

$posts_wyr = [];

// Ładujemy pełne posty za pomocą Timber
if (!empty($wyrpost_ids)) {
    $posts_wyr = Timber::get_posts([
        'post_type' => 'any',
        'post__in' => $wyrpost_ids,
        'orderby' => 'post__in',
    ]);
}

// Przekazanie do contextu
$context['posts_wyr'] = $posts_wyr;

$posts_query      = new WP_Query( $query_args );
$context['posts'] = Timber::get_posts( $posts_query );

// ------ 3. Dane do paginacji (jak poprzednio) ------
$total     = (int) $posts_query->found_posts;
$per_page  = (int) $posts_query->query_vars['posts_per_page'];

if ( $total > 0 && $per_page > 0 ) {
	$start = ( $paged - 1 ) * $per_page + 1;
	$end   = min( $total, $paged * $per_page );
	$context['pagination_info'] = "Wyświetlanie {$start}–{$end} z {$total} wyników";
} else {
	$context['pagination_info'] = 'Brak wyników';
}

$templates = [ 'index.twig' ];
if ( is_home() ) {
	array_unshift( $templates, 'front-page.twig', 'home.twig' );
}

Timber::render( $templates, $context );
