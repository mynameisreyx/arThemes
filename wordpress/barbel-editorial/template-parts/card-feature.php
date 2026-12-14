<?php
/**
 * Lead story card. Expects the global $post to be set up.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cat  = barbel_primary_category( get_the_ID() );
$tags = get_the_tags();
$tag  = ( $tags && ! is_wp_error( $tags ) ) ? reset( $tags ) : null;
$role = wp_trim_words( get_the_author_meta( 'description' ), 8, '…' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'feature' ); ?>>
	<div class="feature__grid">
		<div class="feature__media">
			<a class="feature__media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php barbel_thumbnail( 'barbel-feature', 'feature__img', true ); ?>
			</a>
			<div class="feature__shade" aria-hidden="true"></div>

			<?php if ( $tag ) : ?>
				<span class="feature__badge">
					<span class="dot" aria-hidden="true"></span>
					<span class="t-caps"><?php echo esc_html( $tag->name ); ?></span>
				</span>
			<?php endif; ?>

			<span class="feature__ref t-label-sm" aria-hidden="true">
				<?php /* translators: %s: reference code */ printf( esc_html__( 'Ref #%s', 'barbel' ), esc_html( get_the_date( 'Y' ) . '-' . get_the_ID() ) ); ?>
			</span>
		</div>

		<div class="feature__body">
			<div class="stack-md">
				<div class="feature__top">
					<?php if ( $cat ) : ?>
						<a class="pill pill--solid t-caps" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
					<?php endif; ?>
					<?php barbel_meta_line(); ?>
				</div>

				<div class="byline">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'byline__avatar' ) ); ?>
					<div class="byline__text">
						<p class="byline__name t-label"><?php the_author(); ?></p>
						<?php if ( $role ) : ?>
							<p class="byline__role t-label-sm"><?php echo esc_html( $role ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<h2 class="feature__title t-h-lg"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p class="feature__excerpt t-body-md"><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>

			<div class="feature__actions">
				<a class="button" href="<?php the_permalink(); ?>">
					<span><?php esc_html_e( 'Read Full Article', 'barbel' ); ?></span>
					<?php echo barbel_icon( 'arrow-right', 18, 'button__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<button type="button" class="icon-button" data-share data-url="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" aria-label="<?php esc_attr_e( 'Share this story', 'barbel' ); ?>">
					<?php echo barbel_icon( 'share', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
	</div>
</article>
