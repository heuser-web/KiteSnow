<?php
/**
 * A single blog post, with comments.
 *
 * @package kite-snow
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<header class="ks-sky ks-pagehead">
		<div class="ks-edge">
			<p class="ks-eyebrow"><a href="<?php echo esc_url( ks_page_url( 'Blog' ) ); ?>" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Blog', 'kite-snow' ); ?></a></p>
			<h1><?php the_title(); ?></h1>
			<p class="ks-meta">
				<span><?php echo esc_html( get_the_author() ); ?></span>
				<span><?php echo esc_html( get_the_date() ); ?></span>
				<span><?php echo esc_html( ks_reading_time( get_the_content() ) ); ?></span>
			</p>
		</div>
	</header>

	<article class="ks-section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="ks-edge">
			<div class="ks-article">
				<?php
				if ( has_post_thumbnail() ) {
					echo '<figure class="ks-photo" style="margin-bottom:2rem">';
					the_post_thumbnail( 'large' );
					echo '</figure>';
				}
				the_content();
				wp_link_pages();

				$ks_prev = get_previous_post();
				$ks_next = get_next_post();
				if ( $ks_prev || $ks_next ) :
					?>
					<nav class="ks-postnav" aria-label="<?php esc_attr_e( 'More posts', 'kite-snow' ); ?>">
						<?php if ( $ks_prev ) : ?>
							<a class="prev" href="<?php echo esc_url( get_permalink( $ks_prev ) ); ?>"><small><?php esc_html_e( 'Previous', 'kite-snow' ); ?></small><?php echo esc_html( get_the_title( $ks_prev ) ); ?></a>
						<?php endif; ?>
						<?php if ( $ks_next ) : ?>
							<a class="next" href="<?php echo esc_url( get_permalink( $ks_next ) ); ?>"><small><?php esc_html_e( 'Next', 'kite-snow' ); ?></small><?php echo esc_html( get_the_title( $ks_next ) ); ?></a>
						<?php endif; ?>
					</nav>
					<?php
				endif;

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</article>

	<?php
endwhile;

get_footer();
