<?php
class Donors_Post_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'donors_post_widget',
            __('Campaign Donors Widget', 'textdomain'),
            ['description' => __('Show campaign donors from Charitable', 'textdomain')]
        );
    }

    /** Frontend */
    public function widget($args, $instance) {

        // Only show on single campaign page
        if ( ! is_singular('campaign') || ! class_exists('Charitable') ) {
            return;
        }

        $title = ! empty($instance['title']) ? $instance['title'] : 'Donors Post';
        $count = ! empty($instance['count']) ? absint($instance['count']) : 5;

            $campaign_id = get_the_id();
            $campaign    = charitable_get_campaign( $campaign_id );

            if ( ! $campaign ) {
                return;
            }

            // Use the Query class to find donations for this specific campaign
            $donations_query = new Charitable_Donations_Query( array(
                'campaign_id' => $campaign_id,
                'status'      => 'charitable-completed', // Only show successful donations
                'number' => $count,
            ) );

            $donations = $donations_query->get_donations();

        echo $args['before_widget'];
        ?>

            <?php if(!empty($title)):?>
                <div class="single_widget_title">
                    <h4 class="widget_title_text has_border">
                        <?php echo esc_html($title); ?>
                    </h4>
                </div>
            <?php endif;?>
            <?php if(!empty($donations)):?>
                <div class="donor_post_wrapper">
                    <?php foreach($donations as $donation): 
                        $donor = $donation->get_donor();
                        $donor_url = $donor->user_url;
                        $donar_avater =  $donor->get_avatar( 60 );
                        $donar_name =  $donor->get_name();
                        $amount = $donation->get( 'amount_formatted' );
                        $date = $donation->get( 'date' );

                        ?>
                        <div class="single_donor_post">
                            <?php if(!empty($donar_avater)):?>
                            <div class="donar_post_img"><a href="<?php echo esc_url($donor_url);?>"><?php echo $donar_avater;?></a></div>
                            <?php endif;?>
                            <div class="donar_post_content">
                                <h5 class="donar_name"><a href="volunteer-details.html"><?php echo wp_trim_words($donar_name,4);?></a></h5>
                                <div class="donar_meta">
                                    <a href="<?php echo esc_url($donor_url);?>" class="donar_amount theme-1 sep"><?php echo esc_html($amount);?></a>
                                    <a href="<?php echo esc_url($donor_url);?>" class="donar_date theme-2"><i class="fal fa-calendar-alt"></i> <?php echo esc_html($date);?></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;?>
                </div>
            <?php endif;?>
        <?php
        echo $args['after_widget'];
    }

    /** Admin Form */
    public function form($instance) {

        $title = $instance['title'] ?? 'Donors Post';
        $count = $instance['count'] ?? 5;
        ?>
        <p>
            <label>Title</label>
            <input class="widefat" type="text"
                   name="<?php echo $this->get_field_name('title'); ?>"
                   value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label>Number of Donors</label>
            <input class="widefat" type="number" min="1"
                   name="<?php echo $this->get_field_name('count'); ?>"
                   value="<?php echo esc_attr($count); ?>">
        </p>
        <?php
    }

    /** Save */
    public function update($new, $old) {
        return [
            'title' => sanitize_text_field($new['title']),
            'count' => absint($new['count']),
        ];
    }
}

/** Register Widget */
add_action('widgets_init', function () {
    register_widget('Donors_Post_Widget');
});
