<?php
   $footer_bg_color = get_theme_mod('footer_bg_color','#111c2d');

?>

        <!-- Footer Area Start -->
        <footer>
         <?php if(!empty(is_active_sidebar( 'footer_3_widget_01' )) && !empty(is_active_sidebar( 'footer_3_widget_02' )) && !empty(is_active_sidebar( 'footer_3_widget_03' )) && !empty(is_active_sidebar( 'footer_3_widget_04' ))):?>
            <div class="footer_top_area footer_area_3" style="background-color:<?php echo (!empty($footer_bg_color)) ? esc_html($footer_bg_color): NULL;?>">
                <div class="container">
                    <div class="row">
                        <?php if(is_active_sidebar( 'footer_3_widget_01' )):?>
                            <div class="col-xxl-3 col-xl-3 col-lg-7 col-md-7 col-sm-7">
                                <?php dynamic_sidebar('footer_3_widget_01'); ?>
                            </div>
                        <?php endif;?>

                            <?php if(is_active_sidebar( 'footer_3_widget_02' )):?>
                            <div class="col-xxl-3 col-xl-3 col-lg-5 col-md-5 col-sm-5">
                            <?php dynamic_sidebar('footer_3_widget_02'); ?>
                            </div>
                        <?php endif;?>
                        <?php if(is_active_sidebar( 'footer_3_widget_03' )):?>
                            <div class="col-xxl-3 col-xl-3 col-lg-5 col-md-5 col-sm-5"> 
                                <?php dynamic_sidebar('footer_3_widget_03'); ?>
                            </div>
                        <?php endif;?>
                        <?php if(is_active_sidebar( 'footer_3_widget_04' )):?>
                            <div class="col-xxl-3 col-xl-3 col-lg-7 col-md-7 col-sm-7">
                                <?php dynamic_sidebar('footer_3_widget_04'); ?>
                            </div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
         <?php endif;?>
         <?php footer_copyrights();?>
        </footer>
         <!-- Footer Area End -->