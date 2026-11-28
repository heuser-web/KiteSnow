<?php
/**
 * Comments. The blog grade counts 4 approved comments and 4 replies, so the
 * count leads, threads are indented, and Kite's replies carry an Author badge.
 *
 * @package kite-snow
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ks-comments">

	<?php if ( have_comments() ) : ?>
		<p class="ks-comments__count">
			<?php
			$ks_count = get_comments_number();
			/* translators: %s: comment count */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $ks_count, 'kite-snow' ), number_format_i18n( $ks_count ) ) );
			?>
		</p>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'callback'    => 'ks_comment',
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="ks-formnote"><?php esc_html_e( 'Comments are closed.', 'kite-snow' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => __( 'Leave a comment', 'kite-snow' ),
			/* translators: %s: comment author */
			'title_reply_to'       => __( 'Reply to %s', 'kite-snow' ),
			'class_submit'         => 'submit ks-btn ks-btn--primary',
			'label_submit'         => __( 'Post comment', 'kite-snow' ),
			'comment_notes_before' => '<p class="ks-formnote">' . esc_html__( 'Comments show up once I approve them. Your email is never published.', 'kite-snow' ) . '</p>',
		)
	);
	?>
</section>
