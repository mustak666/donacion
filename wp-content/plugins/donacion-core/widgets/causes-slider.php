<?php
namespace DonacionCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Hello World
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class Donacion_Causes_Slider extends Widget_Base {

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
		return 'donacion-causes-slider';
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
		return __( 'Donacion Causes Slider', 'donacion-core' );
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
			'causes_section',
			[
				'label' => esc_html__( 'Causes Section', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'bg_image',
				[
					'label' => esc_html__( 'BG Image', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$this->add_control(
				'post_show',
				[
					'label' => esc_html__( 'Post Show', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'default' => 4,
				]
			);

			$this->add_control(
				'cat_includ',
				[
					'label' => esc_html__( 'Category Include', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat('campaign_category'),
				]
			);
			$this->add_control(
				'cat_exclud',
				[
					'label' => esc_html__( 'Category Exclude', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat('campaign_category'),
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
				'post_type' => 'campaign',
				'order' => $settings['order'],
				'orderby' => $settings['order_by'],
				'posts_per_page' => !empty($settings['post_show']) ? $settings['post_show'] : -1,
		);
		if(!empty($settings['cat_includ']) || !empty($settings['cat_exclud'])){
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'campaign_category',
					'field'    => 'slug',
					'terms'    => !empty($settings['cat_exclud']) ? $settings['cat_exclud'] : $settings['cat_includ'],
					'operator' => !empty($settings['cat_exclud']) ? 'NOT IN' : 'IN',
				),
			);
		}

		$query = new \WP_Query( $args );
		?>
            <section class="causes_area grey-bg" style="background-image: url(<?php echo esc_url($settings['bg_image']['url']);?>);">
                <div class="container">
                    <div class="swiper-container cause_container_active">
                        <div class="swiper-wrapper">
						<?php if ( $query->have_posts() ) : ?>
							<?php while ( $query->have_posts() ) : $query->the_post();

							$campaign = charitable_get_campaign( get_the_id() );
							$goal_amount = $campaign->get_goal();
							$raised_amount = $campaign->get_donated_amount();

							$goal = charitable_format_money($campaign->get_goal());
							$raised = charitable_format_money($campaign->get_donated_amount());
							$currency_helper = charitable_get_currency_helper();
							$currency_symbol = $currency_helper->get_currency_symbol();
							$to_go = ( $raised_amount > 0 ) ? ( $goal_amount - $raised_amount ) : $goal_amount;	
							$percent = round(($raised_amount > 0) ? ($raised_amount / $goal_amount) * 100 : 0);
							$percentage = ($percent > 100) ? 100 : $percent ;
							$categories = get_the_terms( get_the_id(), 'campaign_category' );
							
							?>
                            <div class="single_cause swiper-slide mb-30">
								<?php if(has_post_thumbnail()):?>
                                <div class="single_cause_img img_effect_white p-rel">
                                    <a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
                                    <div class="progress_wrapper pbar_1">
                                        <div class="progress_circle" data-percentage="<?php echo esc_attr($percentage);?>">
                                            <span class="progress-left">
                                                <span class="progress-bar"></span>
                                            </span>
                                            <span class="progress-right">
                                                <span class="progress-bar"></span>
                                            </span>
                                            <div class="progress-value">
                                                <div>
                                                    <?php echo esc_html($percentage);?>%
                                                </div>
                                            </div>
                                        </div>
                                        <span><?php echo (!empty($categories)) ? esc_html(donacion_get_cat_data($categories,', ','name')): 'uncategory'; ?></span>
                                    </div>
                                </div>
								<?php endif;?>
                                <div class="single_cause_content single_cause_content_2">
                                    <div class="single_cause">
                                        <h3 class="title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
                                    </div>
                                    <div class="single_cause_meta">
                                        <div class="single_meta d-inline-block">
                                            <span class="meta_text clr_theme1"><i class="fal fa-globe"></i> <?php echo esc_html__('Goal','donacion-core');?></span>
                                            <span class="meta_price clr_theme1"><?php echo esc_html($goal);?></span>
                                        </div>
                                        <div class="single_meta d-inline-block">
                                            <span class="meta_text clr_theme2"><i class="fal fa-users"></i> <?php echo esc_html__('Raised','donacion-core');?></span>
                                            <span class="meta_price clr_theme2"><?php echo esc_html($raised);?></span>
                                        </div>
                                        <div class="single_meta d-inline-block">
                                            <span class="meta_text clr_theme3"><i class="fal fa-reply"></i> <?php echo esc_html__('To go','donacion-core');?></span>
                                            <span class="meta_price clr_theme3"><?php echo esc_html($currency_symbol) . esc_html($to_go);?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
						<?php endwhile;wp_reset_postdata(); endif;?>	
                        </div>
                    </div>
                </div>
            </section>
		<?php
	}

}
$widgets_manager->register( new Donacion_Causes_Slider() );