<?php
/**
 * Editorial rail: Editor's Picks, newsletter, topics, colophon quote, widgets.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$exclude = isset( $args['exclude'] ) ? (array) $args['exclude'] : array();
$picks   = barbel_get_picks( 3, $exclude );

// Newsletter card.
$news_code = trim( (string) barbel_mod( 'newsletter_shortcode' ) );

// Topics.
$tags = get_tags(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 9,
		'hide_empty' => true,
	)
);

// Colophon quote.
$quote = trim( (string) barbel_mod( 'quote_text' ) );
$credit = trim( (string) barbel_mod( 'quote_credit' ) );
$note   = trim( (string) barbel_mod( 'quote_note' ) );
if ( '' === $credit ) {
	/* translators: %s: site name */
	$credit = sprintf( __( '%s Colophon', 'barbel' ), get_bloginfo( 'name' ) );
}
if ( '' === $note ) {
	/* translators: %s: year */
	$note = sprintf( __( 'Ed. %s', 'barbel' ), date_i18n( 'Y' ) );
}
?>

<?php if ( $picks->have_posts() ) : ?>
	<section class="rail-card picks">
		<div class="rail-card__head">
			<h4 class="rail-card__title t-label">
				<?php echo barbel_icon( 'verified', 18, 'text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( "Editor's Picks", 'barbel' ); ?>
			</h4>
			<span class="t-caps rail-card__aside"><?php esc_html_e( 'Top Ranked', 'barbel' ); ?></span>
		</div>

		<ol class="picks__list">
			<?php
			$rank = 0;
			while ( $picks->have_posts() ) :
				$picks->the_post();
				++$rank;
				$pick_cat = barbel_primary_category( get_the_ID() );
				?>
				<li class="pick">
					<span class="pick__rank" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $rank ) ); ?></span>
					<div class="stack-2xs">
						<?php if ( $pick_cat ) : ?>
							<span class="pick__cat t-caps"><?php echo esc_html( $pick_cat->name ); ?></span>
						<?php endif; ?>
						<h5 class="pick__title t-h-sm"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
						<p class="t-label-sm pick__meta"><?php echo esc_html( barbel_reading_time_text() ); ?> • <?php echo esc_html( get_the_date() ); ?></p>
					</div>
				</li>
			<?php endwhile; ?>
		</ol>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>

<?php if ( $news_code ) : ?>
	<?php $GLOBALS['barbel_newsletter_rendered'] = true; ?>
	<section class="newsletter-card">
		<div class="stack-xs newsletter-card__copy">
			<?php if ( barbel_mod( 'newsletter_eyebrow' ) ) : ?>
				<span class="t-caps newsletter-card__eyebrow"><?php echo esc_html( barbel_mod( 'newsletter_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<?php if ( barbel_mod( 'newsletter_title' ) ) : ?>
				<h4 class="t-h-md newsletter-card__title"><?php echo esc_html( barbel_mod( 'newsletter_title' ) ); ?></h4>
			<?php endif; ?>
			<?php if ( barbel_mod( 'newsletter_text' ) ) : ?>
				<p class="t-body-sm newsletter-card__text"><?php echo esc_html( barbel_mod( 'newsletter_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="newsletter-form newsletter-form--dark"><?php echo do_shortcode( $news_code ); ?></div>
		<span class="newsletter-card__glow" aria-hidden="true"></span>
	</section>
<?php endif; ?>

<?php if ( ! empty( $tags ) ) : ?>
	<section class="rail-card">
		<div class="rail-card__head">
			<h4 class="rail-card__title t-label"><?php esc_html_e( 'Topics', 'barbel' ); ?></h4>
			<?php echo barbel_icon( 'hub', 18, 'text-secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<div class="topic-cloud">
			<?php foreach ( $tags as $tag ) : ?>
				<?php $active = is_tag( $tag->term_id ); ?>
				<a class="topic t-label-sm<?php echo $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $quote ) : ?>
	<figure class="quote-card">
		<span class="quote-card__mark t-h-lg" aria-hidden="true">“</span>
		<blockquote class="quote-card__text"><p><?php echo esc_html( $quote ); ?></p></blockquote>
		<figcaption class="quote-card__credit t-label-sm">
			<span><?php echo esc_html( $credit ); ?></span>
			<span><?php echo esc_html( $note ); ?></span>
		</figcaption>
	</figure>
<?php endif; ?>

<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
<?php endif; ?>
