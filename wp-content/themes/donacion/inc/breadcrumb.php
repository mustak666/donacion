
<?php

function donacion_breadcrumb() {
    global $post;
    $breadcrumb_class = '';
    $breadcrumb_show = 1;

    if ( is_front_page() && is_home() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Home', 'donacion'));
        $breadcrumb_class = 'home_front_page';
    }
     elseif ( is_front_page() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Home', 'donacion'));
        $breadcrumb_show = 0;
    }
     elseif ( is_home() ) {
        if ( get_option('page_for_posts') ) {
            $title = get_the_title( get_option('page_for_posts') );
        }
    }
     elseif ( is_single() && 'post' == get_post_type() ) {
        $title = get_the_title();
    }
        elseif ( is_single() && 'product' == get_post_type() ) {
        $title = get_theme_mod('breadcrumb_product_details', __('Shop', 'donacion'));
    }
     elseif ( is_single() && 'courses' == get_post_type() ) {
        $title = esc_html__('Course Details', 'donacion');
    }
     elseif ( is_search() ) {
        $title = esc_html__('Search Results for : ', 'donacion') . get_search_query();
    }
     elseif ( is_404() ) {
        $title = esc_html__('Page not Found', 'donacion');
    }
     elseif ( is_archive() ) {
        $title = get_the_archive_title();
    }
     else {
        $title = get_the_title();
    }
    // breadcrumb controler 

    $breadcrumb_bg_globar = get_theme_mod('breadcrumb_bg', get_template_directory_uri() . '/assets/img/bg/breadcrumb_bg_4.jpg');
    $breadcrumb_switch = get_theme_mod('breadcrumb_switch', true);
    $breadcrumb_menu_switch_by_page = function_exists('tpmeta_field')? tpmeta_field('breadcrumb_menu_switch_by_page') : '';
    $breadcrumb_bg_page = function_exists('tpmeta_image_field')? tpmeta_image_field('breadcrumb_bg_page') : '';
   ?>
        <!--breadcrumb area start-->
        <?php if( $breadcrumb_switch === true ):?>
            <section class="breadcrumb_area breadcrumb_overlay" data-background="<?php echo (!empty($breadcrumb_bg_globar) && !empty($breadcrumb_bg_page)) ? esc_url($breadcrumb_bg_page['url']) : esc_url($breadcrumb_bg_globar);?>">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb_section">
                            <?php if(function_exists('bcn_display') && !empty($breadcrumb_menu_switch_by_page == 'on') ): ?>
                                <div class="breadcrumb-list volunteer_breadcrumb">
                                    <?php bcn_display();?>
                                </div>
                            <?php endif;?>
                                <div class="breadcrumb_title">
                                    <h2><?php echo wp_kses_post($title);?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif;?>
        <!--breadcrumb area end-->

    <?php
}

