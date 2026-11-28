<?php
/**
 * Not found.
 *
 * @package kite-snow
 */

get_header();
?>
<header class="ks-sky ks-pagehead">
	<div class="ks-edge">
		<p class="ks-eyebrow"><?php esc_html_e( 'Error 404', 'kite-snow' ); ?></p>
		<h1><?php esc_html_e( 'That one went foul.', 'kite-snow' ); ?></h1>
		<p class="ks-lede"><?php esc_html_e( 'The page you were looking for is not here. Try the menu, or head back home.', 'kite-snow' ); ?></p>
	</div>
</header>
<section class="ks-section">
	<div class="ks-edge ks-article">
		<a class="ks-btn ks-btn--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'kite-snow' ); ?></a>
	</div>
</section>
<?php
get_footer();
