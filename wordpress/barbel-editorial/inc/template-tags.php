<?php
/**
 * Template helpers.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estimated reading time in minutes.
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function barbel_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * "5 min read" string.
 *
 * @param int|WP_Post|null $post Post.
 * @return string
 */
function barbel_reading_time_text( $post = null ) {
	/* translators: %d: minutes */
	return sprintf( esc_html__( '%d min read', 'barbel' ), barbel_reading_time( $post ) );
}

/**
 * First category of a post.
 *
 * @param int|WP_Post|null $post Post.
 * @return WP_Term|null
 */
function barbel_primary_category( $post = null ) {
	$post = get_post( $post );
	$cats = $post ? get_the_category( $post->ID ) : array();
	if ( empty( $cats ) ) {
		return null;
	}
	$hidden = barbel_hidden_category_ids();
	foreach ( $cats as $cat ) {
		if ( ! in_array( (int) $cat->term_id, $hidden, true ) ) {
			return $cat;
		}
	}
	return null; // Only "Uncategorized": don't show a meaningless label.
}

/**
 * IDs of categories that shouldn't be advertised (the stock "Uncategorized").
 *
 * @return int[]
 */
function barbel_hidden_category_ids() {
	$term = get_term_by( 'slug', 'uncategorized', 'category' );
	return $term ? array( (int) $term->term_id ) : array();
}

/**
 * Initials for the placeholder / avatars.
 *
 * @param string $text Text.
 * @param int    $max  Max letters.
 * @return string
 */
function barbel_initials( $text, $max = 2 ) {
	$words = preg_split( '/\s+/', trim( wp_strip_all_tags( $text ) ), -1, PREG_SPLIT_NO_EMPTY );
	$out   = '';
	foreach ( (array) $words as $word ) {
		$out .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $word, 0, 1 ) ) : strtoupper( substr( $word, 0, 1 ) );
		if ( strlen( $out ) >= $max ) {
			break;
		}
	}
	return $out;
}

/**
 * Output the post thumbnail, or a branded placeholder when there is none.
 *
 * @param string $size  Image size.
 * @param string $class Class for the <img>.
 * @param bool   $eager Load eagerly (above-the-fold images).
 */
function barbel_thumbnail( $size = 'barbel-card', $class = '', $eager = false ) {
	if ( has_post_thumbnail() ) {
		$attr = array( 'class' => $class );
		if ( $eager ) {
			$attr['loading']       = 'eager';
			$attr['fetchpriority'] = 'high';
		}
		the_post_thumbnail( $size, $attr );
		return;
	}
	echo '<span class="media-placeholder" aria-hidden="true"><span class="media-placeholder__mark">' . esc_html( barbel_initials( get_bloginfo( 'name' ) ) ) . '</span></span>';
}

/**
 * Meta items joined by bullets (date, read time, optional author).
 *
 * @param bool $with_author Include the author.
 */
function barbel_meta_line( $with_author = false ) {
	echo '<span class="meta">';
	echo '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
	echo '<span>' . esc_html( barbel_reading_time_text() ) . '</span>';
	if ( $with_author ) {
		echo '<span class="meta__author">' . esc_html( get_the_author() ) . '</span>';
	}
	echo '</span>';
}

/**
 * Styled pagination.
 *
 * @param WP_Query|null $query Query (defaults to main query).
 * @param int           $current Current page override.
 */
function barbel_pagination( $query = null, $current = 0 ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return;
	}
	$current = $current ? $current : max( 1, (int) get_query_var( 'paged' ) );

	$links = paginate_links(
		array(
			'total'     => $total,
			'current'   => $current,
			'type'      => 'list',
			'mid_size'  => 1,
			'prev_text' => barbel_icon( 'arrow-left', 16 ) . '<span class="screen-reader-text">' . esc_html__( 'Newer posts', 'barbel' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Older posts', 'barbel' ) . '</span>' . barbel_icon( 'arrow-right', 16 ),
		)
	);
	if ( $links ) {
		echo '<nav class="pagination" aria-label="' . esc_attr__( 'Posts pagination', 'barbel' ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}

/**
 * Editor's Picks query.
 *
 * @param int   $limit   Number of posts.
 * @param array $exclude Post IDs to skip.
 * @return WP_Query
 */
function barbel_get_picks( $limit = 3, $exclude = array() ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post__not_in'        => array_map( 'absint', (array) $exclude ),
	);
	$cat  = absint( barbel_mod( 'picks_category' ) );
	if ( $cat ) {
		$args['cat'] = $cat;
	} else {
		$args['orderby'] = array(
			'comment_count' => 'DESC',
			'date'          => 'DESC',
		);
	}
	return new WP_Query( $args );
}

/**
 * Site-wide counts used by the metric pill and stats ribbon (cached for an hour).
 *
 * @return array
 */
function barbel_get_stats() {
	$cached = get_transient( 'barbel_stats' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$counts = wp_count_posts( 'post' );
	$topics = wp_count_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'exclude'    => barbel_hidden_category_ids(),
		)
	);
	$authors = get_users(
		array(
			'has_published_posts' => array( 'post' ),
			'orderby'             => 'post_count',
			'order'               => 'DESC',
			'fields'              => array( 'ID', 'display_name' ),
		)
	);

	$stats = array(
		'posts'    => isset( $counts->publish ) ? (int) $counts->publish : 0,
		'topics'   => is_wp_error( $topics ) ? 0 : (int) $topics,
		'authors'  => count( $authors ),
		'initials' => array(),
	);
	foreach ( array_slice( $authors, 0, 2 ) as $author ) {
		$stats['initials'][] = barbel_initials( $author->display_name );
	}

	set_transient( 'barbel_stats', $stats, HOUR_IN_SECONDS );
	return $stats;
}

/**
 * Clear cached stats when content changes.
 */
function barbel_flush_stats() {
	delete_transient( 'barbel_stats' );
}
add_action( 'save_post', 'barbel_flush_stats' );
add_action( 'deleted_post', 'barbel_flush_stats' );
add_action( 'created_category', 'barbel_flush_stats' );
add_action( 'delete_category', 'barbel_flush_stats' );
add_action( 'profile_update', 'barbel_flush_stats' );

/**
 * Render a world-clock item for the context strip.
 *
 * @param string $label City label.
 * @param string $tz    Timezone identifier.
 * @return string
 */
function barbel_clock( $label, $tz ) {
	if ( '' === trim( (string) $label ) ) {
		return '';
	}
	try {
		$zone = new DateTimeZone( $tz );
		$now  = new DateTime( 'now', $zone );
	} catch ( Exception $e ) {
		return '';
	}

	return sprintf(
		'<span class="strip__clock" data-tz="%1$s">%2$s <time class="js-clock">%3$s</time> %4$s</span>',
		esc_attr( $tz ),
		esc_html( $label ),
		esc_html( $now->format( 'H:i' ) ),
		esc_html( $now->format( 'T' ) )
	);
}

/**
 * URL of the "all posts" page.
 *
 * @return string
 */
function barbel_posts_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/**
 * Eyebrow label for archive headers.
 *
 * @return string
 */
function barbel_archive_eyebrow() {
	if ( is_search() ) {
		return esc_html__( 'Search', 'barbel' );
	}
	if ( is_category() ) {
		return esc_html__( 'Category', 'barbel' );
	}
	if ( is_tag() ) {
		return esc_html__( 'Topic', 'barbel' );
	}
	if ( is_author() ) {
		return esc_html__( 'Author', 'barbel' );
	}
	if ( is_home() ) {
		return esc_html__( 'Journal', 'barbel' );
	}
	return esc_html__( 'Archive', 'barbel' );
}

/**
 * Fallback primary menu: Home + top categories.
 */
function barbel_fallback_menu() {
	$items   = array();
	$current = is_front_page() || is_home();
	$items[] = '<li class="menu-item' . ( $current ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Home', 'barbel' ) . '</a></li>';

	$cats = get_categories(
		array(
			'number'     => 3,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'exclude'    => barbel_hidden_category_ids(),
		)
	);
	foreach ( $cats as $cat ) {
		$active  = is_category( $cat->term_id );
		$items[] = '<li class="menu-item' . ( $active ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( get_category_link( $cat ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $cat->name ) . '</a></li>';
	}

	echo '<ul class="menu">' . implode( '', $items ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each item escaped above.
}

/**
 * Render a footer menu column titled with the menu's own name.
 *
 * @param string $location Menu location.
 */
function barbel_footer_menu( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	$locations = get_nav_menu_locations();
	$menu      = isset( $locations[ $location ] ) ? wp_get_nav_menu_object( $locations[ $location ] ) : null;

	echo '<div class="footer-col">';
	if ( $menu ) {
		echo '<h3 class="footer-col__title t-caps">' . esc_html( $menu->name ) . '</h3>';
	}
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => 'footer-links',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
	echo '</div>';
}
