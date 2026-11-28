<?php
/**
 * Kite Snow theme functions.
 *
 * @package kite-snow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KS_VERSION', '1.0.0' );

/* -------------------------------------------------------------------------
 * 1. Setup
 * ---------------------------------------------------------------------- */
function ks_setup() {
	load_theme_textdomain( 'kite-snow', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	// The name logo goes in the header: Appearance > Customize > Site Identity.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 384,
			'width'       => 1674,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// One menu location. The project requires one custom menu in a fixed order.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu (Home | About Me | Resume | Gallery | Blog)', 'kite-snow' ),
		)
	);

	add_image_size( 'ks-card', 900, 600, true );

	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 1080;
	}
}
add_action( 'after_setup_theme', 'ks_setup' );

/* -------------------------------------------------------------------------
 * 2. Assets
 * ---------------------------------------------------------------------- */
function ks_assets() {
	wp_enqueue_style(
		'ks-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,500..900&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'ks-style', get_stylesheet_uri(), array( 'ks-fonts' ), KS_VERSION );
	wp_enqueue_script( 'ks-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), KS_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ks_assets' );

/** `no-js` until theme.js swaps it, so reveal styles never hide content for good. */
function ks_body_classes( $classes ) {
	$classes[] = 'no-js';
	if ( is_page() ) {
		$classes[] = 'ks-page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'ks_body_classes' );

/** Theme image URL. */
function ks_img( $name ) {
	return get_template_directory_uri() . '/assets/img/' . $name;
}

/** Browser-tab icon until one is set under Customize > Site Identity. */
function ks_site_icon_fallback() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url( ks_img( 'site-icon.png' ) ) );
	}
}
add_action( 'wp_head', 'ks_site_icon_fallback' );

/* -------------------------------------------------------------------------
 * 3. Widget areas: footer columns only. No blog sidebar.
 * ---------------------------------------------------------------------- */
function ks_widgets() {
	$common = array(
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer: Social (put the Social Icons widget here)', 'kite-snow' ),
				'id'          => 'footer-social',
				'description' => __( 'Left footer column, under the logo. Add the "Social Icons" widget or block from the WPZOOM Social Icons plugin.', 'kite-snow' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer: Column 2', 'kite-snow' ),
				'id'          => 'footer-2',
				'description' => __( 'Middle footer column. A Navigation Menu widget titled "Explore" fits here.', 'kite-snow' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Footer: Column 3', 'kite-snow' ),
				'id'          => 'footer-3',
				'description' => __( 'Right footer column. A Text widget with how to reach you fits here.', 'kite-snow' ),
			)
		)
	);
}
add_action( 'widgets_init', 'ks_widgets' );

/**
 * Remove the widgets the project brief calls clutter on a personal site
 * (Recent Comments, Archives, Meta, Calendar, Tag Cloud, RSS), so they cannot
 * be added back by accident. Search, Recent Posts and Categories stay
 * registered because block themes and plugins sometimes depend on them, but
 * this theme never displays them.
 */
function ks_unregister_default_widgets() {
	$noise = array( 'WP_Widget_Recent_Comments', 'WP_Widget_Archives', 'WP_Widget_Meta', 'WP_Widget_Calendar', 'WP_Widget_Tag_Cloud', 'WP_Widget_RSS' );
	foreach ( $noise as $widget ) {
		if ( class_exists( $widget ) ) {
			unregister_widget( $widget );
		}
	}
}
add_action( 'widgets_init', 'ks_unregister_default_widgets', 11 );

/* -------------------------------------------------------------------------
 * 4. Navigation helpers
 * ---------------------------------------------------------------------- */

/**
 * Permalink of a published page, found by title; home URL if it does not exist yet.
 *
 * @param string $title Page title.
 * @return string
 */
function ks_page_url( $title ) {
	$id = ks_page_id( $title );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/**
 * ID of a published page by exact title, or 0.
 *
 * @param string $title Page title.
 * @return int
 */
function ks_page_id( $title ) {
	$found = get_posts(
		array(
			'post_type'              => 'page',
			'title'                  => $title,
			'post_status'            => 'publish',
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	return $found ? (int) $found[0] : 0;
}

/** Shown only until the real custom menu is assigned: the five pages, in order. */
function ks_menu_fallback() {
	echo '<ul id="ks-primary-menu">';
	foreach ( array( 'Home', 'About Me', 'Resume', 'Gallery', 'Blog' ) as $title ) {
		$url = ( 'Home' === $title ) ? home_url( '/' ) : ks_page_url( $title );
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $title ) );
	}
	echo '</ul>';
}

/* -------------------------------------------------------------------------
 * 5. Customizer
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/customizer.php';

/* -------------------------------------------------------------------------
 * 6. Comments: one renderer, with an "Author" badge on Kite's own replies
 * ---------------------------------------------------------------------- */
function ks_comment( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	$by_author = false;
	$post      = get_post( $comment->comment_post_ID );
	if ( $post && (int) $comment->user_id === (int) $post->post_author && (int) $comment->user_id > 0 ) {
		$by_author = true;
	}
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'ks-comment' ); ?>>
		<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
			<footer class="comment-meta">
				<?php echo get_avatar( $comment, 44 ); ?>
				<div>
					<b class="fn"><?php echo get_comment_author_link( $comment ); ?></b>
					<?php if ( $by_author ) : ?>
						<span class="ks-author-badge"><?php esc_html_e( 'Author', 'kite-snow' ); ?></span>
					<?php endif; ?>
					<div class="comment-metadata"><?php echo esc_html( get_comment_date( '', $comment ) ); ?></div>
				</div>
			</footer>

			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting approval.', 'kite-snow' ); ?></p>
			<?php endif; ?>

			<div class="comment-content"><?php comment_text(); ?></div>

			<div class="reply">
				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'add_below' => 'div-comment',
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
						)
					)
				);
				?>
			</div>
		</article>
	<?php
	// wp_list_comments() prints the closing tag.
}

/* -------------------------------------------------------------------------
 * 7. Small things
 * ---------------------------------------------------------------------- */
function ks_excerpt_length() {
	return 34;
}
add_filter( 'excerpt_length', 'ks_excerpt_length' );

function ks_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'ks_excerpt_more' );

/**
 * Reading time for the post header.
 *
 * @param string $content Post content.
 * @return string
 */
function ks_reading_time( $content ) {
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %s: minutes */
	return sprintf( _n( '%s min read', '%s min read', $minutes, 'kite-snow' ), number_format_i18n( $minutes ) );
}
