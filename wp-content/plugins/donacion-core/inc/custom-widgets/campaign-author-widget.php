<?php
// ==============================
//  Footer Info Widget (Full Version)
// ==============================
class Campaign_Author_widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'campaign_author_info',
            __('Campaign Author Info', 'donacion'),
            array('author_deg' => __('Campaign Sidebar Author Image,Author Position,Author Name,Author Social', 'donacion'))
        );
    }

    // ========== FRONTEND OUTPUT ==========
    public function widget($args, $instance) {
        echo donacian_kses_post($args['before_widget']);

        $image        = ! empty( $instance['image'] ) ? $instance['image'] : '';
        $name         = ! empty( $instance['name'] ) ? $instance['name'] : '';
        $designation  = ! empty( $instance['designation'] ) ? $instance['designation'] : '';
        $profile_url  = ! empty( $instance['profile_url'] ) ? $instance['profile_url'] : '#';
        $donate_text         = ! empty( $instance['donate_text'] ) ? $instance['donate_text'] : '';
        $donate_url   = ! empty( $instance['donate_url'] ) ? $instance['donate_url'] : '#';
        $verified     = ! empty( $instance['verified'] );

        // AUTO SHARE (current page)
        $share_url   = urlencode( get_permalink() );
        $share_title = urlencode( get_the_title() );

        ?>

        <div class="person_widget text-center">
            <?php if(!empty($image)):?>
                <div class="widget_person_img">
                    <a href="<?php echo esc_url($profile_url);?>"><img src="<?php echo esc_url($image);?>" alt="img"></a>
                    <span class="check_sign"><i class="fal fa-check"></i></span>
                </div>  
            <?php endif;?>
            <?php if(!empty($name)):?>
                <div class="person_designation widget_mb25">
                    <h5 class="person_nam f_size24"><a href="<?php echo esc_url($profile_url);?>"><?php echo esc_html($name);?></a></h5>
                    <?php if(!empty($designation)):?>
                    <span class="person_surname"><?php echo esc_html($designation);?></span>
                    <?php endif;?>
                </div>
            <?php endif;?>

            <div class="feature_buttons widget_buttons">
                <?php if(!empty($donate_text)):?>
                  <a href="<?php echo esc_url($donate_url);?>" class="g_btn hbtn_1 to_right1 i_left rad-30"><i class="fal fa-heart"></i><?php echo esc_html($donate_text);?><span></span></a>
                <?php endif;?>

                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>"
                   target="_blank"
                   class="reply_btn theme-2">
                    <i class="fal fa-reply"></i>
                </a>

            </div>

        </div>

        <?php
         echo donacian_kses_post($args['after_widget']);
    }

    // ========== BACKEND FORM ==========
    public function form($instance) {
        $image        = ! empty( $instance['image'] ) ? $instance['image'] : '';
        $name         = ! empty( $instance['name'] ) ? $instance['name'] : '';
        $designation  = ! empty( $instance['designation'] ) ? $instance['designation'] : '';
        $profile_url  = ! empty( $instance['profile_url'] ) ? $instance['profile_url'] : '#';
        $donate_text         = ! empty( $instance['donate_text'] ) ? $instance['donate_text'] : '';
        $donate_url   = ! empty( $instance['donate_url'] ) ? $instance['donate_url'] : '#';
        $verified     = ! empty( $instance['verified'] );

        ?>


        <p>
            <label><?php echo esc_html__('Author Image URL:','donacion');?></label>
            <input class="widefat upload-image" name="<?php echo esc_attr($this->get_field_name('image')); ?>" type="text" value="<?php echo esc_attr($image); ?>">
            <button class="button select-media"><?php echo esc_html__('Upload Image','donacion');?></button>
        </p>


        <p>
            <label><?php echo esc_html__('Author Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('name')); ?>" type="text" value="<?php echo esc_attr($name); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Author Deg:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('designation')); ?>" type="text" value="<?php echo esc_attr($designation); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Author URL:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('profile_url')); ?>" type="text" value="<?php echo esc_attr($profile_url); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Btn Text:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('donate_text')); ?>" type="text" value="<?php echo esc_attr($donate_text); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Btn URL:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('donate_url')); ?>" type="text" value="<?php echo esc_attr($donate_url); ?>">
        </p>
        
        <p>
            <input type="checkbox"
                   <?php checked( $verified ); ?>
                   name="<?php echo $this->get_field_name('verified'); ?>">
            <label><?php echo esc_html__('Show Verified Badge','donacion');?></label>
        </p>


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
            'image'          => esc_url_raw($new_instance['image'] ?? ''),
            'name'         => sanitize_text_field($new_instance['name'] ?? ''),
            'designation'   => sanitize_text_field($new_instance['designation'] ?? ''),
            'donate_text'   => sanitize_text_field($new_instance['donate_text'] ?? ''),
            'profile_url'  => esc_url_raw($new_instance['profile_url'] ?? ''),
            'donate_url'  => esc_url_raw($new_instance['donate_url'] ?? ''),
            'verified'     => ! empty( $new['verified'] ) ? 1 : 0,
        );
    }

}

// Register widget
function register_campaign_author_widget() {
    register_widget('Campaign_Author_widget');
}
add_action('widgets_init', 'register_campaign_author_widget');
