<?php

use Timber\Site;
use Timber\Timber;

/**
 * Class StarterSite
 */
class StarterSite extends Site {
	public function __construct() {
		$this->require_libs();
		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );

		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		add_filter( 'timber/twig', array( $this, 'add_to_twig' ) );
		add_filter( 'timber/twig/environment/options', [ $this, 'update_twig_environment_options' ] );
		add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

		parent::__construct();
	}


	/**
	 * This is where you add some context
	 *
	 * @param string $context context['this'] Being the Twig's {{ this }}.
	 */
	public function add_to_context( $context ) {
		$options = function_exists('get_fields') ? get_fields('options') : [];

		$context['options'] = $options ?: [];
		$context['szablon'] = $context['options']['theme'] ?? [];
		$context['menus'] = [
            'menu_header' => Timber::get_menu('menu_header'),
        ];
		$context['menu_fo1'] = [
            'menu_f1' => Timber::get_menu('menu_f1'),
        ];
		$context['menu_fo2'] = [
            'menu_f2' => Timber::get_menu('menu_f2'),
        ];
		global $paged;
		if (!isset($paged) || !$paged) {
			$paged = 1;
		}
		$context['posts'] = Timber::get_posts(array('post_type' => 'post', 'posts_per_page' => '6', 'paged' => $paged ));
		$context['notes'] = 'These values are available everytime you call Timber::context();';
		$context['menu']  = Timber::get_menu();
		$context['site']  = $this;

		/* ---------- Koszyk WooCommerce ---------- */
		// URL koszyka można podać zawsze – nie wymaga sesji.
		$context['cart_url'] = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';
		// Panel admina (np. edytor bloków): zwracamy puste wartości.
		if ( is_admin() && ! wp_doing_ajax() ) {
			$context['cart_count'] = 0;
			$context['cart_total'] = wc_price( 0 );
		}
		// Front‑end lub AJAX – sprawdzamy, czy koszyk jest zainicjalizowany.
		elseif ( function_exists( 'WC' ) && WC()->cart ) {
			$context['cart_count'] = WC()->cart->get_cart_contents_count();
			$context['cart_total'] = WC()->cart->get_cart_total(); // zwraca już sformatowaną cenę
		}
		// Fallback na wszelki wypadek (np. wczesny hook).
		else {
			$context['cart_count'] = 0;
			$context['cart_total'] = wc_price( 0 );
		}


		$context['cart_display_mode'] = get_option(
			'demoshop_cart_display_mode',
			'popup'
		);
		$context['checkout_url'] = function_exists('wc_get_checkout_url')
			? wc_get_checkout_url()
			: '#';
				return $context;
		}

	public function theme_supports() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );
		
		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		/*
		 * Enable support for Post Formats.
		 *
		 * See: https://codex.wordpress.org/Post_Formats
		 */
		add_theme_support(
			'post-formats',
			array(
				'aside',
				'image',
				'video',
				'quote',
				'link',
				'gallery',
				'audio',
			)
		);

		add_theme_support( 'menus' );
		//Woocommerce
		add_theme_support('woocommerce');
	}

	/**
	 * his would return 'foo bar!'.
	 *
	 * @param string $text being 'foo', then returned 'foo bar!'.
	 */
	public function myfoo( $text ) {
		$text .= ' bar!';
		return $text;
	}

	/**
	 * This is where you can add your own functions to twig.
	 *
	 * @param Twig\Environment $twig get extension.
	 */
	public function add_to_twig( $twig ) {
		/**
		 * Required when you want to use Twig’s template_from_string.
		 * @link https://twig.symfony.com/doc/3.x/functions/template_from_string.html
		 */
		// $twig->addExtension( new Twig\Extension\StringLoaderExtension() );

		$twig->addFilter( new Twig\TwigFilter( 'myfoo', [ $this, 'myfoo' ] ) );

		return $twig;
	}
	private function require_libs(){
        require_once 'libs/options.php';
        require_once 'libs/menus.php';
        require_once 'libs/extends.php';
        require_once 'libs/cpt.php';
        require_once 'libs/gutenberg.php';
        require_once 'libs/render_blocks_acf.php';
        require_once 'libs/woocommerce.php';
		require_once 'libs/woocommerce/acf-products-slider.php';
		require_once 'libs/woocommerce/cart.php';
		require_once 'libs/woocommerce/account.php';
		require_once 'libs/woocommerce/products-slider-shortcode.php';
		require_once 'libs/woocommerce/product.php';
		require_once 'libs/woocommerce/hax.php';
    }

	public function enqueue_scripts() {
        wp_enqueue_style('style', get_template_directory_uri() . '/dist/style.css', [], $this->get_file_hash('/dist/style.css'));
        wp_enqueue_script('scripts', get_template_directory_uri() . '/dist/script.js', [], $this->get_file_hash('/dist/script.js'),true);
		  wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css',
        array(),
        '6.6.0'
    );
    }
	/**
	 * Updates Twig environment options.
	 *
	 * @link https://twig.symfony.com/doc/2.x/api.html#environment-options
	 *
	 * \@param array $options An array of environment options.
	 *
	 * @return array
	 */
	function update_twig_environment_options( $options ) {
	    // $options['autoescape'] = true;

	    return $options;
	}
}
