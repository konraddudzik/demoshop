<?php
if( function_exists('acf_add_options_page')){
	acf_add_options_page([
        'page_title' => __('Szablon', 'demoshop'),
        'page_slug' => 'szablon',
        'icon_url' => 'dashicons-admin-customizer',
        'position' => 3.1337,
    ]);

    // acf_add_options_page([
    //     'page_title' => __('Archiva', 'paralimpic'),
    //     'page_slug' => 'archiva_global',
    //     'icon_url' => 'dashicons-admin-customizer',
    //     'position' => 3.1338,
    // ]);

    // acf_add_options_page([
    //     'page_title' => __('opinie', 'paralimpic'),
    //     'page_slug' => 'opinie_global',
    //     'icon_url' => 'dashicons-admin-customizer',
    //     'position' => 3.1338,
    // ]);

    // acf_add_options_page([
    //     'page_title' => __('logotypy', 'paralimpic'),
    //     'page_slug' => 'loga_global',
    //     'icon_url' => 'dashicons-admin-customizer',
    //     'position' => 3.1338,
    // ]);
}