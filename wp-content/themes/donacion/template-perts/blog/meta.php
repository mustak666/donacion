<?php 
    $views = get_post_meta(get_the_ID(), 'post_views_count', true);
    $current_user = wp_get_current_user();
    $viewer_url = (is_user_logged_in()) ? get_author_posts_url($current_user->ID) : '';
    $meta_class = (is_single()) ? 'blog_meta mb-25' : 'blog_meta has_border_top';
?>




    <div class="<?php echo esc_attr($meta_class);?>">
        <a href="<?php echo esc_url($viewer_url);?>" class="eye sep"><i class="fal fa-eye"></i><?php echo (!empty($views)) ? $views.'Views' : 'No Views Yat'; ?> </a>
        <a href="<?php echo get_comments_link();?>" class="comments sep"><i class="fal fa-comments"></i><?php comments_number();?></a>
        <a href="<?php echo get_year_link( get_the_time('Y') ); ?>" class="calendar"><i class="fal fa-calendar-alt"></i><?php echo get_the_date();?></a>
    </div>