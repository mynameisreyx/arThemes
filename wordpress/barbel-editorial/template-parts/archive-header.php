<?php
/**
 * Masthead for blog index, archives and search results.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

if ( is_search() ) {
	/* translators: %s: search query */
	$title = sprintf( __( 'Results for “%s”', 'barbel' ), get_search_query() );
	/* translators: %s: number of results */
	$desc = sprintf( _n( '%s result found', '%s results found', (int) $wp_query->found_posts, 'barbel' ), number_format_i18n( (int) $wp_query->found_posts ) );
	$desc = '<p>' . esc_html( $desc ) . '</p>';
} elseif ( is_home() && ! is_front_page() ) {
	$title = single_post_title( '', false );
	$desc  = '';
} else {
	$title = get_the_archive_title();
	$desc  = get_the_archive_description();
}
?>
<section class="masthead masthead--archive">
	<div class="container">
		<div class="masthead__row">
			<div class="masthead__text">
				<div class="eyebrow t-caps">
					<span><?php echo esc_html( barbel_archive_eyebrow() ); ?></span>
					<span class="eyebrow__rule" aria-hidden="true"></span>
				</div>
				<h1 class="t-display masthead__title"><?php echo wp_kses_post( $title ); ?></h1>
				<?php if ( $desc ) : ?>
					<div class="masthead__intro t-body-lg"><?php echo wp_kses_post( $desc ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<?php get_template_part( 'template-parts/category-rail' ); ?>
	</div>
</section>
