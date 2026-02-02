<?php
    $category = get_the_category();
    $author_url = get_the_author_meta( 'url', get_query_var( 'author' ) );
    $author_name = get_the_author_meta( 'display_name');
?>               
               
    <div class="admin_meta has_abs">
        <a href="<?php echo get_category_link($category[0]->term_id);?>" class="blog_cat"><?php echo esc_html($category[0]->name);?></a>
        <div class="blog_admin">
            <a href="<?php echo esc_url($author_url);?>">
                <?php print get_avatar( get_the_author_meta( 'user_email' ), '40', '', '', [ 'class' => 'media-object img-circle' ] );?>  
            </a>
            <a href="<?php echo esc_url($author_url);?>" class="admin_by"><?php echo esc_html($author_name);?></a>
        </div>
    </div>