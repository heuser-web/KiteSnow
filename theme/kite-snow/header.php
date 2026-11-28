<?php
/**
 * Site header.
 *
 * @package kite-snow
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#ks-main"><?php esc_html_e( 'Skip to content', 'kite-snow' ); ?></a>

<header class="ks-header" id="ks-header">
	<div class="ks-edge ks-header__inner">

		<a class="ks-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php
			// Not the_custom_logo(): it prints its own <a>, which would nest links.
			if ( has_custom_logo() ) {
				echo wp_get_attachment_image(
					get_theme_mod( 'custom_logo' ),
					'full',
					false,
					array(
						'class' => 'custom-logo',
						'alt'   => esc_attr( get_bloginfo( 'name' ) ),
					)
				);
			} else {
				printf(
					'<img class="custom-logo" src="%1$s" alt="%2$s" width="1674" height="384">',
					esc_url( ks_img( 'logo-header.png' ) ),
					esc_attr( get_bloginfo( 'name' ) )
				);
			}
			?>
		</a>

		<button class="ks-burger" id="ks-burger" aria-expanded="false" aria-controls="ks-nav" aria-label="<?php esc_attr_e( 'Open menu', 'kite-snow' ); ?>">
			<span></span>
		</button>

		<nav class="ks-nav" id="ks-nav" aria-label="<?php esc_attr_e( 'Primary', 'kite-snow' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'ks-primary-menu',
					'depth'          => 1,
					'fallback_cb'    => 'ks_menu_fallback',
				)
			);
			?>
		</nav>

	</div>
</header>

<main id="ks-main">
