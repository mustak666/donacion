<?php
// ==============================
//  Footer Info Widget (Full Version)
// ==============================
class Donacion_Footer_Info_widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'donacion_footer_info_widget',
            __('Donacion Footer Info', 'donacion'),
            array('description' => __('Footer logo, description, and 4 social icons widget', 'donacion'))
        );
    }

    // ========== FRONTEND OUTPUT ==========
    public function widget($args, $instance) {
        echo donacian_kses_post($args['before_widget']);
        $title       = !empty($instance['title']) ? $instance['title'] : '';
        $logo        = !empty($instance['logo']) ? $instance['logo'] : '';
        $description = !empty($instance['description']) ? $instance['description'] : '';
        $facebook_url    = !empty($instance['facebook_url']) ? $instance['facebook_url'] : '';
        $twitter_url     = !empty($instance['twitter_url']) ? $instance['twitter_url'] : '';
        $behance_url     = !empty($instance['behance_url']) ? $instance['behance_url'] : '';
        $youtube_url   = !empty($instance['youtube_url']) ? $instance['youtube_url'] : '';

        ?>
    <?php if(!empty($widget_title)):?>
        <div class="footer_widget_title mb-25">
            <h4 class="footer_title footer_title_2"><?php echo esc_html($widget_title)?></h4>
        </div>
    <?php endif;?>

    <?php if(!empty($logo)):?>
        <div class="footer_logo mb-35">
            <a href="<?php echo esc_url(home_url('/'));?>">
                <img data-width="108" src="<?php echo esc_url($logo);?>" alt="<?php echo bloginfo();?>">
            </a>
        </div>
    <?php endif;?>
    <?php if(!empty($description)):?>
       <p class="mb-30"><?php echo esc_html($description);?></p>
    <?php endif;?>

    <div class="footer_social_2">
        <?php if(!empty($facebook_url)):?>
           <a href="<?php echo esc_url($facebook_url);?>" class="facebook"><i class="fab fa-facebook-f"></i></a>
        <?php endif;?>

        <?php if(!empty($twitter_url)):?>
           <a href="<?php echo esc_url($twitter_url);?>" class="twitter"><i class="fab fa-twitter"></i></a>
        <?php endif;?>

        <?php if(!empty($behance_url)):?>
           <a href="<?php echo esc_url($behance_url);?>" class="behance"><i class="fab fa-behance"></i></a>
        <?php endif;?>

        <?php if(!empty($youtube_url)):?>
           <a href<?php echo esc_url($youtube_url);?>" class="youtube"><i class="fab fa-youtube"></i></a>
        <?php endif;?>
        </div>
        
        <?php
        echo donacian_kses_post($args['after_widget']);
    }

    // ========== BACKEND FORM ==========
    public function form($instance) {
            $title         = !empty($instance['title']) ? $instance['title'] : '';
            $logo          = !empty($instance['logo']) ? $instance['logo'] : '';
            $description   = !empty($instance['description']) ? $instance['description'] : '';
            $facebook_url  = !empty($instance['facebook_url']) ? $instance['facebook_url'] : '';
            $twitter_url   = !empty($instance['twitter_url']) ? $instance['twitter_url'] : '';
            $behance_url   = !empty($instance['behance_url']) ? $instance['behance_url'] : '';
            $youtube_url = !empty($instance['youtube_url']) ? $instance['youtube_url'] : '';

        ?>

        <p>
            <label><?php echo esc_html__('Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Logo Image URL:','donacion');?></label>
            <input class="widefat upload-image" name="<?php echo esc_attr($this->get_field_name('logo')); ?>" type="text" value="<?php echo esc_attr($logo); ?>">
            <button class="button select-media"><?php echo esc_html__('Upload Image','donacion');?></button>
        </p>

        <p>
            <label><?php echo esc_html__('Description::','donacion');?></label>
            <textarea class="widefat" rows="4" name="<?php echo esc_attr($this->get_field_name('description')); ?>"><?php echo esc_textarea($description); ?></textarea>
        </p>

        <p><label><?php echo esc_html__('Facebook URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('facebook_url')); ?>" type="url" value="<?php echo esc_attr($facebook_url); ?>"></p>
        <p><label><?php echo esc_html__('Twitter / X URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('twitter_url')); ?>" type="url" value="<?php echo esc_attr($twitter_url); ?>"></p>
        <p><label><?php echo esc_html__('Website URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('behance_url')); ?>" type="url" value="<?php echo esc_attr($behance_url); ?>"></p>
        <p><label><?php echo esc_html__('Instagram URL:','donacion');?></label><input class="widefat" name="<?php echo esc_attr($this->get_field_name('youtube_url')); ?>" type="url" value="<?php echo esc_attr($youtube_url); ?>"></p>

        <script>
            jQuery(document).ready(function($){
                $('.select-media').on('click', function(e){
                    e.preventDefault();
                    var button = $(this);
                    var input = button.prev('.upload-image');
                    var custom_uploader = wp.media({
                        title: 'Select Logo Image',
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
        $instance = [];
        foreach ($new_instance as $key => $value) {
            if ($key === 'description') {
                $instance[$key] = sanitize_textarea_field($value);
            } elseif ($key === 'logo' || in_array($key, ['facebook_url','twitter_url','behance_url','youtube_url'])) {
                $instance[$key] = esc_url_raw($value);
            } else {
                $instance[$key] = sanitize_text_field($value);
            }
        }
        return $instance;
    }
}

// Register widget
function donacion_register_footer_info_widget() {
    register_widget('Donacion_Footer_Info_widget');
}
add_action('widgets_init', 'donacion_register_footer_info_widget');
