<?php
// ==============================
//  Footer Info Widget (Full Version)
// ==============================
class Donacion_Sponsor_Support_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'sidebar_sponsor_support_widget',
            __('Sidebar Sponsor Support Widget', 'donacion'),
            array('support_subtitle' => __('Blog Sidebar Author Image,Author Position,Author Name,Author Social', 'donacion'))
        );
    }

    // ========== FRONTEND OUTPUT ==========
    public function widget($args, $instance) {
         echo wp_kses_post( $args['before_widget']);
        // fields 
        $widget_title       = !empty($instance['widget_title']) ? $instance['widget_title'] : '';
        $support_bg        = !empty($instance['support_bg']) ? $instance['support_bg'] : '';
        $support_title       = !empty($instance['support_title']) ? $instance['support_title'] : '';

        ?>
        <?php if(!empty($widget_title)):?>
            <div class="sidebar_title">
                <h4 class="sidebar_title_text has_border"><span class="theme-1">//</span><?php echo esc_html($widget_title)?></h4>
            </div>
        <?php endif;?>
        <div class="advertise_img">
            <a href="<?php the_permalink();?>"><img src="<?php echo (!empty($support_bg)) ? esc_url($support_bg) : '' ;?>" alt="img"></a>
           <?php if(!empty($support_title)):?>
                <div class="advertise_abs">
                    <span><?php echo esc_html($support_title);?></span>
                </div>
            <?php endif;?>
        </div>
        <?php
        echo wp_kses_post( $args['after_widget']);
    }

    // ========== BACKEND FORM ==========
    public function form($instance) {
        $widget_title       = !empty($instance['widget_title']) ? $instance['widget_title'] : '';
        $support_bg        = !empty($instance['support_bg']) ? $instance['support_bg'] : '';
        $support_title        = !empty($instance['support_title']) ? $instance['support_title'] : '';
        ?>

        <p>
            <label><?php echo esc_html__('Widget Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('widget_title')); ?>" type="text" value="<?php echo esc_attr($widget_title); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Support Bg:','donacion');?></label>
            <input class="widefat upload-image" name="<?php echo esc_attr($this->get_field_name('support_bg')); ?>" type="text" value="<?php echo esc_attr($support_bg); ?>">
            <button class="button select-media"><?php echo esc_html__('Upload Image','donacion');?></button>
        </p>
        <p>
            <label><?php echo esc_html__('Support Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('support_title')); ?>" type="text" value="<?php echo esc_attr($support_title); ?>">
        </p>
        <script>
           jQuery(document).ready(function($){
                $('.select-media').on('click', function(e){
                    e.preventDefault();
                    var button = $(this);
                    var input = button.prev('.upload-image');
                    var custom_uploader = wp.media({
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
            'support_bg'          => esc_url_raw($new_instance['support_bg'] ?? ''),
            'widget_title'         => wp_kses_post($new_instance['widget_title'] ?? ''),
            'support_title'         => wp_kses_post($new_instance['support_title'] ?? ''),
        );
    }

}

// Register widget
function register_sidebar_sponsor_support_widget() {
    register_widget('Donacion_Sponsor_Support_Widget');
}
add_action('widgets_init', 'register_sidebar_sponsor_support_widget');
