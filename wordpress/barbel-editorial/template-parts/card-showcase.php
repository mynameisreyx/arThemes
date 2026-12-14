<?php
/**
 * Showcase card for the three-up strip.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$index = isset( $args['index'] ) ? (int) $args['index'] : 1;
$cat   = barbel_primary_category( get_the_ID() );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'showcase-card' ); ?>>
	<div class="showcase-card__media">
		<a class="showcase-card__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php barbel_thumbnail( 'barbel-card', 'showcase-card__img' ); ?>
		</a>
		<?php if ( $cat ) : ?>
			<span class="label-chip label-chip--bottom t-caps"><?php echo esc_html( $cat->name ); ?></span>
		<?php endif; ?>
	</div>
	<div class="stack-xs">
		<span class="t-label-sm showcase-card__meta"><?php echo esc_html( sprintf( '%02d', $index ) ); ?> • <?php echo esc_html( get_the_date() ); ?></span>
		<h4 class="showcase-card__title t-h-sm"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
		<p class="showcase-card__excerpt t-body-sm"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
