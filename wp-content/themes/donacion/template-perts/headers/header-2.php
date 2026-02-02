<?php

    // header BTN 
    $donasion_header_btn_text = get_theme_mod('donasion_header_btn_text',esc_html__('Make Donation','donacion'));
    $donasion_header_btn_url = get_theme_mod('donasion_header_btn_url','#');

    // header right switch 
    $header_right_switch = get_theme_mod('header_right_switch',false);
    $header_bar_show_xl = get_theme_mod('header_bar_show_xl',false);
    $header_right_column = ($header_right_switch === false && !empty($header_bar_show_xl) === false) ? 'col-xxl-10 col-xl-10 col-lg-10 d-none d-lg-block'  : 'col-xxl-7 col-xl-6 col-lg-8 d-none d-lg-block' ;
    $header_menu_position = ($header_right_switch === false && !empty($header_bar_show_xl) === false) ? 'text-end'  : 'text-center' ;
    $enable_bar = ($header_right_switch === false && !empty($header_bar_show_xl) === true) ? '' : 'd-xl-none';

    // colors setting 
    $header_bg = function_exists('tpmeta_field')? tpmeta_field('header_bg') : '';
    // header resize
    $header_resize = get_theme_mod('header_resize',100);
?>    
        
        

        <!-- Header One Start-->
        <header class="header-area header-transparent" style="background-color:<?php echo (!empty($header_bg)) ? esc_attr($header_bg) : NULL;?> ; width:<?php echo (!empty($header_resize)) ? $header_resize .'%': NULL ;?>">
            <div id="sticky-header" class="header_menu_area res_padd">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-6">
                            <div class="logo">
                                <?php header_logo();?>
                            </div>
                        </div>
                        <div class="<?php echo esc_attr($header_right_column);?>">
                            <div class="main-menu theme-1 <?php echo esc_attr($header_menu_position);?>">
                                <nav id="mobile-menu">
                                    <?php header_menu();?>
                                </nav>
                            </div>
                        </div>
                        <?php if(!empty($header_right_switch)):?>
                            <div class="col-xxl-3 col-xl-4 col-lg-2 col-md-6 col-6">
                                <div class="header-right d-flex align-items-center justify-content-end">
                                    <div class="header-icon d-inline-block">
                                        <a class="nav-search search-trigger" href="javascript:void(0)"><i class="fal fa-search"></i></a>
                                    </div>
                                    <?php if(!empty($donasion_header_btn_text)):?>
                                        <div class="header-sing d-inline-block ml-20 d-none d-xl-block">
                                            <a class="g_btn hbtn_1 to_right1 rad-30" href="<?php echo esc_url($donasion_header_btn_url);?>"><?php echo esc_html($donasion_header_btn_text);?><span></span></a>
                                        </div>
                                    <?php endif;?>
                                    <div class="hamburger-menu menu-bar info-bar d-inline-block ml-20">
                                        <button class="hamburger-btn open-mobile-menu"><i class="fal fa-bars"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php else :?>
                            <div class="col-xxl-3 col-xl-4 col-lg-2 col-md-6 col-6 <?php echo esc_attr($enable_bar);?>">
                                <div class="header-right d-flex align-items-center justify-content-end">
                                    <div class="hamburger-menu menu-bar info-bar d-inline-block ml-20">
                                        <button class="hamburger-btn open-mobile-menu"><i class="fal fa-bars"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header One End-->

<?php get_template_part('template-perts/headers/offcanvas');?>
<?php get_template_part('template-perts/headers/search');?>