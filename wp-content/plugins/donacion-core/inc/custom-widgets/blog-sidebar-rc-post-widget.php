<?php
class Donacion_Blog_Sidebar_RC_Post_Widget extends WP_Widget {

    function __construct() {
        parent::__construct(
            'blog_sidebar_rc_post',
            __('Blog Sidebar Rc Post', 'donacion'),
            array('description' => __('Displays recent blog posts with thumbnail & date', 'donacion'))
        );
    }

    // Frontend output
    public function widget($args, $instance) {
        echo wp_kses_post($args['before_widget']);

        $widget_title = !empty($instance['widget_title']) ? $instance['widget_title'] : __('Recent Posts', 'donacion');
        $post_count = !empty($instance['post_count']) ? absint($instance['post_count']) : 4;


        $query = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => $post_count,
            'ignore_sticky_posts' => true,
        ));
        ?>

        <?php if(!empty($widget_title)):?>
            <div class="sidebar_title">
                <h4 class="sidebar_title_text has_border"><span class="theme-1">//</span><?php echo esc_html($widget_title)?></h4>
            </div>
        <?php endif;?>
        <div class="feed_widget_content">
            <?php if($query->have_posts()):?>
                <?php while($query->have_posts()) : $query->the_post();?>
                    <div class="single_feed_widget has_border">
                        <?php if( has_post_thumbnail() ):?>
                            <div class="feed_widget_img">
                                <a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
                            </div>
                        <?php endif;?>
                        <div class="feed_widget_text">
                            <h5 class="feed_widget_title theme-1"><a href="<?php the_permalink();?>"><?php the_title();?></a></h5>
                            <a href="#" class="feed_widget_date theme-1"><i class="fal fa-calendar-alt"></i><?php echo get_the_date();?></a>
                        </div>
                    </div>
                <?php endwhile;  wp_reset_postdata(); else:?>
                <p><?php echo esc_html__('No recent posts found.', 'donacion')?></p>
            <?php endif;?>
        </div>

    <?php
        echo wp_kses_post($args['after_widget']);
    }

    // Backend form
    public function form($instance) {
        $widget_title = isset($instance['widget_title']) ? esc_attr($instance['widget_title']) : __('Recent Posts', 'donacion');
        $post_count = isset($instance['post_count']) ? absint($instance['post_count']) : 3;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('widget_title')); ?>"><?php _e('Title:', 'donacion'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('widget_title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('widget_title')); ?>" type="text" 
                   value="<?php echo esc_attr($widget_title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('post_count')); ?>"><?php _e('Number of Posts:', 'donacion'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('post_count')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('post_count')); ?>" type="number" step="1" min="1" 
                   value="<?php echo esc_attr($post_count); ?>" size="3">
        </p>
        <?php
    }

    // Save data
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['widget_title'] = sanitize_text_field($new_instance['widget_title']);
        $instance['post_count'] = absint($new_instance['post_count']);
        return $instance;
    }
}

// Register widget
function register_donacion_blog_sidebar_rc_post_widget() {
    register_widget('Donacion_Blog_Sidebar_RC_Post_Widget');
}
add_action('widgets_init', 'register_donacion_blog_sidebar_rc_post_widget');
