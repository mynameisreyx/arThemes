<?php
/**
 * Category filter chips.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cats = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 6,
		'hide_empty' => true,
		'exclude'    => barbel_hidden_category_ids(),
	)
);
if ( empty( $cats ) ) {
	return;
}
$all_active = is_home() || is_front_page();
?>
<div class="chip-rail">
	<nav class="chip-rail__list" aria-label="<?php esc_attr_e( 'Categories', 'barbel' ); ?>">
		<a class="chip t-label<?php echo $all_active ? ' is-active' : ''; ?>" href="<?php echo esc_url( barbel_posts_url() ); ?>"<?php echo $all_active ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All Posts', 'barbel' ); ?></a>
		<?php foreach ( $cats as $cat ) : ?>
			<?php $active = is_category( $cat->term_id ); ?>
			<a class="chip t-label<?php echo $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $cat->name ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>
