<?php
   
   $footer_bg_color = get_theme_mod('footer_bg_color','#111c2d');

   $footer_cta_items = get_theme_mod('footer_cta_items');
?>



    
    
    <!-- Footer Area Start -->
        <footer>
            <?php if(!empty(is_active_sidebar( 'footer_1_widget_01' )) && !empty(is_active_sidebar( 'footer_1_widget_02' )) && !empty(is_active_sidebar( 'footer_1_widget_03' )) && !empty(is_active_sidebar( 'footer_1_widget_04' )) || !empty($footer_cta_items)):?>
                <div class="footer_top_area footer_top_2" style="background-color:<?php echo (!empty($footer_bg_color)) ? esc_html($footer_bg_color): NULL;?>">
                    <div class="footer_top_wrapper">
                        <div class="container">
                            <div class="row">
                                <?php if(is_active_sidebar( 'footer_1_widget_01' )):?>
                                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-7 col-sm-7">
                                        <?php dynamic_sidebar('footer_1_widget_01'); ?>
                                    </div>
                                <?php endif;?>

                                <?php if(is_active_sidebar( 'footer_1_widget_02' )):?>
                                    <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-5 col-sm-5">
                                        <?php dynamic_sidebar('footer_1_widget_02'); ?>
                                    </div>
                                <?php endif;?>

                                <?php if(is_active_sidebar( 'footer_1_widget_03' )):?>
                                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-7 col-sm-7"> 
                                        <?php dynamic_sidebar('footer_1_widget_03'); ?>
                                    </div>
                                <?php endif;?>

                                <?php if(is_active_sidebar( 'footer_1_widget_04' )):?>
                                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-5 col-sm-5">
                                        <?php dynamic_sidebar('footer_1_widget_04'); ?>
                                    </div>
                                <?php endif;?>
                            </div>
                        <?php if(!empty($footer_cta_items)):?>
                            <div class="row">
                            <?php foreach($footer_cta_items as $key => $item): ?>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-sm-12">
                                    <div class="fcta_sigle has_bg mb-30" style="background-color:<?php echo (!empty($item['footer_cta_bg'])) ? esc_html($item['footer_cta_bg']): NULL;?>">

                                        <?php if(!empty($item['footer_cta_thumb'])):?>
                                            <img src="<?php echo esc_url($item['footer_cta_thumb']);?>" alt="img">
                                        <?php endif;?>

                                        <?php if(!empty($item['footer_cta_title'])):?>
                                            <div class="fcta_text">
                                                <h4><?php echo esc_html($item['footer_cta_title']);?></h4>
                                                <?php endif;?>
                                                <?php if(!empty($item['footer_cta_content'])):?>
                                                <span><?php echo esc_html($item['footer_cta_content']);?></span>
                                            </div>
                                        <?php endif;?>

                                        <?php if(!empty($item['footer_cta_btn'])):?>
                                            <div class="fcta_button">
                                                <a href="<?php echo esc_url($item['footer_cta_btn_url']);?>" class="<?php echo esc_attr(($key === 1) ? 'g_btn fca_btn to_left p-40 rad-50': 'g_btn fca_btn1 to_right2 p-40 rad-50');?>"><?php echo esc_html($item['footer_cta_btn']);?><span></span></a>
                                            </div>
                                        <?php endif;?>
                                    </div>
                                </div>
                            <?php endforeach;?>
                            </div>
                        <?php endif;?>
                        </div>
                    </div>
                </div>
            <?php endif;?>
            <?php footer_copyrights();?>
        </footer>
         <!-- Footer Area End -->