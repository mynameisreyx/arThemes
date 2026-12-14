<?php
/**
 * Site footer.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blurb     = trim( (string) barbel_mod( 'footer_blurb' ) );
$blurb     = '' !== $blurb ? $blurb : get_bloginfo( 'description' );
$network   = trim( (string) barbel_mod( 'footer_network' ) );
$copyright = trim( (string) barbel_mod( 'footer_copyright' ) );
if ( '' === $copyright ) {
	/* translators: 1: year, 2: site name */
	$copyright = sprintf( __( '© %1$s %2$s. All rights reserved.', 'barbel' ), date_i18n( 'Y' ), get_bloginfo( 'name' ) );
}

// The social column takes its title from the menu's own name.
$social_title = __( 'Network', 'barbel' );
$locations    = get_nav_menu_locations();
if ( has_nav_menu( 'social' ) && ! empty( $locations['social'] ) ) {
	$social_menu = wp_get_nav_menu_object( $locations['social'] );
	if ( $social_menu ) {
		$social_title = $social_menu->name;
	}
}

$newsletter = trim( (string) barbel_mod( 'newsletter_shortcode' ) );
?>

<footer class="site-footer">
	<div class="container site-footer__inner">
		<div class="site-footer__grid">
			<div class="footer-brand">
				<p class="footer-brand__name t-h-md"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
				<?php if ( $blurb ) : ?>
					<p class="footer-brand__blurb t-body-md"><?php echo esc_html( $blurb ); ?></p>
				<?php endif; ?>

				<?php if ( $newsletter && empty( $GLOBALS['barbel_newsletter_rendered'] ) ) : ?>
					<div class="footer-newsletter">
						<div class="footer-newsletter__label t-caps"><?php esc_html_e( 'Weekly Dispatch', 'barbel' ); ?></div>
						<div class="newsletter-form newsletter-form--light"><?php echo do_shortcode( $newsletter ); ?></div>
					</div>
				<?php endif; ?>
			</div>

			<?php
			barbel_footer_menu( 'footer-1' );
			barbel_footer_menu( 'footer-2' );
			?>

			<?php if ( has_nav_menu( 'social' ) || $network ) : ?>
				<div class="footer-col footer-col--network">
					<?php if ( has_nav_menu( 'social' ) ) : ?>
						<h3 class="footer-col__title t-caps"><?php echo esc_html( $social_title ); ?></h3>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'social',
								'container'      => false,
								'menu_class'     => 'social-links',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					<?php endif; ?>
					<?php if ( $network ) : ?>
						<p class="footer-col__note t-body-sm"><?php echo esc_html( $network ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="site-footer__bar">
			<p class="t-label-sm"><?php echo esc_html( $copyright ); ?></p>

			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => 'nav',
						'container_class' => 'legal-nav',
						'container_aria_label' => esc_attr__( 'Legal', 'barbel' ),
						'menu_class'     => 'legal-links',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			<?php else : ?>
				<nav class="legal-nav" aria-label="<?php esc_attr_e( 'Legal', 'barbel' ); ?>">
					<ul class="legal-links">
						<?php if ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ) : ?>
							<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'barbel' ); ?></a></li>
						<?php endif; ?>
						<li><a href="<?php echo esc_url( get_bloginfo( 'rss2_url' ) ); ?>"><?php esc_html_e( 'RSS Feed', 'barbel' ); ?></a></li>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
