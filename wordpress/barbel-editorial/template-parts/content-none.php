<?php
/**
 * "Nothing found" block.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results card card--plain">
	<h2 class="t-h-md">
		<?php echo is_search() ? esc_html__( 'Nothing matched your search', 'barbel' ) : esc_html__( 'Nothing published yet', 'barbel' ); ?>
	</h2>
	<?php if ( is_search() ) : ?>
		<p class="t-body-md"><?php esc_html_e( 'Try a different keyword, or browse the categories above.', 'barbel' ); ?></p>
		<?php get_search_form(); ?>
	<?php elseif ( current_user_can( 'publish_posts' ) ) : ?>
		<p class="t-body-md">
			<?php
			printf(
				wp_kses(
					/* translators: %s: link to the new-post screen */
					__( 'Ready to publish your first dispatch? <a href="%s">Get started here</a>.', 'barbel' ),
					array( 'a' => array( 'href' => array() ) )
				),
				esc_url( admin_url( 'post-new.php' ) )
			);
			?>
		</p>
	<?php else : ?>
		<p class="t-body-md"><?php esc_html_e( 'Check back soon for new dispatches.', 'barbel' ); ?></p>
	<?php endif; ?>
</section>
