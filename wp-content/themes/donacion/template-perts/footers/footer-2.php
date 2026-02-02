        <?php 
            $footer_bg = get_theme_mod('footer_bg_image', get_template_directory_uri() . '/assets/img/footer/footer_bg.jpg');
        ?>
        <!-- Footer Area Start -->
        <footer>
         <?php if(!empty(is_active_sidebar( 'footer_2_widget_01' )) && !empty(is_active_sidebar( 'footer_2_widget_02' )) && !empty(is_active_sidebar( 'footer_2_widget_03' )) && !empty(is_active_sidebar( 'footer_2_widget_04' ))):?>
            <div class=" footer_top_area footer_default_area p-rel bg_cover" style="background-image:url(<?php echo (!empty($footer_bg)) ? esc_url($footer_bg) : '';?>)">
                <div class="footer_top_wrapper p-rel">
                    <div class="container">
                        <div class="row">
                           <?php if(is_active_sidebar( 'footer_2_widget_01' )):?>
                                <div class="col-xxl-3 col-xl-3 col-lg-7 col-md-7 col-sm-7">
                                    <?php dynamic_sidebar('footer_2_widget_01'); ?>
                                </div>
                            <?php endif;?>

                             <?php if(is_active_sidebar( 'footer_2_widget_02' )):?>
                                <div class="col-xxl-3 col-xl-3 col-lg-5 col-md-5 col-sm-5">
                                <?php dynamic_sidebar('footer_2_widget_02'); ?>
                                </div>
                            <?php endif;?>
                            <?php if(is_active_sidebar( 'footer_2_widget_03' )):?>
                                <div class="col-xxl-3 col-xl-3 col-lg-5 col-md-5 col-sm-5"> 
                                    <?php dynamic_sidebar('footer_2_widget_03'); ?>
                                </div>
                            <?php endif;?>
                            <?php if(is_active_sidebar( 'footer_2_widget_04' )):?>
                                <div class="col-xxl-3 col-xl-3 col-lg-7 col-md-7 col-sm-7">
                                    <?php dynamic_sidebar('footer_2_widget_04'); ?>
                                </div>
                            <?php endif;?>
                        </div>
                    </div>
                </div>
            </div>
         <?php endif;?>
         <?php footer_copyrights();?>
        </footer>
        
         <!-- Footer Area End -->