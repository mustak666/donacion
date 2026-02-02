<?php get_header();
 $sidebar_active = is_active_sidebar( 'campaign_sidebar' ) ? '' : 'justify-content-center';
 
    // remove donacion form field 
    add_filter( 'charitable_donation_form_user_fields', function( $fields ) {
    if ( is_singular('campaign') ) {
        unset( $fields['phone'] );
        unset( $fields['address'] );
        unset( $fields['address_2'] );
        unset( $fields['city'] );
        unset( $fields['state'] );
        unset( $fields['postcode'] );
        unset( $fields['country'] );
    }
    return $fields;
    });

?>


        <div class="cause_details_area">
            <div class="container">
                <div class="row <?php echo esc_attr($sidebar_active);?>">
                    <div class="col-xxl-8 col-xl-8 col-lg-7">
                        <div class="single_details_wrapper mb-40">
                            <?php
                                if ( have_posts() ) : ?>
                                    <?php while ( have_posts() ) : the_post();
                                        $campaign = charitable_get_campaign( get_the_id() );
                                        $goal_amount = $campaign->get_goal();
                                        $raised_amount = $campaign->get_donated_amount();
                                        $goal = charitable_format_money($campaign->get_goal());
                                        $raised = charitable_format_money($campaign->get_donated_amount());
                                        $currency_helper = charitable_get_currency_helper();
                                        $currency_symbol = $currency_helper->get_currency_symbol();
                                        $to_go = ( $raised_amount > 0 ) ? ( $goal_amount - $raised_amount ) : $goal_amount;	
                                        $percent = round(($raised_amount > 0) ? ($raised_amount / $goal_amount) * 100 : 0);
                                        $percentage = ($percent > 100) ? 100 : $percent ;
                                        $categories = get_the_terms( get_the_id(), 'campaign_category' );
                                        $next_post = get_next_post();
                                        $prev_post = get_previous_post();
                                    ?>
                                <div class="single_details_img">
                                    <?php the_post_thumbnail();?>
                                </div>

                                <div class="single_details_content">
                                    <div class="single_donation_content single_border pb-45 mb-45">
                                        <?php if(!empty($categories)):?>
                                        <div class="section_title">
                                            <a href="#" class="sub_title_details line_h2_2"><?php echo esc_html($categories[0]->name);?></a>
                                        </div>  
                                        <?php endif;?>
                                        <h4 class="details_title"><?php the_title();?></h4>

                                        <p><?php wp_trim_words(get_the_content(),15,'...');?></p>

                                        <div class="feature_progress_wrapper mb-25 mt-35">
                                            <div class="progress feature_progress">
                                                <div class="progress-bar" role="progressbar" data-width="<?php echo esc_attr($percentage);?>%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo esc_attr($percentage);?>%;"></div>
                                            </div>
                                        </div>
                                        <div class="single_cause_meta">
                                            <div class="single_meta feature_meta feature_border d-inline-block">
                                                <span class="meta_text clr_theme1"><i class="fal fa-globe"></i> Goal</span>
                                                <span class="meta_price single_price clr_theme1"><?php echo esc_html($goal);?></span>
                                            </div>
                                            <div class="single_meta feature_meta feature_border d-inline-block">
                                                <span class="meta_text clr_theme2"><i class="fal fa-users"></i> Raised</span>
                                                <span class="meta_price single_price clr_theme2"><?php echo esc_html($raised);?></span>
                                            </div>
                                            <div class="single_meta feature_meta d-inline-block">
                                                <span class="meta_text clr_theme3"><i class="fal fa-reply"></i> To go</span>
                                                <span class="meta_price single_price clr_theme3"><?php echo esc_html($currency_symbol) . esc_html($to_go);?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single_donation_input single_border mb-50 pb-30">
                                        <div class="causes_custom_donation_form">
                                            <?php echo do_shortcode('[charitable_donation_form]'); ?>
                                        </div>

                                        <?php if(!empty($prev_post) || !empty($next_post)):?>
                                            <div class="page_pagination_withimg mt-30">
                                                <?php if(!empty($prev_post)):?>
                                                    <a href="<?php echo get_the_permalink($prev_post->ID);?>" class="img_pagination img_pagination_left">
                                                       <?php if(has_post_thumbnail()):?>
                                                         <div class="left_img"><?php echo get_the_post_thumbnail( $prev_post->ID, 'thumbnail' ); ?></div>
                                                        <?php endif;?>
                                                    <div class="left_text">
                                                            <span class="sub_pagination"><?php echo esc_html__('Prev Cause','donacion-core');?></span>
                                                            <h5 class="pagination_title"><?php echo wp_trim_words($prev_post->post_title,5);?></h5>
                                                        </div>
                                                    </a>
                                                <?php endif;?>
                                                <?php if(!empty($next_post)):?>
                                                    <a href="<?php echo get_the_permalink($next_post->ID);?>" class="img_pagination img_pagination_right">
                                                        <div class="right_text text-sm-end">
                                                            <span class="sub_pagination"><?php echo esc_html__('Next Cause','donacion-core');?></span>
                                                            <h5 class="pagination_title"><?php echo wp_trim_words($next_post->post_title,5);?></h5>
                                                        </div>
                                                        <?php if(has_post_thumbnail()):?>
                                                          <div class="right_img"><?php echo get_the_post_thumbnail( $next_post->ID, 'thumbnail' );?></div>
                                                        <?php endif;?>
                                                    </a>
                                                <?php endif;?>
                                            </div>
                                        <?php endif;?>
                                    </div>
                                    <div class="single_donation_payment single_border">
                                        <h5 class="single_title mb-0">Payment Method</h5>
                                        <div class="payment_icons">
                                            <a href="#"><i class="icofont-amazon"></i></a>
                                            <a href="#"><i class="icofont-paypal"></i></a>
                                            <a href="#"><i class="icofont-visa"></i></a>
                                            <a href="#"><i class="icofont-cash-on-delivery"></i></a>
                                            <a href="#"><i class="icofont-google-wallet-alt-3"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; endif;?>
                        </div>	
                    </div>
                    <?php if(is_active_sidebar('campaign_sidebar')):?>
                    <div class="col-xxl-4 col-xl-4 col-lg-5">
                        <div class="single_sidebar_wrapper pl-15 mb-40">
                            <?php dynamic_sidebar('campaign_sidebar');?>
                        </div>
                    </div>
                    <?php endif;?>
                </div>
            </div>
        </div>


<?php get_footer();