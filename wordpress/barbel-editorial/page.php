<?php
/**
 * Static pages.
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
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<header class="entry__header container container--read">
				<h1 class="entry__title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry__figure container container--wide">
					<?php the_post_thumbnail( 'barbel-wide', array( 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="entry__content entry-content container container--read">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="page-links t-label" aria-label="' . esc_attr__( 'Page', 'barbel' ) . '"><span>' . esc_html__( 'Pages:', 'barbel' ) . '</span>',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	}
	?>
</main>

<?php
get_footer();
