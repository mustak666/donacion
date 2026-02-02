<?php
/**
    * Essential theme supports
**/
function donacion_theme_suppots(){
    /** Automatic feed links **/
    add_theme_support( 'automatic-feed-links' );

    /** Document title **/
    add_theme_support( 'title-tag' );

    /** Featured image **/
    add_theme_support( 'post-thumbnails' );

    /** HTML5 markup support **/
    add_theme_support( 'html5', array( 
        'comment-list', 
        'comment-form', 
        'search-form', 
        'gallery', 
        'caption' 
    ) );

    /** Live widget refresh **/
    add_theme_support( 'customize-selective-refresh-widgets' );

    /** Post formats **/
    add_theme_support( 'post-formats', array(
        'image','gallery','video','audio','quote'
    ));

    /** Disable widget block editor (Classic widgets) **/
    remove_theme_support( 'widgets-block-editor' );

    /** Gutenberg recommended supports **/
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );

    /** Custom logo **/
    add_theme_support( 'custom-logo', array(
        'height'      => 200,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    /** Custom header **/
    add_theme_support( 'custom-header', array(
        'width'       => 1600,
        'height'      => 500,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    /** Background support **/
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ));

    /** Editor style load (Block + Classic) **/
    add_editor_style( 'assets/css/main.css' );
    remove_theme_support( 'widgets-block-editor' );
    
    register_nav_menus( array(
        'main_menu' => __( 'Main Menu', 'donacion' ),
        'footer_menu' => __( 'Footer Menu', 'donacion' ),
    ) );


}
add_action( 'after_setup_theme','donacion_theme_suppots' );


// Enque file 
include_once('inc/common/scripts.php');

include_once('inc/breadcrumb.php');

// Nav Walker file 
include_once('inc/common/nav-walker-menu.php');

// Template Function
include_once('inc/template-functions.php');

// kirki file 
if ( class_exists( 'Kirki' ) ) {
    include_once('inc/donacion-kirki.php');
}

// metafield file 
if(function_exists('tpmeta_field')){
	include_once('inc/donacion-metafield.php');
}

function donacion_sidebar_widget(){
	register_sidebar( array(
		'name'          => __( 'Campaign Sidebar', 'donacion' ),
		'id'            => 'campaign_sidebar',
		'description'   => __( 'Widgets in this area will be shown on Campaign', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="sidebar_widget has_border mb-40 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="sidebar_title"><h4 class="widget_title_text has_border">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'donacion' ),
		'id'            => 'blog_sidebar',
		'description'   => __( 'Widgets in this area will be shown on Blog', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="sidebar_widget has_border mb-40 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="sidebar_title"><h4 class="sidebar_title_text has_border"><span class="theme-1">//</span>',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 1 Widget 01', 'donacion' ),
		'id'            => 'footer_1_widget_01',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget footer_about mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-25"><h4 class="footer_title footer_title_2">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 1 Widget 02', 'donacion' ),
		'id'            => 'footer_1_widget_02',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget pl_15 %2$s"><div class="footer_links footer_links_2 mb-50">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-25"><h4 class="footer_title footer_title_2">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 1 Widget 03', 'donacion' ),
		'id'            => 'footer_1_widget_03',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget pl_25 mb-50 %2$s"><div class="footer_links footer_links_2">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-25"><h4 class="footer_title footer_title_2">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 1 Widget 04', 'donacion' ),
		'id'            => 'footer_1_widget_04',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget footer_news mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-25"><h4 class="footer_title footer_title_2">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 2 Widget 01', 'donacion' ),
		'id'            => 'footer_2_widget_01',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 2 Widget 02', 'donacion' ),
		'id'            => 'footer_2_widget_02',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 pl_37 %2$s"><div class="footer_links theme-1">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 2 Widget 03', 'donacion' ),
		'id'            => 'footer_2_widget_03',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 pl_37 %2$s"><div class="footer_links theme-1">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 2 Widget 04', 'donacion' ),
		'id'            => 'footer_2_widget_04',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget footer_news mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );


	register_sidebar( array(
		'name'          => __( 'Footer 3 Widget 01', 'donacion' ),
		'id'            => 'footer_3_widget_01',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 3 Widget 02', 'donacion' ),
		'id'            => 'footer_3_widget_02',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 pl_37 %2$s"><div class="footer_links w_half theme-1">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 3 Widget 03', 'donacion' ),
		'id'            => 'footer_3_widget_03',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget mb-50 pl_17 %2$s"><div class="footer_links w_half theme-1">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer 3 Widget 04', 'donacion' ),
		'id'            => 'footer_3_widget_04',
		'description'   => __( 'Widgets in this area will be shown on footer', 'donacion' ),
		'before_widget' => '<div id="%1$s" class="footer_widget footer_news mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="footer_widget_title mb-30"><h4 class="footer_title">',
		'after_title'   => '</h4></div>',
	) );
}
add_action( 'widgets_init', 'donacion_sidebar_widget' );


// custom kses post 
function donacian_kses_post( $custom_kses_post = '' ) {

	$donacian_html_allow = [

		// ✅ Full SVG support
		'svg' => [
			'class'             => [],
			'xmlns'             => [],
			'xmlns:xlink'       => [],
			'version'           => [],
			'id'                => [],
			'x'                 => [],
			'y'                 => [],
			'width'             => [],
			'height'            => [],
			'viewbox'           => [],
			'fill'              => [],
			'stroke'            => [],
			'stroke-width'      => [],
			'stroke-linecap'    => [],
			'stroke-linejoin'   => [],
			'aria-hidden'       => [],
			'focusable'         => [],
			'role'              => [],
			'preserveaspectratio' => [],
		],
		'g' => [
			'fill'   => [],
			'stroke' => [],
			'class'  => [],
			'id'     => [],
			'style'  => [],
		],
		'path' => [
			'd'              => [],
			'fill'           => [],
			'stroke'         => [],
			'stroke-width'   => [],
			'stroke-linecap' => [],
			'stroke-linejoin'=> [],
			'class'          => [],
			'id'             => [],
			'style'          => [],
		],
		'circle' => [
			'cx'     => [],
			'cy'     => [],
			'r'      => [],
			'fill'   => [],
			'stroke' => [],
			'class'  => [],
		],
		'rect' => [
			'x'      => [],
			'y'      => [],
			'width'  => [],
			'height' => [],
			'rx'     => [],
			'ry'     => [],
			'fill'   => [],
			'class'  => [],
		],
		'polygon' => [
			'points' => [],
			'fill'   => [],
			'class'  => [],
		],
		'polyline' => [
			'points' => [],
			'fill'   => [],
			'class'  => [],
		],
		'line' => [
			'x1'     => [],
			'y1'     => [],
			'x2'     => [],
			'y2'     => [],
			'stroke' => [],
			'class'  => [],
		],
		'title' => [],
		'defs'  => [],
		'use'   => [
			'xlink:href' => [],
		],

		// ✅ Links and Text
		'a' => [
			'href'   => [],
			'target' => [],
			'class'  => [],
			'title'  => [],
		],
		'p' => [ 'class' => [], 'id' => [], 'style' => [] ],
		'div' => [ 'class' => [], 'id' => [], 'style' => [] ],
		'span' => [
			'class' => [], // ✅ for flaticon & fontawesome spans
			'id'    => [],
			'style' => [],
		],
		'i' => [
			'class'       => [], // ✅ fa, fab, flaticon-*, etc.
			'id'          => [],
			'style'       => [],
			'title'       => [],
			'aria-hidden' => [],
		],
		'strong' => [],
		'b'       => [],
		'em'      => [],
		'br'      => [],
		'ul'      => [ 'class' => [] ],
		'ol'      => [ 'class' => [] ],
		'li'      => [ 'class' => [] ],
		'img'     => [
			'src'       => [],
			'alt'       => [],
			'title'     => [],
			'width'     => [],
			'height'    => [],
			'class'     => [],
			'loading'   => [],
			'decoding'  => [],
		],
		'blockquote' => [ 'cite' => [] ],
		'q'          => [ 'cite' => [] ],
		'cite'       => [],
		'hr'         => [],
		'address'    => [ 'class' => [] ],
	];

	return wp_kses( $custom_kses_post, $donacian_html_allow );
}

function donacion_block_features_init() {

    /* ------------------------------------
     * 1. Register Custom Block Style
     * ------------------------------------ */
    register_block_style(
        'core/paragraph',
        array(
            'name'  => 'donacion-highlight',
            'label' => __( 'Highlighted Text', '' ),
            'inline_style' => '.is-style-donacion-highlight { background:#ffef9f;padding:4px;border-radius:4px; }'
        )
    );

    /* ------------------------------------
     * 2. Register Block Pattern
     * ------------------------------------ */
    register_block_pattern(
        'donacion/cta-box',
        array(
            'title'       => __( 'CTA Box', 'donacion' ),
            'description' => __( 'Call-to-Action block section.', 'donacion' ),
            'content'     => '
                <div class="cta-box" style="padding:35px;background:#222;color:#fff;text-align:center;border-radius:6px;">
                    <h2>🔥 Join Our Newsletter</h2>
                    <p>Get updates, premium articles & tips.</p>
                    <a style="background:#ff6464;color:#fff;padding:10px 22px;border-radius:4px;display:inline-block;margin-top:8px;" href="#">Subscribe Now</a>
                </div>
            ',
        )
    );
}
add_action( 'init', 'donacion_block_features_init' );
// / This code filters the Archive widget to include the post count inside the link /
add_filter( 'get_archives_link', 'donacion_archive_count_span' );
function donacion_archive_count_span( $links ) {
    $links = str_replace('</a>&nbsp;(', '<span > (', $links);
    $links = str_replace(')', ')</span></a> ', $links);
    return $links;
}


// / This code filters the Category widget to include the post count inside the link /
add_filter('wp_list_categories', 'donacion_cat_count_span');
function donacion_cat_count_span($links) {
  $links = str_replace('</a> (', '<span> (', $links);
  $links = str_replace(')', ')</span></a>', $links);
  return $links;
}
