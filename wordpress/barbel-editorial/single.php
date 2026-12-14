<?php
/**
 * Single post.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-main--single">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content', 'single' );

		the_post_navigation(
			array(
				'prev_text'          => '<span class="post-nav__label t-caps">' . esc_html__( 'Previous', 'barbel' ) . '</span><span class="post-nav__title t-h-sm">%title</span>',
				'next_text'          => '<span class="post-nav__label t-caps">' . esc_html__( 'Next', 'barbel' ) . '</span><span class="post-nav__title t-h-sm">%title</span>',
				'screen_reader_text' => esc_html__( 'Continue reading', 'barbel' ),
			)
		);

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	}
	?>
</main>

<?php
get_footer();
