<?php
/**
 * Customizer: everything Kite should be able to change without touching code.
 * Appearance > Customize > Kite Snow Theme Options.
 *
 * @package kite-snow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Every text setting, declared once. */
function ks_fields() {
	return array(
		// Home hero.
		'ks_hero_eyebrow'  => array( 'Reno, Nevada &middot; University of Nevada, Reno', 'Eyebrow (small line above the headline)', 'text', 'ks_hero' ),
		'ks_hero_title'    => array( 'Hi, I&rsquo;m <em>Kite</em>.', 'Headline (wrap a word in &lt;em&gt; to color it sky blue)', 'textarea', 'ks_hero' ),
		'ks_hero_sub'      => array( 'Accounting student at the University of Nevada, Reno. Six years as a youth sports umpire. A competitor who cares about family, fair calls and doing the work right.', 'Subtitle', 'textarea', 'ks_hero' ),
		'ks_hero_cta1_txt' => array( 'Get to know me', 'Primary button label', 'text', 'ks_hero' ),
		'ks_hero_cta1_url' => array( '/about-me/', 'Primary button link', 'url', 'ks_hero' ),
		'ks_hero_cta2_txt' => array( 'View my resume', 'Secondary button label', 'text', 'ks_hero' ),
		'ks_hero_cta2_url' => array( '/resume/', 'Secondary button link', 'url', 'ks_hero' ),

		// Box score.
		'ks_stat_1'        => array( '6 yrs|Calling youth games as an umpire', 'Stat 1 (value|label)', 'text', 'ks_stats' ),
		'ks_stat_2'        => array( '2nd Team|All-League in basketball, senior year', 'Stat 2 (value|label)', 'text', 'ks_stats' ),
		'ks_stat_3'        => array( 'No. 1|in the league in made three-pointers, senior year', 'Stat 3 (value|label)', 'text', 'ks_stats' ),
		'ks_stat_4'        => array( '2030|Expected graduation, Accounting at UNR', 'Stat 4 (value|label)', 'text', 'ks_stats' ),
		'ks_stat_caption'  => array( 'Box score &middot; so far', 'Caption under the stats (leave blank to hide)', 'text', 'ks_stats' ),

		// Welcome.
		'ks_welcome_title' => array( 'Welcome. Glad you stopped by.', 'Welcome heading', 'text', 'ks_home' ),
		'ks_welcome_body'  => array( '<p>I grew up in Reno, and I&rsquo;m now studying accounting at UNR, close to the family that has shaped just about everything I do. This site is where I put it all in one place: who I am, what I&rsquo;ve worked on, and where I&rsquo;m headed.</p><p>Start with <a href="/about-me/">About Me</a> for the story, check out my <a href="/resume/">Resume</a>, look through the <a href="/gallery/">Gallery</a>, or read my latest post on the <a href="/blog/">Blog</a>.</p>', 'Welcome text (HTML allowed)', 'textarea', 'ks_home' ),
		'ks_values'        => array( "Family|My parents are my biggest influence, and family comes first.\nHard work|Six years of umpiring taught me to show up prepared, every time.\nIntegrity|A fair call is a fair call, even when the crowd disagrees.\nCommunity|I want my success to help the people and the place around me.", 'Values, one per line (title|text)', 'textarea', 'ks_home' ),
		'ks_cta_title'     => array( 'Want the full picture?', 'Closing heading', 'text', 'ks_home' ),
		'ks_cta_sub'       => array( 'My resume has the details. My blog has my take on spotting a scam before it costs you.', 'Closing text', 'textarea', 'ks_home' ),

		// Footer.
		'ks_footer_blurb'  => array( 'Accounting student at the University of Nevada, Reno. Umpire, golfer, basketball player and proud Reno local.', 'Footer blurb', 'textarea', 'ks_footer' ),
		'ks_footer_note'   => array( 'Self-hosted WordPress &middot; Kite Snow theme', 'Footer bottom line (right side)', 'text', 'ks_footer' ),
	);
}

/** Read one setting, falling back to its default. */
function ks_opt( $key ) {
	$f = ks_fields();
	return get_theme_mod( $key, isset( $f[ $key ] ) ? $f[ $key ][0] : '' );
}

/** Make root-relative links like /about-me/ work even when WordPress lives in a sub-folder. */
function ks_url( $url ) {
	$url = (string) $url;
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/** Same fix for root-relative links inside the welcome HTML. */
function ks_fix_links( $html ) {
	return preg_replace_callback(
		'/href="(\/[^"\/][^"]*)"/',
		function ( $m ) {
			return 'href="' . esc_url( home_url( $m[1] ) ) . '"';
		},
		(string) $html
	);
}

/** "value|label" pairs for the box score. */
function ks_stats() {
	$out = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$raw = trim( (string) ks_opt( 'ks_stat_' . $i ) );
		if ( '' === $raw ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $raw, 2 ) );
		$out[] = array( 'value' => $parts[0], 'label' => isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

/** "title|text" lines for the values row. */
function ks_values() {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) ks_opt( 'ks_values' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( 'title' => $parts[0], 'text' => isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

function ks_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'ks_panel', array( 'title' => __( 'Kite Snow Theme Options', 'kite-snow' ), 'priority' => 20 ) );

	$sections = array(
		'ks_hero'   => __( 'Home: Hero', 'kite-snow' ),
		'ks_stats'  => __( 'Home: Box Score', 'kite-snow' ),
		'ks_home'   => __( 'Home: Welcome, Values, Closing', 'kite-snow' ),
		'ks_footer' => __( 'Footer', 'kite-snow' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'ks_panel' ) );
	}

	foreach ( ks_fields() as $key => $f ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $f[0],
				'sanitize_callback' => ( 'url' === $f[2] ) ? 'ks_sanitize_url' : 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $f[1],
				'section' => $f[3],
				'type'    => ( 'url' === $f[2] ) ? 'text' : $f[2],
			)
		);
	}

	// Hero photo, shown inside the kite-shaped frame.
	$wp_customize->add_setting( 'ks_hero_photo', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'ks_hero_photo',
			array(
				'label'       => __( 'Hero photo (your headshot)', 'kite-snow' ),
				'description' => __( 'A portrait crop works best, at least 800px tall. It is cut into the kite shape. Leave empty to show the kite mark.', 'kite-snow' ),
				'section'     => 'ks_hero',
			)
		)
	);
}
add_action( 'customize_register', 'ks_customize_register' );

/** Accept site-relative links (/about-me/) as well as full URLs. */
function ks_sanitize_url( $value ) {
	$value = trim( (string) $value );
	if ( 0 === strpos( $value, '/' ) ) {
		return sanitize_text_field( $value );
	}
	return esc_url_raw( $value );
}
