<?php
/**
 * The Template for displaying all single posts
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since    Timber 0.1
 */

$context         = Timber::context();
$timber_post     = Timber::get_post();
$author_id = $post->post_author;

// Pobierz dane autora
$author = Timber::get_user($author_id); // ✅ poprawnie

$context['author'] = $author;
// Pobierz ID kategorii (lub tagów) aktualnego posta
$terms = wp_get_post_terms($context['post']->ID, 'category'); // lub np. 'post_tag'
if (!empty($terms)) {
    $related_args['tax_query'][] = [
        'taxonomy' => 'category',
        'field'    => 'term_id',
        'terms'    => wp_list_pluck($terms, 'term_id'),
    ];
}

// Pobierz posty
$context['related_posts'] = Timber::get_posts($related_args);

$context['otherpost'] = Timber::get_posts(array('post_type' => 'post', 'posts_per_page' => '3', 'orderby' => 'rand'));
$context['post'] = $timber_post;

if ( post_password_required( $timber_post->ID ) ) {
	Timber::render( 'single-password.twig', $context );
} else {
	Timber::render( array( 'single-' . $timber_post->ID . '.twig', 'single-' . $timber_post->post_type . '.twig', 'single-' . $timber_post->slug . '.twig', 'single.twig' ), $context );
}
