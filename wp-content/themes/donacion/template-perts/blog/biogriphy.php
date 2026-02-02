<?php
    $author_description = get_the_author_meta( 'description', get_query_var( 'author' ) );
    $display_name = get_the_author_meta( 'display_name');
    $author_id = get_the_author_meta( 'ID' ); 
    $author_url = get_the_author_meta( 'url',$author_id );
?>


<div class="details_author_box d-flex">
    <div class="author_thumb">
        <a href="<?php echo esc_url($author_url);?>">
            <?php print get_avatar( get_the_author_meta( 'user_email' ), '200', '', '', [ 'class' => 'media-object img-circle' ] );?>  
        </a>
    </div>
    <div class="details_content">
        <span><?php echo esc_html__('Written by','donacion');?></span>
        <h6 class="author_details_name"><a href="<?php echo esc_url($author_url);?>"><?php echo esc_html($display_name);?></a></h6>
        <p class="mb-0">
            <?php echo esc_html($author_description);?>
        </p>

    </div>
</div>