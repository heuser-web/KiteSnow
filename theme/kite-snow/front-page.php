<?php
/**
 * Home page: hero, box score, welcome, page cards, values, closing call to action.
 * Shown when Settings > Reading > "Your homepage displays" is the Home page.
 *
 * @package kite-snow
 */

get_header();

$ks_photo   = get_theme_mod( 'ks_hero_photo' );
$ks_stats   = ks_stats();
$ks_values  = ks_values();
$ks_welcome = '';
if ( is_page() && have_posts() ) {
	the_post();
	$ks_welcome = trim( get_the_content() );
	rewind_posts();
}

$ks_cards = array(
	array( 'About Me', __( 'Where I&rsquo;m from, why accounting, and what six years of umpiring taught me.', 'kite-snow' ), __( 'Read my story', 'kite-snow' ) ),
	array( 'Resume', __( 'My resume, plus a second version I tailored for a specific accounting role.', 'kite-snow' ), __( 'See both versions', 'kite-snow' ) ),
	array( 'Gallery', __( 'A few photos from the court, the course and the places I love.', 'kite-snow' ), __( 'Open the gallery', 'kite-snow' ) ),
	array( 'Blog', __( 'A scam I came across, how it worked, and how to spot the next one.', 'kite-snow' ), __( 'Read the post', 'kite-snow' ) ),
);
if ( ks_page_id( 'Excel Helper' ) ) {
	$ks_cards[] = array( 'Excel Helper', __( 'Ask an Excel question, paste a formula to check, or quiz yourself.', 'kite-snow' ), __( 'Ask the chatbot', 'kite-snow' ) );
}
?>

<section class="ks-sky ks-hero">
	<div class="ks-edge ks-hero__grid">
		<div>
			<p class="ks-eyebrow"><?php echo wp_kses_post( ks_opt( 'ks_hero_eyebrow' ) ); ?></p>
			<h1><?php echo wp_kses_post( ks_opt( 'ks_hero_title' ) ); ?></h1>
			<p class="ks-hero__sub"><?php echo wp_kses_post( ks_opt( 'ks_hero_sub' ) ); ?></p>
			<div class="ks-hero__ctas">
				<a class="ks-btn ks-btn--primary" href="<?php echo esc_url( ks_url( ks_opt( 'ks_hero_cta1_url' ) ) ); ?>"><?php echo esc_html( ks_opt( 'ks_hero_cta1_txt' ) ); ?> <span class="ks-arrow" aria-hidden="true">&rarr;</span></a>
				<a class="ks-btn ks-btn--ghost" href="<?php echo esc_url( ks_url( ks_opt( 'ks_hero_cta2_url' ) ) ); ?>"><?php echo esc_html( ks_opt( 'ks_hero_cta2_txt' ) ); ?></a>
			</div>
		</div>

		<div class="ks-kiteframe" aria-hidden="<?php echo $ks_photo ? 'false' : 'true'; ?>">
			<div class="ks-kiteframe__shape">
				<?php if ( $ks_photo ) : ?>
					<img src="<?php echo esc_url( $ks_photo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php else : ?>
					<div class="ks-kiteframe__mark"><img src="<?php echo esc_url( ks_img( 'kite-mark.png' ) ); ?>" alt=""></div>
				<?php endif; ?>
			</div>
			<svg class="ks-kiteframe__spar" viewBox="0 0 100 118" preserveAspectRatio="none" aria-hidden="true">
				<polygon points="50,0.6 99.4,40 50,117.4 0.6,40" fill="none" stroke="#8cc0e6" stroke-width=".6" vector-effect="non-scaling-stroke"/>
			</svg>
		</div>
	</div>
</section>

<?php if ( $ks_stats ) : ?>
<section class="ks-boxscore" aria-label="<?php esc_attr_e( 'At a glance', 'kite-snow' ); ?>">
	<div class="ks-edge">
		<div class="ks-boxscore__card">
			<?php foreach ( $ks_stats as $ks_s ) : ?>
				<div class="ks-stat">
					<span class="ks-stat__value"><?php echo wp_kses_post( $ks_s['value'] ); ?></span>
					<span class="ks-stat__label"><?php echo wp_kses_post( $ks_s['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( ks_opt( 'ks_stat_caption' ) ) : ?>
			<p class="ks-boxscore__caption"><?php echo wp_kses_post( ks_opt( 'ks_stat_caption' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="ks-section">
	<div class="ks-edge ks-welcome">
		<div class="ks-reveal">
			<p class="ks-eyebrow"><?php esc_html_e( 'Welcome', 'kite-snow' ); ?></p>
			<h2><?php echo wp_kses_post( ks_opt( 'ks_welcome_title' ) ); ?></h2>
		</div>
		<div class="ks-welcome__body ks-reveal">
			<?php
			if ( '' !== $ks_welcome ) {
				echo apply_filters( 'the_content', $ks_welcome ); // phpcs:ignore WordPress.Security.EscapeOutput -- core content filter.
			} else {
				echo wp_kses_post( ks_fix_links( ks_opt( 'ks_welcome_body' ) ) );
			}
			?>
		</div>
	</div>
</section>

<section class="ks-section ks-section--alt">
	<div class="ks-edge">
		<p class="ks-eyebrow ks-reveal"><?php esc_html_e( 'Look around', 'kite-snow' ); ?></p>
		<h2 class="ks-reveal"><?php esc_html_e( 'Where to next?', 'kite-snow' ); ?></h2>
		<div class="ks-cards">
			<?php foreach ( $ks_cards as $ks_i => $ks_c ) : ?>
				<a class="ks-card ks-reveal" href="<?php echo esc_url( ks_page_url( $ks_c[0] ) ); ?>">
					<span class="ks-card__num"><?php echo esc_html( sprintf( '%02d', $ks_i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $ks_c[0] ); ?></h3>
					<p><?php echo wp_kses_post( $ks_c[1] ); ?></p>
					<span class="ks-card__go"><?php echo esc_html( $ks_c[2] ); ?> <span aria-hidden="true">&rarr;</span></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $ks_values ) : ?>
<section class="ks-section">
	<div class="ks-edge">
		<p class="ks-eyebrow ks-reveal"><?php esc_html_e( 'What I&rsquo;m about', 'kite-snow' ); ?></p>
		<h2 class="ks-reveal"><?php esc_html_e( 'The things I won&rsquo;t compromise on', 'kite-snow' ); ?></h2>
		<div class="ks-values">
			<?php foreach ( $ks_values as $ks_v ) : ?>
				<div class="ks-value ks-reveal">
					<h3><?php echo wp_kses_post( $ks_v['title'] ); ?></h3>
					<p><?php echo wp_kses_post( $ks_v['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="ks-sky ks-cta">
	<div class="ks-edge">
		<h2><?php echo wp_kses_post( ks_opt( 'ks_cta_title' ) ); ?></h2>
		<p class="ks-lede"><?php echo wp_kses_post( ks_opt( 'ks_cta_sub' ) ); ?></p>
		<div class="ks-hero__ctas">
			<a class="ks-btn ks-btn--primary" href="<?php echo esc_url( ks_page_url( 'Resume' ) ); ?>"><?php esc_html_e( 'View my resume', 'kite-snow' ); ?> <span class="ks-arrow" aria-hidden="true">&rarr;</span></a>
			<a class="ks-btn ks-btn--ghost" href="<?php echo esc_url( ks_page_url( 'Blog' ) ); ?>"><?php esc_html_e( 'Read the blog', 'kite-snow' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
