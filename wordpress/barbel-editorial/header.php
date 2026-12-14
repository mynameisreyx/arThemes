<?php
/**
 * Site header.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_id    = (int) get_theme_mod( 'custom_logo' );
$show_title = ! $logo_id || barbel_mod( 'show_title_with_logo' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'barbel' ); ?></a>

<header id="masthead" class="site-header">
	<div class="site-header__inner container">
		<div class="site-header__left">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				if ( $logo_id ) {
					echo wp_get_attachment_image(
						$logo_id,
						'full',
						false,
						array(
							'class'    => 'brand__logo custom-logo',
							'loading'  => 'eager',
							'alt'      => $show_title ? '' : get_bloginfo( 'name' ),
						)
					);
				}
				?>
				<span class="brand__name t-label<?php echo $show_title ? '' : ' screen-reader-text'; ?>"><?php bloginfo( 'name' ); ?></span>
			</a>

			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'barbel' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'menu_id'        => 'primary-menu',
						'depth'          => 2,
						'fallback_cb'    => 'barbel_fallback_menu',
					)
				);
				?>
			</nav>
		</div>

		<div class="site-header__right">
			<form role="search" method="get" class="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search for:', 'barbel' ); ?></label>
				<?php echo barbel_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<input id="header-search-input" class="header-search__input t-body-sm" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the archive…', 'barbel' ); ?>">
				<kbd class="header-search__kbd t-caps" data-kbd aria-hidden="true">⌘K</kbd>
				<button type="submit" class="screen-reader-text"><?php esc_html_e( 'Search', 'barbel' ); ?></button>
			</form>

			<?php if ( is_user_logged_in() ) : ?>
				<a class="account-link" href="<?php echo esc_url( get_edit_profile_url() ); ?>" aria-label="<?php esc_attr_e( 'Your profile', 'barbel' ); ?>">
					<?php echo get_avatar( get_current_user_id(), 32 ); ?>
				</a>
			<?php endif; ?>

			<button type="button" class="nav-toggle" aria-controls="mobile-panel" aria-expanded="false">
				<span class="nav-toggle__open"><?php echo barbel_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="nav-toggle__close"><?php echo barbel_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'barbel' ); ?></span>
			</button>
		</div>
	</div>

	<div id="mobile-panel" class="mobile-panel" hidden>
		<div class="container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => 'nav',
					'container_class' => 'mobile-nav',
					'container_aria_label' => esc_attr__( 'Mobile', 'barbel' ),
					'menu_class'     => 'menu',
					'menu_id'        => 'mobile-menu',
					'depth'          => 2,
					'fallback_cb'    => 'barbel_fallback_menu',
				)
			);
			get_search_form();
			?>
		</div>
	</div>
</header>
