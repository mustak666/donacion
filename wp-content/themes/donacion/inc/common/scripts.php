<?php

function donacion_add_theme_scripts() {
    // CSS ফাইল লোড (theme এর css ফোল্ডার থেকে)
    wp_enqueue_style('harry_fonts', donacion_fonts_url(), array(), '1.0.0','all');
    wp_enqueue_style('style', get_stylesheet_uri(), array(), '1.0.0', 'all');
    wp_enqueue_style('unit-test', get_template_directory_uri() .'/assets/css/unit-test.css', array(), '1.0','all');
    wp_enqueue_style('animate', get_template_directory_uri() .'/assets/css/animate.min.css', array(), '1.0.0','all');
    wp_enqueue_style('bootstrap', get_template_directory_uri() .'/assets/css/bootstrap.min.css', array(), '1.0.0','all');
    wp_enqueue_style('datepicker', get_template_directory_uri() .'/assets/css/datepicker.min.css', array(), '1.0.0','all');
    wp_enqueue_style('flaticon', get_template_directory_uri() .'/assets/css/flaticon.css', array(), '1.0.0','all');
    wp_enqueue_style('fontawesome', get_template_directory_uri() .'/assets/css/fontawesome-all.min.css', array(), '1.0.0','all');
    wp_enqueue_style('icofont', get_template_directory_uri() .'/assets/css/icofont.min.css', array(), '1.0.0','all');
    wp_enqueue_style('magnific-popup', get_template_directory_uri() .'/assets/css/magnific-popup.css', array(), '1.0.0','all');
    wp_enqueue_style('meanmenu', get_template_directory_uri() .'/assets/css/meanmenu.css', array(), '1.0.0','all');
    wp_enqueue_style('nice-select', get_template_directory_uri() .'/assets/css/nice-select.css', array(), '1.0.0','all');
    wp_enqueue_style('owl-carousel', get_template_directory_uri() .'/assets/css/owl.carousel.min.css', array(), '1.0.0','all');
    wp_enqueue_style('owl-default', get_template_directory_uri() .'/assets/css/owl.default.min.css', array(), '1.0.0','all');
    wp_enqueue_style('slick', get_template_directory_uri() .'/assets/css/slick.css', array(), '1.0.0','all');
    wp_enqueue_style('swiper-bundle', get_template_directory_uri() .'/assets/css/swiper-bundle.css', array(), '1.0.0','all');
    wp_enqueue_style('main', get_template_directory_uri() .'/assets/css/main.css', array(), '1.0.0','all');


    // JS ফাইল লোড (theme এর js ফোল্ডার থেকে)
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('datepicker', get_template_directory_uri() . '/assets/js/datepicker.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('isotope', get_template_directory_uri() . '/assets/js/isotope.pkgd.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('countdown', get_template_directory_uri() . '/assets/js/jquery.countdown.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('meanmenu', get_template_directory_uri() . '/assets/js/jquery.meanmenu.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('imagesloaded', get_template_directory_uri() . '/assets/js/jquery.imagesloaded.pkgd.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('nice-select', get_template_directory_uri() . '/assets/js/jquery.nice-select.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('scrollUp', get_template_directory_uri() . '/assets/js/jquery.scrollUp.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('parallex', get_template_directory_uri() . '/assets/js/parallex.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/slick.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('swiper-bundle', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('wow', get_template_directory_uri() . '/assets/js/wow.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('back-to-top', get_template_directory_uri() . '/assets/js/back-to-top.min.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);

    
    if (is_singular() && comments_open() && get_option( 'thread_comments')){
        wp_enqueue_script('comment-reply');
    }
  
}
add_action('wp_enqueue_scripts', 'donacion_add_theme_scripts');

function donacion_fonts_url(){
    $font_url = '';

    if('off' !== _x('on','Google font: on or off','donacion')){
        $font_url = 'https://fonts.googleapis.com/css2?'.urlencode('family=Caveat:wght@400;500&family=Roboto:wght@100;200;300;400;500;700;900&display=swap');
    }
    return $font_url;
}

