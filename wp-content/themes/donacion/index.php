<?php get_header();
 $sidebar_active = is_active_sidebar( 'blog_sidebar' ) ? '' : 'justify-content-center';
?>

    <!-- cause_details_area start  -->
    <div class="blog_details_area pt-120 pb-80">
        <div class="container">
            <div class="row <?php echo esc_attr($sidebar_active);?>">
                <div class="col-xxl-8 col-xl-8 col-lg-7">
                    <div class="blog_area mb-40">
                        <?php if( have_posts() ):?>
                            <?php while( have_posts() ) : the_post();?>
                                <?php echo get_template_part('template-perts/content',get_post_format() );?>
                            <?php endwhile;?>
                            <?php else :?>
                                <p>i didn't found this pages!</p>
                            <?php endif;?>
                        <div class="page_pagination text-center mt-10">
                            <?php donacion_blog_pagination();?>
                        </div>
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