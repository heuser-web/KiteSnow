<?php
/**
 * Blog listing (the page set as "Posts page"), archives and search fallback.
 *
 * WordPress ignores the content of the page assigned as the Posts page. This
 * template reads it back and shows it as the intro, so Kite can write one.
 *
 * @package kite-snow
 */

get_header();

$ks_title = __( 'Blog', 'kite-snow' );
$ks_intro = '';
if ( is_home() && get_option( 'page_for_posts' ) ) {
	$ks_blog  = get_post( (int) get_option( 'page_for_posts' ) );
	$ks_title = get_the_title( $ks_blog );
	$ks_intro = $ks_blog ? trim( $ks_blog->post_content ) : '';
} elseif ( is_archive() ) {
	$ks_title = get_the_archive_title();
} elseif ( is_search() ) {
	/* translators: %s: search terms */
	$ks_title = sprintf( __( 'Results for &ldquo;%s&rdquo;', 'kite-snow' ), get_search_query() );
}
?>

<header class="ks-sky ks-pagehead">
	<div class="ks-edge">
		<p class="ks-eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<h1><?php echo wp_kses_post( $ks_title ); ?></h1>
		<?php if ( '' !== $ks_intro ) : ?>
			<div class="ks-lede"><?php echo apply_filters( 'the_content', $ks_intro ); // phpcs:ignore WordPress.Security.EscapeOutput -- core content filter. ?></div>
		<?php elseif ( is_home() ) : ?>
			<p class="ks-lede"><?php esc_html_e( 'Thoughts on digital media, ethics, and staying a step ahead of the scammers.', 'kite-snow' ); ?></p>
		<?php endif; ?>
	</div>
</header>

<section class="ks-section ks-section--alt">
	<div class="ks-edge">
		<?php if ( have_posts() ) : ?>
			<div class="ks-posts">
				<?php
				while ( have_posts() ) :
					the_post();
					$ks_thumb = has_post_thumbnail();
					?>
					<article <?php post_class( 'ks-post-card' . ( $ks_thumb ? ' has-thumb' : '' ) ); ?>>
						<?php if ( $ks_thumb ) : ?>
							<div class="ks-post-card__img"><?php the_post_thumbnail( 'ks-card' ); ?></div>
						<?php endif; ?>
						<div class="ks-post-card__body">
							<p class="ks-meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<span><?php echo esc_html( ks_reading_time( get_the_content() ) ); ?></span>
								<span>
									<?php
									/* translators: %s: number of comments */
									echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'kite-snow' ), number_format_i18n( get_comments_number() ) ) );
									?>
								</span>
							</p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
							<span class="ks-card__go"><?php esc_html_e( 'Read the post', 'kite-snow' ); ?> <span aria-hidden="true">&rarr;</span></span>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'ks-pagination' ) ); ?>
		<?php else : ?>
			<div class="ks-article">
				<p><?php esc_html_e( 'Nothing here yet. Check back soon.', 'kite-snow' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
