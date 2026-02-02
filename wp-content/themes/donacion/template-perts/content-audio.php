<?php
   $audio_url = function_exists('tpmeta_field')? tpmeta_field('audio_url') : '';
?>

<?php if(is_single()): $category = get_the_category();?>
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
<article id="post-<?php the_id();?>" <?php post_class('blog_audio_wrapper mb-40');?>>
    <div class="tp-postbox-thumb ratio ratio-21x9">
        <?php echo wp_oembed_get($audio_url); ?>
    </div>
    <div class="blog_content mb-40">
        <h4 class="blog_title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h4>
        <p><?php the_excerpt();?></p>
        <?php echo get_template_part('template-perts/blog/meta');?>
    </div>
</article>
<?php endif;?>