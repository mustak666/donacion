<?php
// Check if comments are allowed
if (comments_open()) :
    ?>
    <div id="comments" class="comments-wrapper">
        <?php
        // Display the comments list
        if (have_comments()) :
            ?>
            <div class="comment_form_wrapper">
                <h6 class="related_post_title mb-35">
                    <?php
                    $comment_count = get_comments_number();
                    echo esc_html($comment_count) . ' ' . _n('Comment', 'Comments', $comment_count, 'donacion');
                    ?>
                </h6>
                <div class="latest_comments">
                    <ul>
                        <?php
                        wp_list_comments(array(
                            'style'       => 'ul',
                            'short_ping'  => true,
                            'callback' => 'custom_comment_list'
                        ));
                        ?>
                    </ul>
                </div>
            </div>
            <?php
            // Display comment pagination if needed
            the_comments_pagination(array(
                'prev_text' => esc_html__('Previous', 'donacion'),
                'next_text' => esc_html__('Next', 'donacion'),
            ));
        endif;
        
        if ( is_user_logged_in() ) {
            $cl = 'loginformuser';
        } else {
            $cl = '';
        }

        $commenter = wp_get_current_commenter();
        $req = get_option('require_name_email');

        $fields = array(
            'author' => '
                <div class="comment_form_single">
                    <input type="text" placeholder="'.esc_attr__('Type your name....','donacion').'" name="author" id="author" value="' . esc_attr($commenter['comment_author']) . '" ' . ($req ? 'required' : '') . '>
                    <label for="cinput"><i class="fal fa-user"></i></label>
                </div>
            ',
            'email' => '
                <div class="comment_form_single">
                    <input name="email" id="email" type="email" placeholder="'.esc_attr__('Type your email....','donacion').'" value="' . esc_attr($commenter['comment_author_email']) . '" ' . ($req ? 'required' : '') . '>
                    <label for="cemail"><i class="fal fa-user"></i></label>
                </div>
            ',
            'url' => '

                <div class="comment_form_single">
                    <input type="text" name="url" id="url" placeholder="'.esc_attr__('Type your website....','donacion').'" value="' . esc_attr($commenter['comment_author_url']) . '">
                    <label for="cweb"><i class="fal fa-globe"></i></label>
                </div>
            ',
            'cookies' => '
                <div class="tp-contact-remember mb-30">
                    <input class="tp-checkbox tp-form-label" id="remember" 
                        type="checkbox" name="wp-comment-cookies-consent" value="yes">
                    <label class="e-check-label" for="remember">' . esc_html__('Save my name, email, and website in this browser for the next time I comment.', 'donacion') . '</label>
                </div>
            ',
        );


        $defaults = [
            'fields' => $fields,
            'comment_field' => '
            <div class="comment_form_single">
                <div class="comment_textarea">
                    <textarea name="comment" id="comment" name="comment" cols="30" rows="10" placeholder="'. esc_html__('Type your comments...','donacion') .'"></textarea>
                    <label for="comment"><i class="fal fa-pencil-alt"></i></label>
                </div>
            </div>
            ',
            'submit_button' => '
            <button type="submit" class="comment_details_btn g_btn to_right1">
              <i class="fal fa-comments"></i>'. esc_html__('Post Comment','donacion').'<span></span>
            </button>
            ',
        ];
        // Display the comment form
        comment_form($defaults);
        ?>
    </div><!-- .comments-area -->
<?php endif; ?>


<?php
// Move the comment textarea to the bottom
function move_comment_textarea_to_bottom($fields) {
    $comment_field = $fields['comment'];
    unset($fields['comment']);
    $fields['comment'] = $comment_field;

    return $fields;
}

add_action('comment_form_fields', 'move_comment_textarea_to_bottom');
// comments for end 


// custom_comment_list
function custom_comment_list($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    if ($comment->comment_type == 'pingback' || $comment->comment_type == 'trackback') {
        // Display pingbacks and trackbacks differently if needed
        ?>
        <li class="pingback">
            <h6 class="related_post_title mb-35"><?php esc_html_e('Pingback:', 'donacion'); ?> <?php comment_author_link(); ?></h6>
        </li> 
        <?php
    } else {
        // Display regular comments
        ?>
        <li <?php comment_class('comment mb-30'); ?> id="comment-<?php comment_ID(); ?>">

        <div class="comments_box  pb-30">
            <div class="comment_avater f-left">
                <a href="<?php echo esc_url(get_comment_author_url());?>">
                  <?php echo get_avatar( $comment, 100 );?>
                </a>
            </div>
            <div class="comment_text has-children">
                <div class="avater_text">
                    <h5><a href="<?php echo esc_url(get_comment_author_url());?>"><?php comment_author();?> <span><i class="fal fa-bookmark"></i></span></a></h5>
                    <div class="blog_meta mb-10">
                        <a href="<?php echo get_comment_link( $comment->comment_ID );?>" class="calendar"><i class="fal fa-calendar-alt"></i><?php comment_date();?></a>
                    </div>
                    <?php comment_reply_link(array_merge($args, array(
                        'reply_text' => '<span class="replay_btn has_abs"><i class="fal fa-reply"></i> Reply</span>',
                        'depth' => $depth,
                        'max_depth' => $args['max_depth']
                        )
                    )); ?>
                </div>
                <?php comment_text();?>
            </div>
        </div>
        <?php
    }
}
