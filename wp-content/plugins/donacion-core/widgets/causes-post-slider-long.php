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
class Donacion_Causes_Post_Slider_Long extends Widget_Base {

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
		return 'donacion-causes-post-slider-long';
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
		return __( 'Donacion Causes Post Slider Long', 'donacion-core' );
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

		<section class="causes_area pt-110">
			<div class="container">
				<div class="row">
					<div class="col-xxl-12 text-center">
						<div class="cause_button_wrapper mb-0">
							<nav>
								<div class="nav tab_buttons feature_buttons justify-content-center" id="nav-tab" role="tablist">

									<button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">All Categories</button>
									<?php if(!empty($settings['cat_includ'])): foreach($settings['cat_includ'] as $key => $item):
										$category = get_term_by('slug',$item,'campaign_category');
										if(! $category) continue;
									?>
									<button class="nav-link" id="<?php echo esc_attr( $item ); ?>" data-bs-toggle="tab" data-bs-target="#nav-<?php echo esc_attr( $item ); ?>" type="button" role="tab" aria-controls="<?php echo esc_attr( $item ); ?>" aria-selected="false"><?php echo esc_html( $category->name ); ?></button>
								<?php endforeach;endif;?>
								</div>
							</nav>
						</div>
					</div>
				</div>

				<div class="tab-content" id="nav-tabContent">
					<div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
						<div class="swiper-container feature_cause_active">
							<div class="swiper-wrapper">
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
									$button_text = $campaign->get('donate_button_text',true);
									$share_url   = urlencode( get_permalink() );
								?>
									<div class="row g-0 justify-content-center swiper-slide">
										<div class="col-xxl-11 col-xl-12">
											<div class="feature_cause_wrapper">
												<div class="feature_single">
													<?php if(has_post_thumbnail()):?>
														<div class="feature_single_img">
															<?php the_post_thumbnail();?>
														</div>
													<?php endif;?>

													<div class="feature_single_content">
														<h4><?php the_title();?></h4>
														<p><?php echo wp_trim_words(get_the_content(),35);?></p>
														<div class="feature_progress_wrapper mb-25 mt-35">
															<div class="progress feature_progress">
																<div class="progress-bar" role="progressbar" data-width="<?php echo esc_attr($percentage);?>%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo esc_attr($percentage);?>%;"></div>
															</div>
														</div>
														<div class="single_cause_meta mb-45">
															<div class="single_meta feature_meta feature_border d-inline-block">
																<span class="meta_text red_clr"><i class="fal fa-globe"></i> Goal</span>
																<span class="meta_price red_clr"><?php echo esc_html($goal);?></span>
															</div>
															<div class="single_meta feature_meta feature_border d-inline-block">
																<span class="meta_text red_clr"><i class="fal fa-users"></i> Raised</span>
																<span class="meta_price red_clr"><?php echo esc_html($raised);?></span>
															</div>
															<div class="single_meta feature_meta d-inline-block">
																<span class="meta_text red_clr"><i class="fal fa-reply"></i> To go</span>
																<span class="meta_price red_clr"><?php echo esc_html($currency_symbol).esc_html($to_go);?></span>
															</div>
														</div>
														<div class="feature_buttons">
															<a href="donation.html"  class="g_btn theme1_bg to_right2 rad-50"><?php echo esc_html($button_text);?> <span></span></a>
															<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" class="reply_btn"><i class="fal fa-reply"></i></a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								<?php endwhile;wp_reset_postdata(); endif;?>	
							</div>
						</div>


					</div>
					<?php if($settings['cat_includ']): foreach ( $settings['cat_includ'] as $item ) : ?>
					<div class="tab-pane fade" id="nav-<?php echo esc_attr($item);?>" role="tabpanel" aria-labelledby="nav-<?php echo esc_attr($item);?>">
						<div class="swiper-container feature_cause_active">
							<div class="swiper-wrapper">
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
										$button_text = $campaign->get('donate_button_text',true);
										$share_url   = urlencode( get_permalink() );
									?>
										<div class="row g-0 justify-content-center swiper-slide">
											<div class="col-xxl-11 col-xl-12">
												<div class="feature_cause_wrapper">
													<div class="feature_single">
														<?php if(has_post_thumbnail()):?>
															<div class="feature_single_img">
																<?php the_post_thumbnail();?>
															</div>
														<?php endif;?>

														<div class="feature_single_content">
															<h4><?php the_title();?></h4>
															<p><?php echo wp_trim_words(get_the_content(),35);?></p>
															<div class="feature_progress_wrapper mb-25 mt-35">
																<div class="progress feature_progress">
																	<div class="progress-bar" role="progressbar" data-width="<?php echo esc_attr($percentage);?>%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo esc_attr($percentage);?>%;"></div>
																</div>
															</div>
															<div class="single_cause_meta mb-45">
																<div class="single_meta feature_meta feature_border d-inline-block">
																	<span class="meta_text red_clr"><i class="fal fa-globe"></i> Goal</span>
																	<span class="meta_price red_clr"><?php echo esc_html($goal);?></span>
																</div>
																<div class="single_meta feature_meta feature_border d-inline-block">
																	<span class="meta_text red_clr"><i class="fal fa-users"></i> Raised</span>
																	<span class="meta_price red_clr"><?php echo esc_html($raised);?></span>
																</div>
																<div class="single_meta feature_meta d-inline-block">
																	<span class="meta_text red_clr"><i class="fal fa-reply"></i> To go</span>
																	<span class="meta_price red_clr"><?php echo esc_html($currency_symbol).esc_html($to_go);?></span>
																</div>
															</div>
															<div class="feature_buttons">
																<a href="donation.html"  class="g_btn theme1_bg to_right2 rad-50"><?php echo esc_html($button_text);?> <span></span></a>
																<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" class="reply_btn"><i class="fal fa-reply"></i></a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
								<?php endwhile;wp_reset_postdata(); endif;?>	
							</div>
						</div>
					</div>
					<?php endforeach;endif;?>
				</div>
			</div>
		</section>				


    <?php
}
}
$widgets_manager->register( new Donacion_Causes_Post_Slider_Long() );