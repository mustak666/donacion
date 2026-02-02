<?php get_header();
 $sidebar_active = is_active_sidebar( 'blog_sidebar' ) ? '' : 'justify-content-center';
?>



    <!-- cause_details_area start  -->
    <div class="blog_details_area pt-120 pb-80">
        <div class="container">
            <div class="row <?php echo esc_attr($sidebar_active);?>">
                <div class="col-xxl-8 col-xl-8 col-lg-7">
                    <div class="blog_details_wrapper has_border mb-40">
                    <?php if ( have_posts() ) : ?>
                        <?php while( have_posts()  ) : the_post(); 
                            $next_post = get_next_post();
                            $prev_post = get_previous_post();
                        ?>
                        <div class="blog_details_content">
                             <?php echo get_template_part('template-perts/content',get_post_format()); ?>
                        </div>
                        <div class="row pb-20 donacion_social_tags pt-45">
                            <div class="col-xl-6 col-sm-6">
                              <?php donacion_tags();?>
                            </div>
                            <div class="col-xl-6 col-sm-6">
                               <?php donacion_social_shere();?>
                            </div>
                        </div>
                        <hr class="mt-0 mb-45">
                        <?php if(!empty($next_post) || !empty($prev_post)):?>
                            <div class="details_postnav mb-50">
                                <div class="post-dot-shape">
                                    <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/news/dot9.png" alt="img">
                                </div>
                                <div class="row">
                                    <div class="col-xl-6 col-sm-6">
                                        <?php if(!empty($prev_post)):?>
                                            <a href="<?php echo get_the_permalink($prev_post);?>" class="single_post_nav">
                                                <span><?php echo esc_html__('Prev Post','donacion');?></span>
                                                <?php if(!empty($prev_post->post_title)):?>
                                                <h4><?php echo esc_html($prev_post->post_title);?></h4>
                                                <?php endif;?>
                                            </a>
                                        <?php endif;?>
                                    </div>
                                    <div class="col-xl-6 col-sm-6">
                                    <?php if(!empty($next_post)):?>
                                        <a href="<?php echo get_the_permalink($next_post);?>" class="single_post_nav right_nav text-end">
                                            <span><?php echo esc_html__('Next Post','donacion');?></span>
                                            <?php if(!empty($next_post->post_title)):?>
                                                <h4><?php echo esc_html($next_post->post_title);?></h4>
                                            <?php endif;?>
                                        </a>
                                    <?php endif;?>
                                    </div>
                                </div>
                            </div>
                        <?php endif;?>
                        <hr class="mt-0 mb-45">
                        <?php get_template_part('template-perts/blog/related-post');?>
                        <!-- /. related post -->
                        <?php get_template_part('template-perts/blog/biogriphy');?>

                        <?php if ( comments_open() || get_comments_number() ) :
                                comments_template();
                        endif; ?>
                        <!-- /. comment form -->
                        <?php endwhile; endif; ?>
                    </div>
                </div>
                <?php if(is_active_sidebar('blog_sidebar')):?>
                    <div class="col-xxl-4 col-xl-4 col-lg-5">
                        <div class="blog_sidebar_wrapper pl-15 mb-40">
                           <?php get_sidebar();?>
                        </div>
                    </div>
                <?php endif;?>
            </div>
        </div>
    </div>
    <!-- cause_details_area end  -->


<?php get_footer();