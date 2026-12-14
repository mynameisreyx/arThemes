<?php
/**
 * Generic search form (404, results page, mobile menu, Search widget).
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$barbel_uid = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $barbel_uid ); ?>"><?php esc_html_e( 'Search for:', 'barbel' ); ?></label>
	<span class="search-form__field">
		<?php echo barbel_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<input type="search" id="<?php echo esc_attr( $barbel_uid ); ?>" class="search-form__input t-body-sm" placeholder="<?php esc_attr_e( 'Search the archive…', 'barbel' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</span>
	<button type="submit" class="search-form__submit t-caps"><?php esc_html_e( 'Go', 'barbel' ); ?></button>
</form>
