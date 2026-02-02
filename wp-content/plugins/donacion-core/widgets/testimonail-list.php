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
class Donacion_Testimonail_List extends Widget_Base {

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
		return 'donacion-testimonail-list';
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
		return __( 'Donacion Testimonail List', 'donacion-core' );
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

		// content 
		$this->start_controls_section(
			'testimonail',
			[
				'label' => esc_html__( 'Testimonail', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$repeater = new \Elementor\Repeater();

			$repeater->add_control(
				'content',
				[
					'label' => esc_html__( 'Content', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia abset non.', 'donacion-core' ),
				]
			);

			$repeater->add_control(
				'author_img',
				[
					'label' => esc_html__( 'Author Image', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$repeater->add_control(
				'author_icon',
				[
					'label' => esc_html__( 'Author Icon', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
				]
			);

			$repeater->add_control(
				'author_title',
				[
					'label' => esc_html__( 'Author Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Ahmedulla M', 'donacion-core' ),
				]
			);
			$repeater->add_control(
				'author_post',
				[
					'label' => esc_html__( 'Author Post', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Founder Cryto Co.', 'donacion-core' ),
				]
			);
			$repeater->add_control(
				'author_url',
				[
					'label' => esc_html__( 'Author URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
				]
			);

			$this->add_control(
				'testi_list',
				[
					'label' => esc_html__( 'Testimonail List', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'default' => [
						[
							'author_title' => esc_html__( 'Ahmedulla M', 'textdomain' ),
							'author_post' => esc_html__( 'Founder Cryto Co.', 'textdomain' ),
						],
						[
							'author_title' => esc_html__( 'Andrella R.', 'textdomain' ),
							'author_post' => esc_html__( 'Founder Cryto Co.', 'textdomain' ),
						],
					],
					'title_field' => '{{{ author_title }}}',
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
			<div class="testimonial_area bg_cover p-rel">
				<div class="container">
					<div class="row">
						<div class="col-xxl-8 col-xl-10 col-lg-12">
							<div class="testimonial_wrapper">
							<div class="row">
								<?php foreach($settings['testi_list'] as $key => $list):
									$image_url = (!empty( $list['author_img']['id'])) ? wp_get_attachment_image_url( $list['author_img']['id'], 'full' ) :  $list['author_img']['url'];
									$image_alt = get_post_meta( $list['author_img']['id'], '_wp_attachment_image_alt', true );
									$item_down = ($key % 2 == 0) ? '' : 'space_t30';
								?>
									<div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6">
										<div class="testimonial_card mb-30 <?php echo esc_attr($item_down);?>">
											<?php if(!empty($list['content'])):?>
												<div class="testimonial_quote">
													<?php echo esc_html($list['content']);?>
												</div>
											<?php endif;?>
											<div class="testimonial_author">
												<div class="author_img">
													<a href="<?php echo esc_url($list['author_url']);?>">
														<img src="<?php echo esc_url($image_url);?>" alt="<?php echo esc_attr($image_alt);?>">
													</a>
												</div>
												<div class="author_text">
													<div class="review-icon">
														<?php
															$stars = min($list['author_icon'], 5);
															if(!empty($stars)){
																for ( $i = 1; $i <= $stars; $i++ ) {
																	echo ' <a href="#"><i class="fas fa-star"></i></a>';
																}
															}else{
																echo 'no review yet';
															}
														?>
													</div>
													<?php if(!empty($list['author_title'])):?>
														<div class="name_designation">
															<h5><a href="volunteer-details.html"><?php echo esc_html($list['author_title']);?> -</a>
															<?php if(!empty($list['author_post'])):?>
															<span><?php echo esc_html($list['author_post']);?></span>
															<?php endif;?>
															</h5>
														</div>
													<?php endif;?>
												</div>
											</div>
										</div>
									</div>
								<?php endforeach;?>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Testimonail_List() );