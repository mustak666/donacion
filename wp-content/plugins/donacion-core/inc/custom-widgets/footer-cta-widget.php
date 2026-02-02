<?php
// ==============================
//  Footer Info Widget (Full Version)
// ==============================
class Donacion_Footer_Cta_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'Donacion_Footer_Cta',
            __('Donacion Footer CTA', 'donacion'),
            array('description' => __('Address,mail and number here', 'donacion'))
        );
    }

    // ========== FRONTEND OUTPUT ==========
    public function widget($args, $instance) {
        echo donacian_kses_post($args['before_widget']);
        
        $widget_title = !empty($instance['widget_title']) ? $instance['widget_title'] : '';

        $widget_address = !empty($instance['widget_address']) ? $instance['widget_address'] : '';

        $contect_info_phone = !empty($instance['contect_info_phone']) ? $instance['contect_info_phone'] : '';
        $contect_info_phone_url = !empty($instance['contect_info_phone_url']) ? $instance['contect_info_phone_url'] : '';
       
        $contect_info_mail = !empty($instance['contect_info_mail']) ? $instance['contect_info_mail'] : '';
        $contect_info_mail_url   = !empty($instance['contect_info_mail_url']) ? $instance['contect_info_mail_url'] : '';

       ?>
            <?php if(!empty($widget_title)):?>
                <div class="footer_widget_title mb-25">
                    <h4 class="footer_title footer_title_2"><?php echo esc_html($widget_title)?></h4>
                </div>
            <?php endif;?>
            <div class="footer_info_content">
                <?php if(!empty($widget_address)):?>
                    <p><?php echo donacian_kses_post($widget_address);?></p>
                <?php endif;?>

                <?php if(!empty($contect_info_phone)):?>
                    <p><a href="tel:<?php echo esc_attr($contect_info_phone_url);?>">
                    <?php echo donacian_kses_post($contect_info_phone);?>
                    </a></p>
                <?php endif;?>

                <?php if(!empty($contect_info_mail)):?>
                    <p><a href="mailto:<?php echo esc_attr($contect_info_mail_url);?>">
                        <?php echo donacian_kses_post($contect_info_mail);?>
                    </a></p>
                <?php endif;?>
            </div>
        <?php

        echo donacian_kses_post($args['after_widget']);
    }

    // ========== BACKEND FORM ==========
    public function form($instance) {

        $widget_title = !empty($instance['widget_title']) ? $instance['widget_title'] : '';

        $widget_address = !empty($instance['widget_address']) ? $instance['widget_address'] : '';

        $contect_info_phone = !empty($instance['contect_info_phone']) ? $instance['contect_info_phone'] : '';
        $contect_info_phone_url = !empty($instance['contect_info_phone_url']) ? $instance['contect_info_phone_url'] : '';
       
        $contect_info_mail = !empty($instance['contect_info_mail']) ? $instance['contect_info_mail'] : '';
        $contect_info_mail_url   = !empty($instance['contect_info_mail_url']) ? $instance['contect_info_mail_url'] : '';     

        ?>

        <!-- Widget Title  -->
        <p>
            <label><?php echo esc_html__('Widget Title:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('widget_title')); ?>" type="text" value="<?php echo esc_html($widget_title); ?>">
        </p>
        <!-- Widget Title  -->

        <!-- contect info title  -->
        <p>
            <label><?php echo esc_html__('Contect Info Address:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('widget_address')); ?>" type="text" value="<?php echo donacian_kses_post($widget_address); ?>">
        </p>
        <!-- contect info title  -->

        <!-- contect info phone  -->
        <p>
            <label><?php echo esc_html__('Contect Info Phone URL:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('contect_info_phone_url')); ?>" type="text" value="<?php echo esc_attr($contect_info_phone_url); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Contect Info Phone:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('contect_info_phone')); ?>" type="text" value="<?php echo esc_html($contect_info_phone); ?>">
        </p>
        <!-- contect info phone  -->

        <!-- contect info mail  -->
        <p>
            <label><?php echo esc_html__('Contect Info Mail URL:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('contect_info_mail_url')); ?>" type="text" value="<?php echo esc_attr($contect_info_mail_url); ?>">
        </p>

        <p>
            <label><?php echo esc_html__('Contect Info Mail:','donacion');?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('contect_info_mail')); ?>" type="text" value="<?php echo esc_html($contect_info_mail); ?>">
        </p>
        <!-- contect info mail  -->

        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = [];
        foreach($new_instance as $key => $value) {
            if(in_array($key, ['widget_address','contect_info_phone','contect_info_mail'])) {
                $instance[$key] = donacian_kses_post($value); // changed: sanitize_text_field
            } elseif(in_array($key, ['contect_info_phone_url','contect_info_mail_url'])) {
                $instance[$key] = esc_attr($value); // changed: esc_url_raw
            }elseif(in_array($key,['widget_title'])){
                $instance[$key] = sanitize_text_field($value);
            }
            else {
                $instance[$key] = sanitize_text_field($value);
            }
        }
        return $instance;
    }
}

// Register widget
function donacion_register_footer_cta_widget() {
    register_widget('Donacion_Footer_Cta_Widget');
}
add_action('widgets_init', 'donacion_register_footer_cta_widget');
