<?php
namespace DonacionCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use TEC\Events\Calendar_Embeds\Calendar_Embeds;
use TEC\Events\Calendar_Embeds\Template;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Hello World
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class Donacion_Events_List extends Widget_Base {

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'donacion-events_list';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Donacion Events List', 'donacion-core' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-posts-ticker';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'donacion_cat' ];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends() {
		return [ 'donacion-core' ];
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls() {
		$this->hero_tab_content();
	}

	protected function hero_tab_content(){

		$this->start_controls_section(
			'blog_news_feeds',
			[
				'label' => esc_html__( 'Events List', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'post_item',
				[
					'label' => esc_html__( 'Post Item', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'default' => 3,
					'label_block' => true,
				]
			);
			$this->add_control(
				'cat_include',
				[
					'label' => esc_html__( 'Category Include', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat('tribe_events_cat'),
				]
			);
			$this->add_control(
				'cat_exclude',
				[
					'label' => esc_html__( 'Category Exclude', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat('tribe_events_cat'),
				]
			);
			$this->add_control(
				'post_exclude',
				[
					'label' => esc_html__( 'Post Exclude', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => get_all_post('tribe_events'),
				]
			);
			$this->add_control(
				'order',
				[
					'label' => esc_html__( 'Order', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'ASC',
					'options' => [
						'ASC' => esc_html__( 'ASC', 'textdomain' ),
						'DSC'  => esc_html__( 'DSC', 'textdomain' ),
					],
				]
			);

			$this->add_control(
				'order_by',
				[
					'label' => esc_html__( 'Order', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'name',
					'options' => [
						'name' => esc_html__( 'Name', 'textdomain' ),
						'date'  => esc_html__( 'Date', 'textdomain' ),
						'title'  => esc_html__( 'Title', 'textdomain' ),
						'rand'  => esc_html__( 'Rand', 'textdomain' ),
					],
				]
			);

		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$args = array(
			'post_type'      => 'tribe_events',
			'order' => (!empty($settings['order'])) ? $settings['order'] : '',
			'orderby' => (!empty($settings['order_by'])) ? $settings['order_by'] : '',
			'posts_per_page' => (!empty($settings['post_item'])) ? $settings['post_item'] : 3,
			'post__not_in'   => (!empty($settings['post_exclude'])) ? $settings['post_exclude'] : NULL,
		);
		if(!empty($settings['cat_exclude']) || !empty($settings['cat_include'])){
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'tribe_events_cat',
					'field' => 'slug',
					'terms' => (!empty($settings['cat_exclude'])) ? $settings['cat_exclude'] : $settings['cat_include'],
					'operator' => (!empty($settings['cat_exclude'])) ? 'NOT IN' : 'IN',
				),
			);
		}
		$query = new \WP_Query( $args );
		?>
            <div class="f_event_area bg_cover p-rel pt-105 pb-120" data-background="assets/img/featureEvent/fevent_bg.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-12">
                            <div class="section_title text-center mb-45">
                                <span class="sub_title"><i class="fal fa-heart"></i> Events</span>
                                <h3 class="title">Featured Events</h3>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xxl-12">
                            <div class="fevent_table">
                                <div class="fevent_wrapper">
                                    <div class="fevent_heading bg_cover" data-background="assets/img/featureEvent/heading_bg.jpg" data-overlay="theme" data-opacity="9">
                                        <div class="fevent_heading_wrapper d-flex p-rel">
                                            <div class="fdate">Calender</div>
                                            <div class="fcontent">Details</div>
                                            <div class="fauthor">Author & Location</div>
                                            <div class="fbooking">Booking</div>
                                        </div>
                                    </div>
                                    <div class="single_fevent_wrapper">
									<?php if( $query->have_posts() ):?>
										<?php while($query->have_posts()): $query->the_post();
										  $event_id = get_the_id();
										  $categories = Calendar_Embeds::get_event_categories( $event_id );
										  $category = (donacion_get_cat_data($categories,', ','name'));
										//   var_dump(get_term_link($categories))
										?>
										    <div class="single_fevent event_border">
												<div class="fdate single_fdate theme-3"><span class="date">25</span><span>Feb</span></div>
												<div class="fcontent single_fcontent">

													<a href="event-details.html" class="sub_title theme-3"><?php echo esc_html($category);?></a>

													<h3 class="title theme-3"><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
												</div>
												<div class="fauthor single_fauthor">
													<a href="volunteer-details.html" class="fdot"><img src="assets/img/causes/donar1.jpg" alt="img"></a>
													<div class="fauthor_address">
														<a href="volunteer-details.html">Mark Salim</a>
														<span class="fauthor_location"><i class="fal fa-map-marker-alt"></i> 24/a New Town</span>
													</div>
												</div>
												<div class="fbooking single_fbooking">
													<a href="<?php the_permalink();?>" class="booking_btn theme-3 g_btn to_right3 rad-30">Book Your Seat <span></span></a>
												</div>
											</div>
									    <?php endwhile ; wp_reset_postdata(); endif;?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

		<?php
	}
}
$widgets_manager->register( new Donacion_Events_List() );