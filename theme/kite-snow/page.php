<?php
/**
 * Pages: About Me, Resume, Gallery, Excel Helper and any page you add.
 *
 * @package kite-snow
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<header class="ks-sky ks-pagehead">
		<div class="ks-edge">
			<p class="ks-eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="ks-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<article class="ks-section" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="ks-edge">
			<div class="ks-article">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="ks-article">';
				comments_template();
				echo '</div>';
			}
			?>
		</div>
	</article>

	<?php
endwhile;

get_footer();
