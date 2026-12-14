<?php
/**
 * Single post content.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cats   = array_filter(
	(array) get_the_category(),
	function ( $c ) {
		return ! in_array( (int) $c->term_id, barbel_hidden_category_ids(), true );
	}
);
$bio    = get_the_author_meta( 'description' );
$thumb_caption = has_post_thumbnail() ? get_the_post_thumbnail_caption() : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry__header container container--read">
		<?php if ( $cats ) : ?>
			<div class="entry__cats">
				<?php foreach ( $cats as $c ) : ?>
					<a class="pill pill--solid t-caps" href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h1 class="entry__title"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<p class="entry__deck t-body-lg"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<div class="entry__meta">
			<?php echo get_avatar( get_the_author_meta( 'ID' ), 40, '', '', array( 'class' => 'byline__avatar' ) ); ?>
			<div class="byline__text">
				<p class="byline__name t-label"><?php the_author_posts_link(); ?></p>
				<p class="t-label-sm"><?php barbel_meta_line(); ?></p>
			</div>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__figure container container--wide">
			<?php the_post_thumbnail( 'barbel-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php if ( $thumb_caption ) : ?>
				<figcaption class="t-label-sm"><?php echo esc_html( $thumb_caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<div class="entry__content entry-content container container--read">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links t-label" aria-label="' . esc_attr__( 'Post pages', 'barbel' ) . '"><span>' . esc_html__( 'Pages:', 'barbel' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<footer class="entry__footer container container--read">
		<div class="entry__footer-row">
			<?php
			$tags = get_the_tags();
			if ( $tags && ! is_wp_error( $tags ) ) :
				?>
				<div class="tag-chips">
					<?php foreach ( $tags as $t ) : ?>
						<a class="tag-chip t-caps" href="<?php echo esc_url( get_tag_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<button type="button" class="button button--ghost" data-share data-url="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>">
				<?php echo barbel_icon( 'share', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span data-share-label><?php esc_html_e( 'Share', 'barbel' ); ?></span>
			</button>
		</div>

		<?php if ( $bio ) : ?>
			<aside class="author-box">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', array( 'class' => 'byline__avatar' ) ); ?>
				<div>
					<p class="t-caps author-box__eyebrow"><?php esc_html_e( 'Written by', 'barbel' ); ?></p>
					<p class="t-h-sm author-box__name"><?php the_author_posts_link(); ?></p>
					<p class="t-body-sm author-box__bio"><?php echo esc_html( $bio ); ?></p>
				</div>
			</aside>
		<?php endif; ?>
	</footer>
</article>
