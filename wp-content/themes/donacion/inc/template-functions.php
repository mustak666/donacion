<?php


// headers 
function donacion_header(){
    $header_items_page = (function_exists('tpmeta_field')) ? tpmeta_field('header_items_page') : NULL;
    $header_select_global = (!empty('header_select_global')) ? get_theme_mod('header_select_global','header_gb_1') : NULL;

    if($header_items_page == 'header_1' && !empty($header_items_page)){
        get_template_part('template-perts/headers/header-1');
    }
    elseif($header_items_page == 'header_2' && !empty($header_items_page)){
        get_template_part('template-perts/headers/header-2');
    }
    elseif($header_items_page == 'header_3' && !empty($header_items_page)){
        get_template_part('template-perts/headers/header-3');
    }
    else{
        if($header_select_global == 'header_gb_3'){
            get_template_part('template-perts/headers/header-3');
        }
        elseif($header_select_global == 'header_gb_2'){
            get_template_part('template-perts/headers/header-2');
        }
        else{
            get_template_part('template-perts/headers/header-1');
        }
    }
   
}

// donacino footer 
function donacion_footer(){
    $header_items_page = (function_exists('tpmeta_field')) ? tpmeta_field('footer_items_page') : NULL;
    $footer_select_global = (!empty('footer_select_global')) ? get_theme_mod('footer_select_global','footer_1') : NULL;

    if( $header_items_page === 'footer_1' && !empty($header_items_page)){
        get_template_part('template-perts/footers/footer-1');
    }
    elseif( $header_items_page === 'footer_2' && !empty($header_items_page)){
        get_template_part('template-perts/footers/footer-2');
    }
    elseif( $header_items_page === 'footer_3' && !empty($header_items_page)){
        get_template_part('template-perts/footers/footer-3');
    }else{
        if( $footer_select_global === 'footer_gb_3' ){
            get_template_part('template-perts/footers/footer-3');
        }
        elseif( $footer_select_global === 'footer_gb_2' ){
            get_template_part('template-perts/footers/footer-2');
        }
        else{
            get_template_part('template-perts/footers/footer-1');
        }
    }
}

// social 
function donacion_social(){
    $facbook_url = get_theme_mod('facbook_url',__('#','donacion'));
    $google_url = get_theme_mod('google_url',__('#','donacion'));
    $twitter_url = get_theme_mod('twitter_url',__('#','donacion'));
    $pinterest_url = get_theme_mod('pinterest_url',__('#','donacion'));
    $instragram_url = get_theme_mod('instragram_url',__('#','donacion'));
    $linkedin_url = get_theme_mod('linkedin_url',__('#','donacion'));
    $youtube_url = get_theme_mod('youtube_url',__('#','donacion'));
    ?>

    <?php if(!empty($facbook_url)):?>
    <a href="<?php echo esc_url($facbook_url);?>" class="facebook"><i class="fab fa-facebook-f"></i></a>
    <?php endif;?>

    <?php if(!empty($google_url)):?>
    <a href="<?php echo esc_url($google_url);?>" class="google"><i class="fab fa-google-plus-g"></i></a>
    <?php endif;?>

    <?php if(!empty($pinterest_url)):?>
    <a href="<?php echo esc_url($pinterest_url);?>" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
    <?php endif;?>

    <?php if(!empty($twitter_url)):?>
    <a href="<?php echo esc_url($twitter_url);?>" class="pinterest"><i class="fab fa-pinterest-p"></i></a>
    <?php endif;?>

    <?php if(!empty($instragram_url)):?>
    <a href="<?php echo esc_url($instragram_url);?>" target="_blank" class="twitter"><i class="fab fa-twitter"></i></a>
    <?php endif;?>

    <?php if(!empty($linkedin_url)):?>
    <a href="<?php echo esc_url($linkedin_url);?>" target="_blank" class="instagram"><i class="fab fa-instagram"></i></a>
    <?php endif;?>

    <?php if(!empty($youtube_url)):?>
    <a href="<?php echo esc_url($youtube_url);?>" target="_blank" class="linkedin"><i class="fab fa-linkedin"></i></a>
    <?php endif;?>
    
    <?php
}
 
// offcanvas social 
function donacion_offcanvas_social(){
    $off_facbook_url = get_theme_mod('off_facbook_url',__('#','donacion'));
    $off_google_url = get_theme_mod('off_google_url',__('#','donacion'));
    $off_twitter_url = get_theme_mod('off_twitter_url',__('#','donacion'));
    $off_pinterest_url = get_theme_mod('off_pinterest_url',__('#','donacion'));
    $off_instragram_url = get_theme_mod('off_instragram_url',__('#','donacion'));
    $off_linkedin_url = get_theme_mod('off_linkedin_url',__('#','donacion'));
    $off_youtube_url = get_theme_mod('off_youtube_url',__('#','donacion'));
    $active = 'active';
   ?>

    <?php if(!empty($off_facbook_url)):?>
    <a href="<?php echo esc_url($off_facbook_url);?>" class="facebook <?php echo esc_attr($active);?>"><i class="fab fa-facebook-f"></i></a>
    <?php endif;?>

    <?php if(!empty($off_google_url)):?>
    <a href="<?php echo esc_url($off_google_url);?>" class="google <?php echo esc_attr($active);?>"><i class="fab fa-google-plus-g"></i></a>
    <?php endif;?>

    <?php if(!empty($off_pinterest_url)):?>
    <a href="<?php echo esc_url($off_pinterest_url);?>" target="_blank" class="facebook <?php echo esc_attr($active);?>"><i class="fab fa-facebook-f"></i></a>
    <?php endif;?>

    <?php if(!empty($off_twitter_url)):?>
    <a href="<?php echo esc_url($off_twitter_url);?>" class="pinterest <?php echo esc_attr($active);?>"><i class="fab fa-pinterest-p"></i></a>
    <?php endif;?>

    <?php if(!empty($off_instragram_url)):?>
    <a href="<?php echo esc_url($off_instragram_url);?>" target="_blank" class="twitter <?php echo esc_attr($active);?>"><i class="fab fa-twitter"></i></a>
    <?php endif;?>

    <?php if(!empty($off_linkedin_url)):?>
    <a href="<?php echo esc_url($off_linkedin_url);?>" target="_blank" class="instagram <?php echo esc_attr($active);?>"><i class="fab fa-instagram"></i></a>
    <?php endif;?>

    <?php if(!empty($off_youtube_url)):?>
    <a href="<?php echo esc_url($off_youtube_url);?>" target="_blank" class="linkedin <?php echo esc_attr($active);?>"><i class="fab fa-linkedin"></i></a>
    <?php endif;?>
    <?php
}

// header logo main 
function header_logo(){
    $header_logo = get_theme_mod('header_logo_main', get_template_directory_uri() . '/assets/img/logo/logo.png');
    ?>
        <?php if(!empty($header_logo)):?>
            <a href="<?php echo esc_url(home_url('/') );?>">
                <img src="<?php echo esc_url($header_logo);?>" alt="<?php echo esc_attr(get_bloginfo('name'));?>">
            </a>
        <?php endif;?>
    <?php
}

// header logo main 
function header_logo_vartical(){
    $header_logo_vartical = get_theme_mod('header_logo_vartical', get_template_directory_uri() . '/assets/img/logo/logo-vertical.png');
    ?>
        <?php if(!empty($header_logo_vartical)):?>
            <a href="<?php echo esc_url(home_url('/') );?>">
                <img src="<?php echo esc_url($header_logo_vartical);?>" alt="<?php echo esc_attr(get_bloginfo('name'));?>">
            </a>
        <?php endif;?>
    <?php
}

// header offcanvas logo 
function header_offcanvas_logo(){
    $header_offcanvas_logo = get_theme_mod('header_offcanvas_logo', get_template_directory_uri() . '/assets/img/logo/logo.png');
    ?>
        <?php if(!empty($header_offcanvas_logo)):?>
            <a href="<?php echo esc_url(home_url('/') );?>">
                <img src="<?php echo esc_url($header_offcanvas_logo);?>" alt="<?php echo esc_attr(get_bloginfo('name'));?>">
            </a>
        <?php endif;?>
    <?php
}

// header menu  
function header_menu(){
    wp_nav_menu(
        array(
            'theme_location' => 'main_menu',
            'menu_class' => '',
            'menu_id'=> '',
            'container' => false,
            'fallback_cb'=> 'Donacion_Walker_Nav_Menu::fallback',
            'walker' => new Donacion_Walker_Nav_Menu,
        )     
    );
}

// donacion_pagination 
function donacion_blog_pagination(){
    $pages = paginate_links( array( 
        'type' => 'array',
        'prev_text'    => __('<i class="fal fa-chevron-double-left"></i></i>','donacion'),
        'next_text'    => __('<i class="fal fa-chevron-double-right"></i>','donacion'),
    ) );
        if( $pages ) {
        echo '<ul>';
        foreach ( $pages as $page ) {
            echo "<li>$page</li>";
        }
        echo '</ul>';
    }
}

function donacion_tags(){
    $tags = get_the_tags();
    ?>
    <?php if(!empty($tags)):?>
        <div class="details_tag">
            <h5 class="details_title mb-25"><?php echo esc_html__('Releted Tags','donacion')?></h5>
        <div class="tagcloud tagcloud-sm">
            <?php foreach($tags as $tag):?>
            <a href="<?php echo esc_url(get_tag_link($tag->term_id));?>"><?php echo esc_html($tag->name);?></a>
            <?php endforeach;?>
        </div>
        </div>
    <?php endif;?>
    <?php
}

function donacion_social_shere(){
    $post_url   = urlencode( get_permalink() );
    $post_title = urlencode( get_the_title() );
    $post_img   = urlencode( get_the_post_thumbnail_url( get_the_ID(), 'full' ) );
    ?>
    <div class="details_social text-end">
        <h5 class="details_title mb-25"><?php echo esc_html__('Social Share','donacion');?></h5>
        <div class="social_share">
            <!-- Facebook -->
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($post_url); ?>" 
            class="facebook" target="_blank">
            <i class="fab fa-facebook-f"></i>
            </a>

            <!-- Twitter -->
            <a href="https://twitter.com/intent/tweet?url=<?php echo esc_url($post_url); ?>&text=<?php echo esc_html($post_title); ?>" 
            class="twitter" target="_blank">
            <i class="fab fa-twitter"></i>
            </a>

            <!-- WhatsApp -->
            <a href="https://api.whatsapp.com/send?text=<?php echo esc_html($post_title); ?>%20<?php echo esc_url($post_url); ?>" 
            class="whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i>
            </a>

            <!-- LinkedIn -->
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_url($post_url); ?>" 
            class="linkedin" target="_blank">
            <i class="fab fa-linkedin-in"></i>
            </a>

            <!-- Pinterest -->
            <a href="https://pinterest.com/pin/create/button/?url=<?php echo esc_url($post_url); ?>&media=<?php echo esc_url($post_img); ?>&description=<?php echo esc_html($post_title); ?>" 
            class="pinterest" target="_blank">
            <i class="fab fa-pinterest-p"></i>
            </a>
        </div>
    </div>
    <?php
}

function footer_copyrights(){
    $copyright_text = get_theme_mod('footer_copyright',esc_html__( 'Copyright © 2021 All Rights Reserved by ThemePure', 'donacion' ));
    ?>
        <?php if(!empty($copyright_text)):?>
            <div class="footer_copyright_area">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-12 text-center">
                            <p><?php echo donacian_kses_post($copyright_text);?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;?>
    <?php
}




// Custom blog sidebar Search Form Filter
 function donacion_search_form($donacion_form) {
    $donacion_form = '
        <div class="search_widget_content">
            <form method="get" action="' . esc_url(home_url('/')) . '">
                <input type="text" name="s" placeholder="'.esc_attr__('Search your keyword...','donacion').'" value="' . get_search_query() .'">
                <button type="submit"><i class="fal fa-search"></i></button>
            </form>
        </div>
    ';
    return $donacion_form;
};

add_filter('get_search_form','donacion_search_form');