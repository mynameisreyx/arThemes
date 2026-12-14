<?php
/**
 * Fallback template: blog index (posts page), archives and search results.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<?php get_template_part( 'template-parts/archive-header' ); ?>

	<section class="section">
		<div class="container split">
			<div class="split__main stack-xl">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/card', 'stream' );
					}
					barbel_pagination();
					?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			</div>

			<aside class="split__rail stack-xl" aria-label="<?php esc_attr_e( 'Editorial rail', 'barbel' ); ?>">
				<?php get_template_part( 'template-parts/rail' ); ?>
			</aside>
		</div>
	</section>
</main>

<?php
get_footer();
