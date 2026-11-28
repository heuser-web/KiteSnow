<?php
/**
 * Site footer.
 *
 * @package kite-snow
 */
?>
</main><!-- #ks-main -->

<footer class="ks-footer">
	<div class="ks-edge">
		<div class="ks-footer__grid">

			<div>
				<img class="ks-footer__logo" src="<?php echo esc_url( ks_img( 'logo-footer.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="1674" height="384" loading="lazy">
				<p><?php echo wp_kses_post( ks_opt( 'ks_footer_blurb' ) ); ?></p>
				<?php
				if ( is_active_sidebar( 'footer-social' ) ) {
					dynamic_sidebar( 'footer-social' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					// Only Kite sees this reminder; visitors see nothing.
					echo '<p class="ks-footer__hint">' . esc_html__( 'Add the Social Icons widget (WPZOOM plugin) to "Footer: Social" under Appearance > Widgets. Only you can see this note.', 'kite-snow' ) . '</p>';
				}
				?>
			</div>

			<div>
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h2 class="widget-title"><?php esc_html_e( 'Explore', 'kite-snow' ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => 'ks_menu_fallback',
						)
					);
					?>
				<?php endif; ?>
			</div>

			<div>
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h2 class="widget-title"><?php esc_html_e( 'Find me', 'kite-snow' ); ?></h2>
					<ul>
						<li><?php esc_html_e( 'Reno, Nevada', 'kite-snow' ); ?></li>
						<li><?php esc_html_e( 'University of Nevada, Reno', 'kite-snow' ); ?></li>
						<li><?php esc_html_e( 'Accounting, Class of 2030', 'kite-snow' ); ?></li>
					</ul>
				<?php endif; ?>
			</div>

		</div>

		<div class="ks-footer__bar">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php echo wp_kses_post( ks_opt( 'ks_footer_note' ) ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
