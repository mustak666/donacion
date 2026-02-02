<?php
// ==============================
//  Footer Info Widget (Full Version)
// ==============================
class Donacion_Blog_Author_Info extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'donacion_blog_author_info',
            __('Donacion Blog Author Info', 'donacion'),
            array('author_deg' => __('Blog Sidebar Author Image,Author Position,Author Name,Author Social', 'donacion'))
        );
    }

    // ========== FRONTEND OUTPUT ==========
    public function widget($args, $instance) {
        echo donacian_kses_post($args['before_widget']);

        $widget_title       = !empty($instance['widget_title']) ? $instance['widget_title'] : '';
        $author_image        = !empty($instance['author_image']) ? $instance['author_image'] : '';
        $author_title       = !empty($instance['author_title']) ? $instance['author_title'] : '';
        $author_deg = !empty($instance['author_deg']) ? $instance['author_deg'] : '';

        $facebook_url    = !empty($instance['facebook_url']) ? $instance['facebook_url'] : '';
        $twitter_url     = !empty($instance['twitter_url']) ? $instance['twitter_url'] : '';
        $behance_url     = !empty($instance['behance_url']) ? $instance['behance_url'] : '';
        $linkedin_url   = !empty($instance['linkedin_url']) ? $instance['linkedin_url'] : '';
        $youtube_url   = !empty($instance['youtube_url']) ? $instance['youtube_url'] : '';
        $author_url = get_the_author_meta( 'url', get_query_var( 'author' ) );
        ?>

        <div class="about_widget">
            <?php if(!empty($widget_title)):?>
                <div class="sidebar_title">
                    <h4 class="sidebar_title_text has_border"><span class="theme-1">//</span><?php echo esc_html($widget_title);?></h4>
                </div>
            <?php endif;?>

            <div class="about_widget_content text-center">

                <?php if(!empty($author_image)):?>
                    <div class="widget_about_img">
                        <a href="<?php echo esc_url($author_url);?>"><img src="<?php echo esc_url($author_image);?>" alt="<?php echo bloginfo();?>"></a>
                    </div>
                <?php endif;?>

                <?php if(!empty($author_title)):?>
                <h6 class="about_person_title"><a href="<?php echo esc_url($author_url);?>"><?php echo esc_html($author_title);?></a></h6>
                <?php endif;?>

                <?php if(!empty($author_deg)):?>
                <p><?php echo esc_html($author_deg);?></p>
                <?php endif;?>

                <div class="widget_social">

                    <?php if(!empty($facebook_url)):?>
                      <a href="<?php esc_url($facebook_url);?>" class="facebook"><i class="fab fa-facebook-f"></i></a>
                    <?php endif;?>

                    <?php if(!empty($twitter_url)):?>
                    <a href="<?php esc_url($twitter_url);?>" class="twitter"><i class="fab fa-twitter"></i></a>
                    <?php endif;?>

                    <?php if(!empty($behance_url)):?>
                    <a href="<?php esc_url($behance_url);?>" class="behance"><i class="fab fa-behance"></i></a>
                    <?php endif;?>

                    <?php if(!empty($linkedin_url)):?>
                    <a href="<?php esc_url($linkedin_url);?>" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                    <?php endif;?>

                    <?php if(!empty($youtube_url)):?>
                    <a href="<?php esc_url($youtube_url);?>" class="youtube"><i class="fab fa-youtube"></i></a>
                    <?php endif;?>

                </div>
            </div>
        </div>

        <?php
         echo donacian_kses_post($args['after_widget']);
    }

    // ========== BACKEND FORM ==========
    public function form($instance) {
        $widget_title       = !empty($instance['widget_title']) ? $instance['widget_title'] : '';
        $author_image        = !empty($instance['author_image']) ? $instance['author_image'] : '';
        $author_title       = !empty($instance['author_title']) ? $instance['author_title'] : '';
        $author_deg = !empty($instance['author_deg']) ? $instance['author_deg'] : '';
        $facebook_url    = !empty($instance['facebook_url']) ? $instance['facebook_url'] : '';
        $twitter_url     = !empty($instance['twitter_url']) ? $instance['twitter_url'] : '';
        $behance_url     = !empty($instance['behance_url']) ? $instance['behance_url'] : '';
        $linkedin_url   = !empty($instance['linkedin_url']) ? $instance['linkedin_url'] : '';
        $youtube_url   = !empty($instance['youtube_url']) ? $instance['youtube_url'] : '';
        ?>

        <p>
            <label><?php echo esc_html__('Widget Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('widget_title')); ?>" type="text" value="<?php echo esc_attr($widget_title); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Author Image URL:','donacion');?></label>
            <input class="widefat upload-image" name="<?php echo esc_attr($this->get_field_name('author_image')); ?>" type="text" value="<?php echo esc_attr($author_image); ?>">
            <button class="button select-media"><?php echo esc_html__('Upload Image','donacion');?></button>
        </p>

        <p>
            <label><?php echo esc_html__('Author Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('author_title')); ?>" type="text" value="<?php echo esc_attr($author_title); ?>">
        </p>
        
        <p>
            <label><?php echo esc_html__('Author Deg:','donacion');?></label>
            <textarea class="widefat" rows="4" name="<?php echo esc_attr($this->get_field_name('author_deg')); ?>"><?php echo esc_textarea($author_deg); ?></textarea>
        </p>


        <p><label><?php echo esc_html__('Facebook URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('facebook_url')); ?>" type="url" value="<?php echo esc_attr($facebook_url); ?>"></p>
        <p><label><?php echo esc_html__('Twitter / X URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('twitter_url')); ?>" type="url" value="<?php echo esc_attr($twitter_url); ?>"></p>
        <p><label><?php echo esc_html__('Behance URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('behance_url')); ?>" type="url" value="<?php echo esc_attr($behance_url); ?>"></p>
        <p><label><?php echo esc_html__('Linkedin URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('linkedin_url')); ?>" type="url" value="<?php echo esc_attr($linkedin_url); ?>"></p>
        <p><label><?php echo esc_html__('Youtube URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('youtube_url')); ?>" type="url" value="<?php echo esc_attr($youtube_url); ?>"></p>

        <script>
            jQuery(document).ready(function($){
                $('.select-media').on('click', function(e){
                    e.preventDefault();
                    var button = $(this);
                    var input = button.prev('.upload-image');
                    var custom_uploader = wp.media({
                        author_title: 'Select Logo Image',
                        button: { text: 'Use this image' },
                        multiple: false
                    }).on('select', function() {
                        var attachment = custom_uploader.state().get('selection').first().toJSON();
                        input.val(attachment.url).trigger('change'); // <-- এখানে trigger('change') যোগ করলাম
                    }).open();
                });
            });
        </script>

        <?php
    }

    public function update($new_instance, $old_instance) {
        return array(
            'widget_title'         => sanitize_text_field($new_instance['widget_title'] ?? ''),
            'author_image'          => esc_url_raw($new_instance['author_image'] ?? ''),
            'author_deg'   => sanitize_textarea_field($new_instance['author_deg'] ?? ''),
            'author_title'         => sanitize_text_field($new_instance['author_title'] ?? ''),
            'facebook_url'  => esc_url_raw($new_instance['facebook_url'] ?? ''),
            'twitter_url'   => esc_url_raw($new_instance['twitter_url'] ?? ''),
            'behance_url'   => esc_url_raw($new_instance['behance_url'] ?? ''),
            'linkedin_url' => esc_url_raw($new_instance['linkedin_url'] ?? ''),
            'youtube_url' => esc_url_raw($new_instance['youtube_url'] ?? ''),
        );
    }

}

// Register widget
function donacion_register_blog_info_widget() {
    register_widget('Donacion_Blog_Author_Info');
}
add_action('widgets_init', 'donacion_register_blog_info_widget');
