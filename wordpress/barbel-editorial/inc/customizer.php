<?php
/**
 * Customizer: every brand-specific string from the design is editable here.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for all theme mods.
 *
 * @return array
 */
function barbel_defaults() {
	return array(
		// Header.
		'show_title_with_logo' => true,

		// Context strip.
		'show_strip'           => true,
		'strip_label'          => 'Volume XIV — Issue 09',
		'strip_subtitle'       => 'Curated Web Architectures & Front-End Paradigms',
		'clock_1_label'        => 'Zurich',
		'clock_1_tz'           => 'Europe/Zurich',
		'clock_2_label'        => 'Tokyo',
		'clock_2_tz'           => 'Asia/Tokyo',
		'strip_note'           => 'Dispatch Frequency: Daily',

		// Masthead.
		'eyebrow_1'            => 'Editorial Journal',
		'eyebrow_2'            => 'Issue Review',
		'headline'             => 'Be Inspired.',
		'intro'                => 'This is your daily dose of Design Inspiration on your next web project. Curating high-precision layouts, foundational framework shifts, and timeless digital craftsmanship.',
		'show_metric'          => true,
		'show_stats'           => true,

		// Showcase strip.
		'showcase_category'    => 0,
		'showcase_eyebrow'     => 'Deep Dives',
		'showcase_title'       => 'Curated Studio Portfolios',
		'showcase_intro'       => 'Explore complete production breakdowns of real-world enterprise design transformations and interactive applications.',

		// Rail.
		'picks_category'       => 0,
		'newsletter_eyebrow'   => 'Studio Dispatch',
		'newsletter_title'     => 'Get the Friday Editorial directly in your inbox.',
		'newsletter_text'      => 'Curated frameworks, typography reviews, and zero-fluff code architecture once every week. No sponsors, pure design.',
		'newsletter_shortcode' => '',
		'quote_text'           => 'Good architecture is not about using every modern feature, but choosing what remains readable a decade later.',
		'quote_credit'         => '',
		'quote_note'           => '',

		// Footer.
		'footer_blurb'         => '',
		'footer_network'       => 'Published out of Zurich & Tokyo for an international audience of designers, architects, and technologists.',
		'footer_copyright'     => '',
	);
}

/**
 * Get a theme mod with the design default as fallback.
 *
 * @param string $key Key.
 * @return mixed
 */
function barbel_mod( $key ) {
	$defaults = barbel_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Sanitizers.
 *
 * @param mixed $value Value.
 * @return bool
 */
function barbel_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Validate a PHP timezone identifier.
 *
 * @param string $value   Value.
 * @param object $setting Setting.
 * @return string
 */
function barbel_sanitize_timezone( $value, $setting ) {
	$value = sanitize_text_field( $value );
	if ( in_array( $value, timezone_identifiers_list(), true ) ) {
		return $value;
	}
	return $setting->default;
}

/**
 * Sanitize a category ID (0 = none).
 *
 * @param mixed $value Value.
 * @return int
 */
function barbel_sanitize_category( $value ) {
	$value = absint( $value );
	return ( $value && term_exists( $value, 'category' ) ) ? $value : 0;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function barbel_customize_register( $wp_customize ) {
	$defaults = barbel_defaults();

	$wp_customize->add_panel(
		'barbel_panel',
		array(
			'title'    => esc_html__( 'Barbel Editorial', 'barbel' ),
			'priority' => 30,
		)
	);

	// Category choices.
	$cats    = get_categories( array( 'hide_empty' => false ) );
	$choices = array( 0 => esc_html__( '— None —', 'barbel' ) );
	foreach ( $cats as $cat ) {
		$choices[ $cat->term_id ] = $cat->name;
	}

	/**
	 * Helper to add a setting + control.
	 */
	$add = function ( $section, $id, $label, $type = 'text', $extra = array(), $sanitize = null, $description = '' ) use ( $wp_customize, $defaults ) {
		if ( null === $sanitize ) {
			if ( 'checkbox' === $type ) {
				$sanitize = 'barbel_sanitize_checkbox';
			} elseif ( 'textarea' === $type ) {
				$sanitize = 'sanitize_textarea_field';
			} else {
				$sanitize = 'sanitize_text_field';
			}
		}
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$id,
			array_merge(
				array(
					'section'     => $section,
					'label'       => $label,
					'type'        => $type,
					'description' => $description,
				),
				$extra
			)
		);
	};

	// Header.
	$wp_customize->add_section(
		'barbel_header',
		array(
			'title' => esc_html__( 'Header', 'barbel' ),
			'panel' => 'barbel_panel',
		)
	);
	$add( 'barbel_header', 'show_title_with_logo', esc_html__( 'Show the site title next to the logo', 'barbel' ), 'checkbox' );

	// Context strip.
	$wp_customize->add_section(
		'barbel_strip',
		array(
			'title'       => esc_html__( 'Front page: context strip', 'barbel' ),
			'description' => esc_html__( 'The thin band above the masthead with the issue label and world clocks.', 'barbel' ),
			'panel'       => 'barbel_panel',
		)
	);
	$add( 'barbel_strip', 'show_strip', esc_html__( 'Show the context strip', 'barbel' ), 'checkbox' );
	$add( 'barbel_strip', 'strip_label', esc_html__( 'Issue label', 'barbel' ) );
	$add( 'barbel_strip', 'strip_subtitle', esc_html__( 'Subtitle', 'barbel' ) );
	$add( 'barbel_strip', 'clock_1_label', esc_html__( 'Clock 1 — city label', 'barbel' ) );
	$add( 'barbel_strip', 'clock_1_tz', esc_html__( 'Clock 1 — timezone', 'barbel' ), 'text', array(), 'barbel_sanitize_timezone', esc_html__( 'A PHP timezone identifier such as Europe/Zurich or America/New_York. Leave the city label empty to hide the clock.', 'barbel' ) );
	$add( 'barbel_strip', 'clock_2_label', esc_html__( 'Clock 2 — city label', 'barbel' ) );
	$add( 'barbel_strip', 'clock_2_tz', esc_html__( 'Clock 2 — timezone', 'barbel' ), 'text', array(), 'barbel_sanitize_timezone' );
	$add( 'barbel_strip', 'strip_note', esc_html__( 'Highlighted note (right side)', 'barbel' ) );

	// Masthead.
	$wp_customize->add_section(
		'barbel_masthead',
		array(
			'title' => esc_html__( 'Front page: masthead', 'barbel' ),
			'panel' => 'barbel_panel',
		)
	);
	$add( 'barbel_masthead', 'eyebrow_1', esc_html__( 'Eyebrow — first part', 'barbel' ) );
	$add( 'barbel_masthead', 'eyebrow_2', esc_html__( 'Eyebrow — second part', 'barbel' ) );
	$add( 'barbel_masthead', 'headline', esc_html__( 'Headline', 'barbel' ) );
	$add( 'barbel_masthead', 'intro', esc_html__( 'Intro paragraph', 'barbel' ), 'textarea' );
	$add( 'barbel_masthead', 'show_metric', esc_html__( 'Show the article/topic count pill', 'barbel' ), 'checkbox', array(), null, esc_html__( 'Counts are calculated from your real posts, categories and authors.', 'barbel' ) );
	$add( 'barbel_masthead', 'show_stats', esc_html__( 'Show the statistics ribbon under the stream', 'barbel' ), 'checkbox' );

	// Showcase.
	$wp_customize->add_section(
		'barbel_showcase',
		array(
			'title'       => esc_html__( 'Front page: showcase strip', 'barbel' ),
			'description' => esc_html__( 'The full-width three-up strip near the bottom of the front page. It shows the latest three posts from the category you choose, and stays hidden until a category is set.', 'barbel' ),
			'panel'       => 'barbel_panel',
		)
	);
	$add( 'barbel_showcase', 'showcase_category', esc_html__( 'Category to showcase', 'barbel' ), 'select', array( 'choices' => $choices ), 'barbel_sanitize_category' );
	$add( 'barbel_showcase', 'showcase_eyebrow', esc_html__( 'Eyebrow', 'barbel' ) );
	$add( 'barbel_showcase', 'showcase_title', esc_html__( 'Title', 'barbel' ) );
	$add( 'barbel_showcase', 'showcase_intro', esc_html__( 'Intro', 'barbel' ), 'textarea' );

	// Rail.
	$wp_customize->add_section(
		'barbel_rail',
		array(
			'title'       => esc_html__( 'Editorial rail (sidebar)', 'barbel' ),
			'description' => esc_html__( 'Right-hand column on the front page, blog and archives.', 'barbel' ),
			'panel'       => 'barbel_panel',
		)
	);
	$add( 'barbel_rail', 'picks_category', esc_html__( "Editor's Picks category", 'barbel' ), 'select', array( 'choices' => $choices ), 'barbel_sanitize_category', esc_html__( 'Leave as None to rank by number of comments, then newest.', 'barbel' ) );
	$add( 'barbel_rail', 'newsletter_eyebrow', esc_html__( 'Newsletter card — eyebrow', 'barbel' ) );
	$add( 'barbel_rail', 'newsletter_title', esc_html__( 'Newsletter card — heading', 'barbel' ) );
	$add( 'barbel_rail', 'newsletter_text', esc_html__( 'Newsletter card — text', 'barbel' ), 'textarea' );
	$add( 'barbel_rail', 'newsletter_shortcode', esc_html__( 'Newsletter form shortcode', 'barbel' ), 'text', array(), null, esc_html__( 'WordPress has no built-in mailing list. Paste the shortcode from your email plugin, e.g. [mc4wp_form id="123"]. The card stays hidden while this is empty.', 'barbel' ) );
	$add( 'barbel_rail', 'quote_text', esc_html__( 'Colophon quote', 'barbel' ), 'textarea', array(), null, esc_html__( 'Leave empty to hide the quote card.', 'barbel' ) );
	$add( 'barbel_rail', 'quote_credit', esc_html__( 'Quote credit (left)', 'barbel' ), 'text', array(), null, esc_html__( 'Defaults to "Your site name Colophon".', 'barbel' ) );
	$add( 'barbel_rail', 'quote_note', esc_html__( 'Quote note (right)', 'barbel' ), 'text', array(), null, esc_html__( 'Defaults to "Ed." plus the current year.', 'barbel' ) );

	// Footer.
	$wp_customize->add_section(
		'barbel_footer',
		array(
			'title' => esc_html__( 'Footer', 'barbel' ),
			'panel' => 'barbel_panel',
		)
	);
	$add( 'barbel_footer', 'footer_blurb', esc_html__( 'Blurb under the site name', 'barbel' ), 'textarea', array(), null, esc_html__( 'Defaults to your site tagline.', 'barbel' ) );
	$add( 'barbel_footer', 'footer_network', esc_html__( '"Network" column text', 'barbel' ), 'textarea' );
	$add( 'barbel_footer', 'footer_copyright', esc_html__( 'Copyright line', 'barbel' ), 'text', array(), null, esc_html__( 'Defaults to "© year Site name. All rights reserved."', 'barbel' ) );
}
add_action( 'customize_register', 'barbel_customize_register' );
