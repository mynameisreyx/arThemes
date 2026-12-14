<?php
/**
 * Front page: context strip, masthead, lead story, dispatch stream + rail, showcase.
 *
 * Works whether the site's homepage is set to "Your latest posts" or to a static page:
 * the editorial layout runs its own post queries either way.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged    = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$per_page = max( 1, (int) get_option( 'posts_per_page' ) );

/*
 * Lead story: the newest sticky post, otherwise the newest post.
 * It is excluded from the stream on every page so nothing repeats.
 */
$lead   = null;
$sticky = get_option( 'sticky_posts' );
if ( ! empty( $sticky ) ) {
	$found = get_posts(
		array(
			'post__in'            => $sticky,
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
			'no_found_rows'       => true,
		)
	);
	$lead  = $found ? $found[0] : null;
}
if ( ! $lead ) {
	$found = get_posts(
		array(
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
			'no_found_rows'       => true,
		)
	);
	$lead  = $found ? $found[0] : null;
}
$lead_id = $lead ? (int) $lead->ID : 0;

$stream = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $paged,
		'post__not_in'        => $lead_id ? array( $lead_id ) : array(),
		'ignore_sticky_posts' => 1,
	)
);

$stats    = barbel_get_stats();
$headline = trim( (string) barbel_mod( 'headline' ) );
$intro    = trim( (string) barbel_mod( 'intro' ) );
?>

<main id="primary" class="site-main">

	<?php if ( barbel_mod( 'show_strip' ) ) : ?>
		<?php
		$clock_1 = barbel_clock( barbel_mod( 'clock_1_label' ), barbel_mod( 'clock_1_tz' ) );
		$clock_2 = barbel_clock( barbel_mod( 'clock_2_label' ), barbel_mod( 'clock_2_tz' ) );
		$note    = trim( (string) barbel_mod( 'strip_note' ) );
		?>
		<section class="strip" aria-label="<?php esc_attr_e( 'Issue information', 'barbel' ); ?>">
			<div class="container strip__inner">
				<div class="strip__left t-label-sm">
					<span class="strip__pulse" aria-hidden="true"></span>
					<?php if ( barbel_mod( 'strip_label' ) ) : ?>
						<strong class="strip__label"><?php echo esc_html( barbel_mod( 'strip_label' ) ); ?></strong>
					<?php endif; ?>
					<?php if ( barbel_mod( 'strip_label' ) && barbel_mod( 'strip_subtitle' ) ) : ?>
						<span class="strip__sep" aria-hidden="true">•</span>
					<?php endif; ?>
					<?php if ( barbel_mod( 'strip_subtitle' ) ) : ?>
						<span><?php echo esc_html( barbel_mod( 'strip_subtitle' ) ); ?></span>
					<?php endif; ?>
				</div>
				<div class="strip__right t-label-sm">
					<?php
					$strip_items = array_filter( array( $clock_1, $clock_2 ) );
					$i           = 0;
					foreach ( $strip_items as $item ) {
						if ( $i++ ) {
							echo '<span class="strip__sep" aria-hidden="true">•</span>';
						}
						echo $item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in barbel_clock().
					}
					if ( $note ) {
						if ( $i ) {
							echo '<span class="strip__sep" aria-hidden="true">•</span>';
						}
						echo '<span class="strip__note">' . esc_html( $note ) . '</span>';
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="masthead">
		<div class="container">
			<div class="masthead__row">
				<div class="masthead__text">
					<?php if ( barbel_mod( 'eyebrow_1' ) || barbel_mod( 'eyebrow_2' ) ) : ?>
						<div class="eyebrow t-caps">
							<?php if ( barbel_mod( 'eyebrow_1' ) ) : ?>
								<span><?php echo esc_html( barbel_mod( 'eyebrow_1' ) ); ?></span>
							<?php endif; ?>
							<?php if ( barbel_mod( 'eyebrow_1' ) && barbel_mod( 'eyebrow_2' ) ) : ?>
								<span class="eyebrow__rule" aria-hidden="true"></span>
							<?php endif; ?>
							<?php if ( barbel_mod( 'eyebrow_2' ) ) : ?>
								<span><?php echo esc_html( barbel_mod( 'eyebrow_2' ) ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<h1 class="t-display masthead__title"><?php echo esc_html( '' !== $headline ? $headline : get_bloginfo( 'name' ) ); ?></h1>

					<?php if ( '' !== $intro ) : ?>
						<p class="masthead__intro t-body-lg"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( barbel_mod( 'show_metric' ) && $stats['posts'] > 0 ) : ?>
					<?php $extra_authors = max( 0, $stats['authors'] - count( $stats['initials'] ) ); ?>
					<div class="metric">
						<div class="avatars" aria-hidden="true">
							<?php foreach ( $stats['initials'] as $n => $initials ) : ?>
								<span class="avatars__item t-caps<?php echo 1 === $n ? ' avatars__item--accent' : ''; ?>"><?php echo esc_html( $initials ); ?></span>
							<?php endforeach; ?>
							<?php if ( $extra_authors > 0 ) : ?>
								<span class="avatars__item avatars__item--muted t-caps">+<?php echo esc_html( number_format_i18n( $extra_authors ) ); ?></span>
							<?php endif; ?>
						</div>
						<div class="metric__text">
							<div class="t-label metric__value">
								<?php
								/* translators: %s: number of articles */
								echo esc_html( sprintf( _n( '%s Article', '%s Articles', $stats['posts'], 'barbel' ), number_format_i18n( $stats['posts'] ) ) );
								?>
							</div>
							<div class="t-label-sm metric__sub">
								<?php
								/* translators: %s: number of topics */
								echo esc_html( sprintf( _n( 'Across %s topic', 'Across %s topics', max( 1, $stats['topics'] ), 'barbel' ), number_format_i18n( max( 1, $stats['topics'] ) ) ) );
								?>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/category-rail' ); ?>
		</div>
	</section>

	<?php if ( ! $lead ) : ?>
		<section class="section">
			<div class="container"><?php get_template_part( 'template-parts/content', 'none' ); ?></div>
		</section>
	<?php else : ?>

		<?php if ( 1 === $paged ) : ?>
			<section class="section section--lead">
				<div class="container">
					<?php
					global $post;
					$post = $lead; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $post );
					get_template_part( 'template-parts/card', 'feature' );
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<section class="section">
			<div class="container split">
				<div class="split__main stack-xl">
					<?php if ( $stream->have_posts() ) : ?>
						<div class="section-head">
							<div class="section-head__title">
								<span class="dot dot--lg" aria-hidden="true"></span>
								<h2 class="t-h-md"><?php esc_html_e( 'Recent Dispatches', 'barbel' ); ?></h2>
							</div>
							<span class="t-caps section-head__aside">
								<?php
								/* translators: %s: number of articles */
								echo esc_html( sprintf( _n( '%s Article', '%s Articles', (int) $stream->found_posts, 'barbel' ), number_format_i18n( (int) $stream->found_posts ) ) );
								?>
							</span>
						</div>

						<?php
						while ( $stream->have_posts() ) {
							$stream->the_post();
							get_template_part( 'template-parts/card', 'stream' );
						}
						wp_reset_postdata();

						barbel_pagination( $stream, $paged );
						?>
					<?php endif; ?>

					<?php if ( barbel_mod( 'show_stats' ) && $stats['posts'] > 0 ) : ?>
						<div class="stats">
							<div class="stats__item">
								<span class="t-caps stats__label"><?php esc_html_e( 'Archive', 'barbel' ); ?></span>
								<div class="t-h-md stats__value stats__value--accent"><?php echo esc_html( number_format_i18n( $stats['posts'] ) ); ?></div>
								<p class="t-body-sm stats__text"><?php esc_html_e( 'Published articles in the archive', 'barbel' ); ?></p>
							</div>
							<div class="stats__item">
								<span class="t-caps stats__label"><?php esc_html_e( 'Topics', 'barbel' ); ?></span>
								<div class="t-h-md stats__value"><?php echo esc_html( number_format_i18n( max( 1, $stats['topics'] ) ) ); ?></div>
								<p class="t-body-sm stats__text"><?php esc_html_e( 'Categories and subjects covered', 'barbel' ); ?></p>
							</div>
							<div class="stats__item">
								<span class="t-caps stats__label"><?php esc_html_e( 'Contributors', 'barbel' ); ?></span>
								<div class="t-h-md stats__value stats__value--accent"><?php echo esc_html( number_format_i18n( max( 1, $stats['authors'] ) ) ); ?></div>
								<p class="t-body-sm stats__text"><?php esc_html_e( 'Writers and editors on the masthead', 'barbel' ); ?></p>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<aside class="split__rail stack-xl" aria-label="<?php esc_attr_e( 'Editorial rail', 'barbel' ); ?>">
					<?php get_template_part( 'template-parts/rail', null, array( 'exclude' => array( $lead_id ) ) ); ?>
				</aside>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$showcase_cat = absint( barbel_mod( 'showcase_category' ) );
	if ( $showcase_cat ) :
		$showcase = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'cat'                 => $showcase_cat,
				'posts_per_page'      => 3,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		if ( $showcase->have_posts() ) :
			?>
			<section class="showcase">
				<div class="container stack-xl">
					<div class="showcase__head">
						<div>
							<?php if ( barbel_mod( 'showcase_eyebrow' ) ) : ?>
								<span class="t-caps showcase__eyebrow"><?php echo esc_html( barbel_mod( 'showcase_eyebrow' ) ); ?></span>
							<?php endif; ?>
							<?php if ( barbel_mod( 'showcase_title' ) ) : ?>
								<h2 class="t-h-lg showcase__title"><?php echo esc_html( barbel_mod( 'showcase_title' ) ); ?></h2>
							<?php endif; ?>
						</div>
						<?php if ( barbel_mod( 'showcase_intro' ) ) : ?>
							<p class="t-body-sm showcase__intro"><?php echo esc_html( barbel_mod( 'showcase_intro' ) ); ?></p>
						<?php endif; ?>
					</div>

					<div class="showcase__grid">
						<?php
						$n = 0;
						while ( $showcase->have_posts() ) {
							$showcase->the_post();
							get_template_part( 'template-parts/card', 'showcase', array( 'index' => ++$n ) );
						}
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
			<?php
		endif;
	endif;
	?>
</main>

<?php
get_footer();
