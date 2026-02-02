    <?php
    // offcanvas gallery content 
    $offcanvas_title = get_theme_mod('offcanvas_title',__('About Us','donacion'));
    $offcanvas_des = get_theme_mod('offcanvas_des',__('But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and will give you a complete account of the system and expound the actual teachings of the great explore', 'donacion',));

    // offcanvas gallery 
    $donacion_gallery_list = get_theme_mod('donacion_gallery_list');
    // map url 
    $offcanvas_map_url = get_theme_mod('offcanvas_map_url',__('https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d29176.030811137334!2d90.3883827!3d23.924917699999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1605272373598!5m2!1sen!2sbd','donacion'));
    
    // offcanvas info 
    $offcanvas_info_list = get_theme_mod('offcanvas_info_list');

    // offcanvas switch 
    $switch_offcanvas_logo = get_theme_mod('switch_offcanvas_logo',true);
    $switch_offcanvas_menu = get_theme_mod('switch_offcanvas_menu',true);
    $switch_offcanvas_form = get_theme_mod('switch_offcanvas_form',true);
    $switch_offcanvas_content = get_theme_mod('switch_offcanvas_content',true);
    $switch_offcanvas_gallery = get_theme_mod('switch_offcanvas_gallery',true);
    $switch_offcanvas_map = get_theme_mod('switch_offcanvas_map',true);
    $switch_offcanvas_info = get_theme_mod('switch_offcanvas_info',true);
    $switch_offcanvas_social = get_theme_mod('switch_offcanvas_social',true);

    ?>

        <!-- Sidebar for Laptop -->
        <div class="fix d-none d-lg-block">
            <div class="offset-sidebar side-info">
                <?php if(!empty($switch_offcanvas_logo)):?>
                    <div class="offset-widget offset-logo mb-30 pb-20">
                        <div class="row align-items-center">
                            <div class="col-8">
                            <?php header_offcanvas_logo();?>
                            </a></div>
                            <div class="col-4 text-end"><button class="side-info-close"><i class="fal fa-times"></i></button></div>
                        </div>
                    </div>
                <?php endif;?>

                <?php if ( ! empty( $switch_offcanvas_form ) ) : ?>
                    <div class="offset-widget offset_searchbar mb-30">
                        <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <div class="offset_search_content">
                                <label class="screen-reader-text">
                                    <?php echo esc_html__( 'Search for:', 'donacion' ); ?>
                                </label>
                                <input type="search"
                                    value="<?php echo esc_attr( get_search_query() ); ?>"
                                    name="s"
                                    id="s"
                                    placeholder="<?php echo esc_attr__( 'What are you searching for?', 'donacion' ); ?>">
                                <button type="submit" class="offset_search_button">
                                    <i class="fal fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>


                <?php if(!empty($switch_offcanvas_content)):?>
                    <div class="offset-widget mb-40">
                        <div class="info-widget">
                        <?php if(!empty($offcanvas_title)):?>
                            <h4 class="offset-title mb-20 d-none"><?php echo esc_html($offcanvas_title);?></h4>
                        <?php endif;?>
                        <?php if(!empty($offcanvas_des)):?>
                            <p class="mb-30"><?php echo esc_html($offcanvas_des);?></p>
                        <?php endif;?>
                        <?php if(!empty($offcanvas_btn_text)):?>
                            <a href="<?php echo esc_url($offcanvas_btn_url);?>" class="c-btn btn-round-02 d-none"><?php echo esc_html($offcanvas_btn_text);?></a>
                        <?php endif;?>
                        </div>
                    </div>
                <?php endif;?>

                <?php if(!empty($switch_offcanvas_gallery)):?>
                    <?php if(!empty($donacion_gallery_list)):?>
                        <div class="row side-row">
                            <?php foreach($donacion_gallery_list as $gallery_list):?>
                                <?php if(!empty($gallery_list['gallery_items'])):?>
                                    <div class="col-4 mb-15">
                                        <a class="popup-image" href="<?php echo esc_url($gallery_list['gallery_items']);?>"><img src="<?php echo esc_url($gallery_list['gallery_items']);?>" alt="<?php bloginfo();?>"></a>
                                    </div>
                                <?php endif;?>
                            <?php endforeach;?>
                        </div>
                    <?php endif;?>
                <?php endif;?>

                <?php if ( ! empty( $switch_offcanvas_map ) && ! empty( $offcanvas_map_url ) ) : ?>
                    <div class="side-map mt-20 mb-30">
                        <iframe
                            src="<?php echo esc_url( $offcanvas_map_url ); ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                            title="<?php echo esc_attr__( 'Location Map', 'donacion' ); ?>">
                        </iframe>
                    </div>
                <?php endif; ?>



                <div class="contact-infos mt-30 mb-30">
                    <?php if(!empty($switch_offcanvas_info)):?>
                        <?php if(!empty($offcanvas_info_list)):?>
                            <div class="contact-list mb-30">
                                <h4><?php echo esc_html__('Contact Info','donacion');?></h4>
                                <?php foreach($offcanvas_info_list as $list):?>
                                <a href="<?php echo esc_url($list['offcanvas_info_url']);?>" class="theme-1">
                                    <?php echo donacian_kses_post($list['offcanvas_info_icon']);?>
                                    <span><?php echo esc_html($list['offcanvas_info_text']);?></span></a>
                                <?php endforeach;?>
                            </div>
                        <?php endif;?>
                    <?php endif;?>

                    <?php if(!empty($switch_offcanvas_social)):?>
                        <div class="top_social offset_social mt-20 mb-30">
                            <?php donacion_offcanvas_social();?>
                        </div>
                    <?php endif;?>
                </div>
            </div>
        </div>

        <div class="offcanvas-overlay"></div>
        <!-- slide-bar end -->

        <?php get_template_part('template-perts/headers/offcanvas-mobail');?>