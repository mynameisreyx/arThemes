<?php
/**
 * 404 page.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-main--single">
	<section class="not-found container container--read">
		<p class="not-found__code" aria-hidden="true">404</p>
		<h1 class="t-h-lg"><?php esc_html_e( 'This page has gone off the record.', 'barbel' ); ?></h1>
		<p class="t-body-lg"><?php esc_html_e( 'The link may be broken or the dispatch may have been moved. Try a search, or head back to the front page.', 'barbel' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Back to the front page', 'barbel' ); ?></span><?php echo barbel_icon( 'arrow-right', 18, 'button__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
	</section>
</main>

<?php
get_footer();
