<?php
/**
 * Stream card: thumbnail left, meta + title + excerpt right.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cat   = barbel_primary_category( get_the_ID() );
$chips = get_the_tags();
$chips = ( $chips && ! is_wp_error( $chips ) ) ? array_slice( $chips, 0, 2 ) : array();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card stream-card' ); ?>>
	<div class="stream-card__grid">
		<div class="stream-card__media">
			<a class="stream-card__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php barbel_thumbnail( 'barbel-card', 'stream-card__img' ); ?>
			</a>
			<?php if ( $cat ) : ?>
				<span class="label-chip t-caps"><?php echo esc_html( $cat->name ); ?></span>
			<?php endif; ?>
		</div>

		<div class="stream-card__body">
			<div class="stack-xs">
				<div class="t-label-sm"><?php barbel_meta_line( true ); ?></div>
				<h3 class="stream-card__title t-h-md"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<p class="stream-card__excerpt t-body-sm"><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>

			<div class="stream-card__foot">
				<div class="tag-chips">
					<?php foreach ( $chips as $chip ) : ?>
						<a class="tag-chip t-caps" href="<?php echo esc_url( get_tag_link( $chip ) ); ?>"><?php echo esc_html( $chip->name ); ?></a>
					<?php endforeach; ?>
				</div>
				<a class="link-read t-label" href="<?php the_permalink(); ?>">
					<?php esc_html_e( 'Read', 'barbel' ); ?>
					<?php echo barbel_icon( 'north-east', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php echo esc_html( get_the_title() ); ?></span>
				</a>
			</div>
		</div>
	</div>
</article>
