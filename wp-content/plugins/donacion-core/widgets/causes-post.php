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
class Donacion_Causes_Post extends Widget_Base {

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
		return 'donacion-causes-post';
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
		return __( 'Donacion Causes Post', 'donacion-core' );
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

		$this->start_controls_section(
			'causes_btn',
			[
				'label' => esc_html__( 'Causes Button', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'button_text',
				[
					'label' => esc_html__( 'Button Text', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__('Lode More','donacion-core'),
					'label_block' => true,
				]
			);

			$this->add_control(
				'button_url',
				[
					'label' => esc_html__( 'Button URL', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__('#','donacion-core'),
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
    ?>

		<section class="causes_area gray-bg pt-120 pb-85">
			<div class="container">
				<div class="row">
					<div class="col-xxl-12 text-center">
						<div class="cause_button_wrapper mb-25">
							<nav>
								<div class="nav tab_buttons" id="nav-tab" role="tablist">
								<button class="nav-link active"
										id="nav-home-tab"
										data-bs-toggle="tab"
										data-bs-target="#nav-home"
										type="button"
										role="tab"
										aria-controls="nav-home"
										aria-selected="true">
									<?php echo esc_html__('All Categories','donacion-core');?>
								</button>
								<?php if(!empty($settings['cat_includ'])) : foreach($settings['cat_includ'] as $key => $item):
									$category = get_term_by('slug',$item,'campaign_category');
									if(! $category) continue;
								?>
									<button class="nav-link"
										data-bs-toggle="tab"
										data-bs-target="#tab-<?php echo esc_attr( $item ); ?>"
										type="button">
										<?php echo esc_html( $category->name ); ?>
									</button>
								<?php endforeach;endif;?>
								</div>
							</nav>
						</div>
					</div>
				</div>

				<div class="tab-content" id="nav-tabContent">
					<div class="tab-pane fade active show" id="nav-home" role="tabpanel" aria-labelledby="tab-home-tab">
						<div class="row">
							<?php 
							$post_args = [
								'post_type'      => 'campaign',
								'posts_per_page' => $settings['post_show'],
								'order'          => $settings['order'],
								'orderby'        => $settings['order_by'],
							];

							$post_query = new \WP_Query( $post_args );

							if ( $post_query->have_posts() ) : ?>
								<?php while ( $post_query->have_posts() ) : $post_query->the_post();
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
								<div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
									<div class="single_cause mb-30">
										<div class="single_cause_img_wrapper">
											<div class="single_cause_img w_img img_effect_white">
												<a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
											</div>
											<div class="progress cause_progress">
												<div class="progress-bar" role="progressbar" data-width="<?php echo esc_attr($percentage);?>%" aria-valuenow="<?php echo esc_attr($percentage);?>" aria-valuemin="0" aria-valuemax="100"><span><?php echo esc_html($percentage);?>%</span></div>
											</div>
										</div>

										<div class="single_cause_content">
											<div class="single_cause">
												<span class="sub_title"><?php echo (!empty($categories)) ? esc_html(donacion_get_cat_data($categories,', ','name')): 'uncategory'; ?></span>
												<h3 class="title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
											</div>
											<div class="single_cause_meta">
												<div class="single_meta d-inline-block">
													<span class="meta_text clr_theme1"><i class="fal fa-globe"></i> Goal</span>
													<span class="meta_price clr_theme1"><?php echo esc_html($goal);?></span>
												</div>
												<div class="single_meta d-inline-block">
													<span class="meta_text clr_theme2"><i class="fal fa-users"></i> Raised</span>
													<span class="meta_price clr_theme2"><?php echo esc_html($raised);?></span>
												</div>
												<div class="single_meta d-inline-block">
													<span class="meta_text clr_theme3"><i class="fal fa-reply"></i> To go</span>
													<span class="meta_price clr_theme3"><?php echo esc_html($to_go);?></span>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php endwhile;wp_reset_postdata(); endif;?>	
						</div>
					</div>
					<?php if(!empty($settings['cat_includ'])) : foreach ($settings['cat_includ'] as $item ) : ?>
						<div class="tab-pane fade" id="tab-<?php echo esc_attr($item);?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr($item);?>-tab">
							<div class="row">
								<?php 
								$cat_args = [
									'post_type'      => 'campaign',
									'posts_per_page' => $settings['post_show'],
									'order'          => $settings['order'],
									'orderby'        => $settings['order_by'],
									'tax_query'      => [
										[
											'taxonomy' => 'campaign_category',
											'field'    => 'slug',
											'terms'    => $item,
										]
									],
								];

								$cat_query = new \WP_Query( $cat_args );

								if ( $cat_query->have_posts() ) : ?>
									<?php while ( $cat_query->have_posts() ) : $cat_query->the_post();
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
									<div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
										<div class="single_cause mb-30">
											<div class="single_cause_img_wrapper">
												<div class="single_cause_img w_img img_effect_white">
													<a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
												</div>
												<div class="progress cause_progress">
													<div class="progress-bar" role="progressbar" data-width="<?php echo esc_attr($percentage);?>%" aria-valuenow="<?php echo esc_attr($percentage);?>" aria-valuemin="0" aria-valuemax="100"><span><?php echo esc_html($percentage);?>%</span></div>
												</div>
											</div>

											<div class="single_cause_content">
												<div class="single_cause">
													<span class="sub_title"><?php echo (!empty($categories)) ? esc_html(donacion_get_cat_data($categories,', ','name')): 'uncategory'; ?></span>
													<h3 class="title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
												</div>
												<div class="single_cause_meta">
													<div class="single_meta d-inline-block">
														<span class="meta_text clr_theme1"><i class="fal fa-globe"></i> Goal</span>
														<span class="meta_price clr_theme1"><?php echo esc_html($goal);?></span>
													</div>
													<div class="single_meta d-inline-block">
														<span class="meta_text clr_theme2"><i class="fal fa-users"></i> Raised</span>
														<span class="meta_price clr_theme2"><?php echo esc_html($raised);?></span>
													</div>
													<div class="single_meta d-inline-block">
														<span class="meta_text clr_theme3"><i class="fal fa-reply"></i> To go</span>
														<span class="meta_price clr_theme3"><?php echo esc_html($to_go);?></span>
													</div>
												</div>
											</div>
										</div>
									</div>
								<?php endwhile;wp_reset_postdata(); endif;?>	
							</div>
						</div>
					<?php endforeach; endif; ?>
				</div>
				<div class="row">
					<?php if(!empty($settings['button_text'])):?>
						<div class="cause_button text-center mt-10 mb-30">
							<a href="<?php echo esc_url($settings['button_url']);?>" class="cause_btn g_btn to_right1 rad-30"><?php echo esc_html($settings['button_text']);?> <i class="far fa-plus"></i> <span></span></a>
						</div>
					<?php endif;?>
				</div>
			</div>
		</section>
    <?php
}


}
$widgets_manager->register( new Donacion_Causes_Post() );