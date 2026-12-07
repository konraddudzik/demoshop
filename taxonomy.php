<?php

$context = Timber::context();
$term = Timber::get_term();
$context['term'] = $term;
$context['posts'] = Timber::get_posts();

// Pobieramy CPT powiązane z taksonomią
$post_types = $term->get_post_types();

// Upewniamy się, że $post_types jest tablicą
if ( ! is_array( $post_types ) ) {
    $post_types = [];
}



// Jeśli taksonomia dotyczy CPT "realizacje" → ładujemy dedykowane Twig-i
$templates = [
    'taxonomy-' . $term->taxonomy . '.twig', // np. taxonomy-branza.twig
    'taxonomy.twig',                         // ogólny fallback
];

Timber::render($templates, $context);
