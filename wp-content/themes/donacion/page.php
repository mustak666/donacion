<?php get_header();?>

    <!-- cause_details_area start  -->
    <div class="blog_details_area pt-120 pb-80 search-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-xl-8 col-lg-7">
                    <div class="blog_area mb-40">
                        <?php if( have_posts() ):?>
                            <?php while( have_posts() ) : the_post();?>
                                <?php echo get_template_part('template-perts/content','page');?>
                            <?php endwhile;?>
                            <?php else :?>
                                <p>i didn't found this pages!</p>
                            <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- cause_details_area end  -->





<?php get_footer();