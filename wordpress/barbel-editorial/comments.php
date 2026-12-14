<?php
/**
 * Comments.
 *
 * @package Barbel_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments container container--read">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title t-h-md">
			<?php
			$barbel_count = (int) get_comments_number();
			/* translators: %s: number of comments */
			echo esc_html( sprintf( _n( '%s Response', '%s Responses', $barbel_count, 'barbel' ), number_format_i18n( $barbel_count ) ) );
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments t-body-sm"><?php esc_html_e( 'Comments are closed.', 'barbel' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title t-h-md">',
			'title_reply_after'  => '</h2>',
			'class_submit'       => 'button',
		)
	);
	?>
</section>
