    <?php

    
    // offcanvas info 
    $offcanvas_info_list = get_theme_mod('offcanvas_info_list');

    // offcanvas switch 
    $switch_offcanvas_logo = get_theme_mod('switch_offcanvas_logo',true);
    $switch_offcanvas_menu = get_theme_mod('switch_offcanvas_menu',true);
    $switch_offcanvas_form = get_theme_mod('switch_offcanvas_form',true);
    $switch_offcanvas_info = get_theme_mod('switch_offcanvas_info',true);
    $switch_offcanvas_social = get_theme_mod('switch_offcanvas_social',true);

    ?>

        <!-- Sidebar for Mobile -->
        <div class="fix d-lg-none">
            <div class="side-info">
                <?php if($switch_offcanvas_logo === true  && !empty($switch_offcanvas_logo)):?>
                    <div class="offset-widget offset-logo mb-30 pb-20">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <?php header_offcanvas_logo();?>
                            </div>
                            <div class="col-4 text-end"><button class="side-info-close"><i class="fal fa-times"></i></button></div>
                        </div>
                    </div>
                <?php endif;?>
                <?php if($switch_offcanvas_form === true  && !empty($switch_offcanvas_logo)):?>
                    <div class="offset-widget offset_searchbar mb-30">
                        <form method="get" action="/">
                            <div class="offset_search_content">
                                <input type="text" value="<?php the_search_query(); ?>" name="s" placeholder="<?php echo esc_attr__('What are you searching for?','donacion');?>">
                                <button type="submit" class="offset_search_button"><i class="fal fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                <?php endif;?>

                <?php if($switch_offcanvas_menu === true  && !empty($switch_offcanvas_menu)):?>
                    <div class="mobile-menu"></div>
                <?php endif;?>
                <div class="contact-infos mt-30 mb-30">
                    <?php if($switch_offcanvas_info === true  && !empty($switch_offcanvas_info)):?>
                        <?php if(!empty($offcanvas_info_list)):?>
                            <div class="contact-list mobile_contact mb-30">
                                <h4><?php echo esc_html__('Contact Info','donacion');?></h4>
                                <?php foreach($offcanvas_info_list as $list):?>
                                <a href="<?php echo esc_url($list['offcanvas_info_url']);?>" class="theme-1">
                                    <?php echo donacian_kses_post($list['offcanvas_info_icon']);?>
                                    <span><?php echo esc_html($list['offcanvas_info_text']);?></span></a>
                                <?php endforeach;?>
                            </div>
                        <?php endif;?> 
                    <?php endif;?> 
                    <?php if($switch_offcanvas_social === true  && !empty($switch_offcanvas_social)):?>
                        <div class="top_social offset_social mt-20 mb-30">
                            <?php donacion_offcanvas_social();?>
                        </div>
                    <?php endif;?> 
                </div>

            </div>
        </div>
        <div class="offcanvas-overlay d-lg-none"></div>
        <!-- slide-bar end -->