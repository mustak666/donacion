<?php
    // header Info 
    $donasion_header_email = get_theme_mod('donasion_header_email','admin@domain.com');
    $donasion_header_phone = get_theme_mod('donasion_header_phone','088889797697');
    $donasion_header_location = get_theme_mod('donasion_header_location','street 222, South Africa');

    // header BTN 
    $donasion_header_btn_text = get_theme_mod('donasion_header_btn_text','Make Donation');
    $donasion_header_btn_url = get_theme_mod('donasion_header_btn_url','#');

    // header top bar switch
    $switch_heder_top_bar = get_theme_mod('switch_heder_top_bar',true);

    // header right switch 
    $header_right_switch = get_theme_mod('header_right_switch',false);
    $header_bar_show_xl = get_theme_mod('header_bar_show_xl',false);
    $header_right_column = ($header_right_switch === false && !empty($header_bar_show_xl) === false) ? 'col-xxl-10 col-xl-10 col-lg-10 d-none d-lg-block'  : 'col-xxl-7 col-xl-7 col-lg-9 d-none d-lg-block' ;
    $header_menu_position = ($header_right_switch === false && !empty($header_bar_show_xl) === false) ? 'text-end'  : 'text-center' ;
    $enable_bar = ($header_right_switch === false && !empty($header_bar_show_xl) === true) ? '' : 'd-xl-none';

    // colors setting 
    $header_bg = function_exists('tpmeta_field')? tpmeta_field('header_bg') : '';
    // header resize
    $header_resize = get_theme_mod('header_resize',1478);
?>    
        
        
        <!-- Header One Start-->
        <header class="header-area" style="width:<?php echo (!empty($header_resize)) ? $header_resize.'%': NULL; ?>">
            <?php if($switch_heder_top_bar):?>
                <div class="header_top_area d-none d-lg-block">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xxl-9 col-xl-9 col-lg-8">
                                <div class="top_mailing">
                                    <?php if(!empty($donasion_header_email)):?>
                                        <a href="mailto:<?php echo esc_url($donasion_header_email);?>" class="theme-1"><i class="fal fa-envelope"></i><?php echo esc_html($donasion_header_email);?></a>
                                    <?php endif;?>
                                    <?php if(!empty($donasion_header_phone)):?>
                                        <a href="tel:<?php echo esc_url($donasion_header_phone);?>" class="theme-2"><i class="fal fa-phone"></i><?php echo esc_html($donasion_header_phone);?></a>
                                    <?php endif;?>
                                    <?php if(!empty($donasion_header_location)):?>
                                        <a href="<?php echo esc_url($donasion_header_location);?>" class="theme-3"><i class="fal fa-map-marker-alt"></i><?php echo esc_html($donasion_header_location);?></a>
                                    <?php endif;?>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-xl-3 col-lg-4 text-start text-md-end">
                                <div class="top_social">
                                    <?php donacion_social();?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;?>
            <div id="sticky-header" class="header_menu_area header_menu_area_2" style="background-color:<?php echo (!empty($header_bg)) ? esc_attr($header_bg) : NULL;?>">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-6">
                            <div class="logo">
                               <?php header_logo();?>
                            </div>
                        </div>
                        <div class="<?php echo esc_attr($header_right_column);?>">
                            <div class="main-menu menu_2 <?php echo esc_attr($header_menu_position);?>">
                                <nav id="mobile-menu">
                                    <?php header_menu();?>
                                </nav>
                            </div>
                        </div>
                            <?php if(!empty($header_right_switch)):?>
                                <div class="col-xxl-3 col-xl-3 col-lg-1 col-md-6 col-6">
                                    <div class="header-right d-flex align-items-center justify-content-end">
                                        <?php if(!empty($donasion_header_btn_text)):?>
                                            <div class="header-sing d-inline-block d-none d-xl-block">
                                                <a class="g_btn hbtn_1 to_right1 rad-30" href="<?php echo esc_url($donasion_header_btn_url);?>"><?php echo esc_html($donasion_header_btn_text);?><span></span></a>
                                            </div>
                                        <?php endif;?>
                                        <div class="hamburger-menu menu-bar info-bar d-inline-block ml-20">
                                            <button class="hamburger-btn open-mobile-menu"><i class="fal fa-bars"></i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="col-xxl-3 col-xl-3 col-lg-1 col-md-6 col-6 <?php echo esc_attr($enable_bar);?>">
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