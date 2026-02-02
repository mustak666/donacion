
<div class="related_post mb-20">
    <h6 class="related_post_title mb-35"><?php echo esc_html__('Releted Post','donacion');?></h6>
    <div class="row">
    <?php
        // Get the current post ID
        $current_post_id = get_the_ID();
        // Get the categories of the current post
        $categories = get_the_category($current_post_id);
      

        // If the post has categories, get related posts based on the categories
        if ($categories) :
        $related_cat = [];
        foreach ($categories as $category) {
         $related_cat[] = $category->term_id;
        }
        // Define custom query parameters
        $args = array(
        'post_type' => 'post', // Adjust post type if needed
        'posts_per_page' => 2, // Number of related posts to display
        'post__not_in' => array($current_post_id), // Exclude the current post
        'category__in' => $related_cat, // Include posts from the current post's categories
        'orderby' => 'rand', // Order by random; you can change this to 'date', 'title', etc.
        );

        $related_posts_query = new WP_Query($args);

        if ($related_posts_query->have_posts()) :
        while ($related_posts_query->have_posts()) : $related_posts_query->the_post();
        
    ?>
        <div class="col-sm-6">
            <div class="related_post_single mb-30">
                <div class="details_thumb">
                    <a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a> 
                </div>
                <div class="details_content">
                    <div class="blog_meta mb-10">
                        <a href="<?php echo esc_url(get_the_date('F j, Y', $current_post_id));?>" class="calendar"><i class="fal fa-calendar-alt"></i><?php echo get_the_date();?></a>
                    </div>
                    <h6 class="related_title theme-1"><a href="<?php the_permalink();?>"><?php the_title();?></a></h6>
                   <p><?php echo wp_trim_words(get_the_content(),10,'...');?></p>
                </div>
            </div>
        </div>
    <?php endwhile;wp_reset_postdata();endif;endif;?>
    </div>
</div>