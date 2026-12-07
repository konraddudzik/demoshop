<?php


function gb_gutenberg_admin_styles() {
    echo ' 
        <style>
        .interface-interface-skeleton__sidebar .interface-complementary-area{width:100%;}
        .is-sidebar-opened .interface-interface-skeleton__sidebar{width:500px;}
        .wp-block-acf-line{height:20px; background:#DABFB6;}
        .interface-interface-skeleton__sidebar .interface-complementary-area{width:100%;}
        .is-sidebar-opened .interface-interface-skeleton__sidebar{width:600px;}
        .is-sidebar-opened .edit-post-sidebar{width:600px !important;}
        </style>
    ';
}
add_action('admin_head', 'gb_gutenberg_admin_styles');

add_action('enqueue_block_editor_assets', 'gutenberg_improvements');

function gutenberg_improvements() {
    wp_add_inline_style('wp-edit-blocks', '
        .wp-block {
            max-width: 100%;
        }

        .block-editor-block-list__block.wp-block-column {
			border: 1px solid red !important;
		}
        .wp-block-spacer {
			border: 1px solid red !important;
			background-color:#ffe7e7 !important;
		}

		.block-editor-block-list__block.wp-block-column .block-editor-block-list__block.wp-block-column {
			border: 1px solid blue !important;
		}
		.block-editor-block-list__block.wp-block-group {
			background-color:  #a2e09d !important;
		}

        .block-editor-block-list__block.wp-block-column:hover {
            border: 1px solid aqua !important;
        }

        .wp-block-group {
            border: 1px solid rgb(12, 172, 12);
        }
		.acf-block-preview.wp-block-acf-spistrescistart{
		border:1px solid #000 !important;
		}
        .wp-block-columns {
            padding: 10px !important;
        }

        .wp-block-columns {
            border: 1px solid #000 !important;
        }

        .wp-block-group:hover {
            border: 1px solid #00ff00 !important;
        }

        .block-editor-block-list__layout .wp-block {
            margin: 0;
        }

        :where(.editor-styles-wrapper) [data-aos^="fade"],
        :where(.editor-styles-wrapper) [data-aos^="zoom"] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    ');
}
add_action( 'after_setup_theme', 'lex_gutenberg_css' );

function lex_gutenberg_css(){
    add_theme_support('align-wide');
    add_theme_support( 'editor-styles' ); // if you don't add this line, your stylesheet won't be added
    add_editor_style( 'dist/style.css' ); // tries to include style-editor.css directly from your theme folder

}

add_action( 'after_setup_theme', 'lex_register_colors' );

function lex_register_colors() {
    
    add_theme_support(
        'editor-color-palette', array(
            array(
                'name'  => esc_html__( 'orange', 'lex' ),
                'slug' => 'orange',
                'color' => '#FE9843',
            ),
            array(
                'name'  => esc_html__( 'Teal', 'lex' ),
                'slug' => 'teal',
                'color' => '#40A0B2',
            ),
            array(
                'name'  => esc_html__( 'Blue', 'tk' ),
                'slug' => 'blue',
                'color' => '#224382',
            ),
            array(
                'name'  => esc_html__( 'Gray', 'tk' ),
                'slug' => 'gray',
                'color' => '#f7f7f7',
            ),
            array(
                'name'  => esc_html__( 'Gray-2', 'tk' ),
                'slug' => 'gray-2',
                'color' => '#f4f4f4',
            ),
            array(
                'name'  => esc_html__( 'Gray-3', 'tk' ),
                'slug' => 'gray-3',
                'color' => '#EFEFEF',
            ),
            array(
                'name'  => esc_html__( 'Black', 'tk' ),
                'slug' => 'black',
                'color' => '#000',
            ),
            array(
                'name'  => esc_html__( 'white', 'tk' ),
                'slug' => 'white',
                'color' => '#fff',
            ),
        )
    );
}



function toast_enqueue_jquery_ui(){
	wp_enqueue_script( 'jquery-ui-resizable');
}
add_action('admin_enqueue_scripts', 'toast_enqueue_jquery_ui');

function toast_resizable_sidebar(){ ?>
	<style>
		.interface-interface-skeleton__sidebar .interface-complementary-area{width:100%;}
		/* .edit-post-layout:not(.is-sidebar-opened) .interface-interface-skeleton__sidebar{display:none;} */
		.is-sidebar-opened .interface-interface-skeleton__sidebar{width:350px;}

		/*UI Styles*/
		.ui-dialog .ui-resizable-n {
			height: 2px;
			top: 0;
		}
		.ui-dialog .ui-resizable-e {
			width: 2px;
			right: 0;
		}
		.ui-dialog .ui-resizable-s {
			height: 2px;
			bottom: 0;
		}
		.ui-dialog .ui-resizable-w {
			width: 2px;
			left: 0;
		}
		.ui-dialog .ui-resizable-se,
		.ui-dialog .ui-resizable-sw,
		.ui-dialog .ui-resizable-ne,
		.ui-dialog .ui-resizable-nw {
			width: 7px;
			height: 7px;
		}
		.ui-dialog .ui-resizable-se {
			right: 0;
			bottom: 0;
		}
		.ui-dialog .ui-resizable-sw {
			left: 0;
			bottom: 0;
		}
		.ui-dialog .ui-resizable-ne {
			right: 0;
			top: 0;
		}
		.ui-dialog .ui-resizable-nw {
			left: 0;
			top: 0;
		}
		.ui-draggable .ui-dialog-titlebar {
			cursor: move;
		}
		.ui-draggable-handle {
			-ms-touch-action: none;
			touch-action: none;
		}
		.ui-resizable {
			position: relative;
		}
		.ui-resizable-handle {
			position: absolute;
			font-size: 0.1px;
			display: block;
			-ms-touch-action: none;
			touch-action: none;
		}
		.ui-resizable-disabled .ui-resizable-handle,
		.ui-resizable-autohide .ui-resizable-handle {
			display: none;
		}
		.ui-resizable-n {
			cursor: n-resize;
			height: 7px;
			width: 100%;
			top: -5px;
			left: 0;
		}
		.ui-resizable-s {
			cursor: s-resize;
			height: 7px;
			width: 100%;
			bottom: -5px;
			left: 0;
		}
		.ui-resizable-e {
			cursor: e-resize;
			width: 7px;
			right: -5px;
			top: 0;
			height: 100%;
		}
		.ui-resizable-w {
			cursor: w-resize;
			width: 7px;
			left: -5px;
			top: 0;
			height: 100%;
		}
		.ui-resizable-se {
			cursor: se-resize;
			width: 12px;
			height: 12px;
			right: 1px;
			bottom: 1px;
		}
		.ui-resizable-sw {
			cursor: sw-resize;
			width: 9px;
			height: 9px;
			left: -5px;
			bottom: -5px;
		}
		.ui-resizable-nw {
			cursor: nw-resize;
			width: 9px;
			height: 9px;
			left: -5px;
			top: -5px;
		}
		.ui-resizable-ne {
			cursor: ne-resize;
			width: 9px;
			height: 9px;
			right: -5px;
			top: -5px;
		}
        .interface-complementary-area.editor-sidebar,
        .interface-complementary-area__fill{
            width: 100% !important;
        }
	</style>

	<script>
		jQuery(window).ready(function(){
    		setTimeout(function(){
        		jQuery('.interface-interface-skeleton__sidebar').width(localStorage.getItem('toast_sidebar_width'))
        		jQuery('.interface-interface-skeleton__sidebar').resizable({
            		handles: 'w',
            		resize: function(event, ui) {
                		jQuery(this).css({'left': 0});
                		localStorage.setItem('toast_sidebar_width', jQuery(this).width());
           				}
        		});
    		}, 500)
		});
	</script>
<?php }
add_action('admin_head', 'toast_resizable_sidebar');




add_action( 'init', function () {
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__desc',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style opisu', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__descbigletter',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style opisu - duża pierwsza litera', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__descbold',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style opisu bold blue', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__desctitle',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style opisu jak title', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__desclow',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style maly pomarancz', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__desclowblue',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style maly niebieski', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
    register_block_style(
        'core/paragraph',                         // blok, który rozszerzamy
        [
            'name'         => 'section__verylow',       // sufiks klas: is-style-section__desc
            'label'        => __( 'style maly szary', 'tw' ),
            // ↓ możesz od razu wstrzyknąć CSS (lub dodać w stylach motywu)
            'inline_style' => '.wp-block-paragraph.section__desc{}',
        ]
    );
} );

add_action( 'init', function () {

    register_block_style(
        'core/column',
        [
            'name'         => 'border-gr',
            'label'        => __( 'Border szary', 'tw' ),
            'inline_style' => '
                .wp-block-column.is-style-border-orange {
                    border: 1px solid #D1D2D4;
                    border-radius:10px;
                    padding:30px 15px;
                }
            ',
        ]
    );

    register_block_style(
        'core/column',
        [
            'name'         => 'border-blue',
            'label'        => __( 'Border niebieski', 'tw' ),
            'inline_style' => '
                .wp-block-column.is-style-border-blue {
                    border-left: 8px solid #40A0B2;
                    padding-left:20px;
                }
            ',
        ]
    );
    register_block_style(
        'core/column',
        [
            'name'         => 'radiuscol',
            'label'        => __( 'zaaokraglenie', 'tw' ),
            'inline_style' => '
                .wp-block-column.is-style-radiuscol {
                    border-radius: 10px;
                }
            ',
        ]
    );
    register_block_style(
        'core/image',
        [
            'name'         => 'radius-imagetop',
            'label'        => __( 'Zaokrąglenie top', 'tw' ),
            'inline_style' => '
                .wp-block-image.is-style-radius-imagetop img {
                    border-radius: 20px 20px 0 0;
                }
            ',
        ]
    );

} );

add_action( 'init', function () {

    register_block_style(
        'core/group',
        [
            'name'         => 'border-gr',
            'label'        => __( 'Border szary', 'tw' ),
            'inline_style' => '
                .wp-block-group.is-style-border-orange {
                    border: 1px solid #D1D2D4;
                    border-radius:10px;
                }
            ',
        ]
    );

    register_block_style(
        'core/group',
        [
            'name'         => 'border-blue',
            'label'        => __( 'Border niebieski', 'tw' ),
            'inline_style' => '
                .wp-block-group.is-style-border-blue {
                    border-left: 8px solid #40A0B2;
                    padding-left: 20px;
                }
            ',
        ]
    );
    register_block_style(
        'core/group',
        [
            'name'         => 'border-topblue',
            'label'        => __( 'Border top niebieski', 'tw' ),
            'inline_style' => '
                .wp-block-group.is-style-border-topblue {
                    border-top: 8px solid #40A0B2;
                    min-height:220px;
                    padding: 20px;
                    border-radius: 0 0 20px 20px;
                }
            ',
        ]
    );
    register_block_style(
        'core/group',
        [
            'name'         => 'border-toporange',
            'label'        => __( 'Border top pomarańczowy', 'tw' ),
            'inline_style' => '
                .wp-block-group.is-style-border-toporange {
                    border-top: 8px solid #FE9843;
                    padding: 20px;
                    border-radius: 0 0 20px 20px;
                    min-height:220px;
                }
            ',
        ]
    );
} );

add_action( 'init', function () {

    // Styl 1 – większy nagłówek sekcyjny
    register_block_style(
        'core/heading',
        [
            'name'         => 'section__title',
            'label'        => __( 'Styl sekcyjnego tytułu', 'tw' ),
            'inline_style' => '',   // lub wywal całe pole, jeśli w CSS
        ]
    );

    // Styl 2 – mniejszy nagłówek sekcyjny
    register_block_style(
        'core/heading',
        [
            'name'         => 'section__title--low', // nazwa musi być unikalna
            'label'        => __( 'Styl mniejszego tytułu', 'tw' ),
            'inline_style' => '',
        ]
    );
    // Styl 2 – mniejszy nagłówek sekcyjny
    register_block_style(
        'core/heading',
        [
            'name'         => 'section__title--varylow', // nazwa musi być unikalna
            'label'        => __( 'Styl małego tytułu', 'tw' ),
            'inline_style' => '',
        ]
    );
    // Styl 3 – mniejszy nagłówek sekcyjny
    register_block_style(
        'core/heading',
        [
            'name'         => 'section__title--real', // nazwa musi być unikalna
            'label'        => __( 'tytuł z podkreśleniem', 'tw' ),
            'inline_style' => '',
        ]
    );
    register_block_style(
        'core/heading',
        [
            'name'         => 'section__title--realcenter', // nazwa musi być unikalna
            'label'        => __( 'tytuł z podkreśleniem center', 'tw' ),
            'inline_style' => '',
        ]
    );

} );