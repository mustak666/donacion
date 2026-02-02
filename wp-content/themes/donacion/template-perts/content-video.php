<?php
   $video_url = function_exists('tpmeta_field')? tpmeta_field('video_url') : '';
?>

<?php if(is_single()):
    $category = get_the_category();
?>
    <article id="post-<?php the_id();?>" <?php post_class();?>>
        <div class="blog_details_content">
            <div class="blog_category mb-20">
                <a href="<?php echo get_category_link($category[0]->term_id);?>" class="blog_cat theme-1"><?php echo esc_html($category[0]->name);?></a>
            </div>
            <h4 class="blog_title"><?php the_title();?></h4>
                        <?php echo get_template_part('template-perts/blog/meta');?>
            <?php the_content();?>
        </div>
    </article>
<?php else:?>
<article id="post-<?php the_id();?>" <?php post_class('blog_video_wrapper mb-40');?>>
    <?php if(has_post_thumbnail()):?>
        <div class="blog_image">
            <a href="<?php the_permalink();?>" class="w_img"><?php the_post_thumbnail();?></a>
            <a href="<?php echo esc_url($video_url);?>" class="video_play has_abs"><i class="fal fa-play"></i></a>
            <?php echo get_template_part('template-perts/blog/admin-meta');?>
        </div>
    <?php endif;?>
    <div class="blog_content mb-40">
        <h4 class="blog_title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h4>
        <p><?php the_excerpt();?></p>
        <?php echo get_template_part('template-perts/blog/meta');?>
    </div>
</article>
<?php endif;?>