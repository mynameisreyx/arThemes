<?php
/**
 * Barbel Editorial — theme setup, assets, widget areas.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BARBEL_VERSION', '1.0.0' );

require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';

/**
 * Theme supports, menus, image sizes.
 */
function barbel_setup() {
	load_theme_textdomain( 'barbel', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 256,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_editor_style( array( 'assets/css/editor.css', barbel_fonts_url() ) );

	// Lead story, stream cards, single-post hero.
	add_image_size( 'barbel-feature', 1400, 1050, true );
	add_image_size( 'barbel-card', 720, 540, true );
	add_image_size( 'barbel-wide', 1280, 720, true );

	register_nav_menus(
		array(
			'primary'  => esc_html__( 'Primary (header)', 'barbel' ),
			'footer-1' => esc_html__( 'Footer column 1', 'barbel' ),
			'footer-2' => esc_html__( 'Footer column 2', 'barbel' ),
			'social'   => esc_html__( 'Footer social links ("Network")', 'barbel' ),
			'legal'    => esc_html__( 'Footer legal links', 'barbel' ),
		)
	);
}
add_action( 'after_setup_theme', 'barbel_setup' );

/**
 * Content width for embeds.
 */
function barbel_content_width() {
	$GLOBALS['content_width'] = 736;
}
add_action( 'after_setup_theme', 'barbel_content_width', 0 );

/**
 * Google Fonts URL (Newsreader / Plus Jakarta Sans / Space Grotesk).
 *
 * @return string
 */
function barbel_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap';
}

/**
 * Front-end assets.
 */
function barbel_scripts() {
	wp_enqueue_style( 'barbel-fonts', barbel_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'barbel-main', get_template_directory_uri() . '/assets/css/main.css', array( 'barbel-fonts' ), BARBEL_VERSION );

	wp_enqueue_script(
		'barbel-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		BARBEL_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'barbel-main',
		'barbelI18n',
		array(
			'copied' => esc_html__( 'Link copied', 'barbel' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'barbel_scripts' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function barbel_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'barbel_resource_hints', 10, 2 );

/**
 * Widget area for the editorial rail.
 */
function barbel_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Editorial rail', 'barbel' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Appears at the bottom of the right-hand rail on the front page, blog and archives.', 'barbel' ),
			'before_widget' => '<section id="%1$s" class="rail-card widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="rail-card__title t-label widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'barbel_widgets_init' );

/**
 * Excerpts.
 */
add_filter(
	'excerpt_length',
	function () {
		return 32;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '&hellip;';
	}
);

/**
 * Archive titles: drop the "Category:" style prefix (we show it as an eyebrow instead).
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Social menu: swap link text for an icon (keeping the text for screen readers).
 *
 * @param string   $title Menu item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Menu args.
 * @return string
 */
function barbel_social_menu_title( $title, $item, $args ) {
	if ( isset( $args->theme_location ) && 'social' === $args->theme_location ) {
		return barbel_social_icon( $item->url ) . '<span class="screen-reader-text">' . $title . '</span>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'barbel_social_menu_title', 10, 3 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function barbel_body_classes( $classes ) {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-rail-widgets';
	}
	return $classes;
}
add_filter( 'body_class', 'barbel_body_classes' );
