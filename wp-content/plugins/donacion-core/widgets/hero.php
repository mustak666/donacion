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
class Donacion_Hero extends Widget_Base {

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
		return 'donacion-hero';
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
		return __( 'Donacion Hero', 'donacion-core' );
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
			'hero_control',
			[
				'label' => esc_html__( 'Hero Control', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
			);
			$this->add_control(
				'hero_style',
				[
					'label' => esc_html__( 'Hero Style', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'hero_1',
					'label_block' => true,
					'options' => [
						'hero_1' => esc_html__( 'Hero 01', 'donacion-core' ),
						'hero_2' => esc_html__( 'Hero 02', 'donacion-core' ),
						'hero_3' => esc_html__( 'Hero 03', 'donacion-core' ),
					],
				]
			);
		$this->end_controls_section();

		$this->start_controls_section(
			'hero_section',
			[
				'label' => esc_html__( 'Hero Stactic', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'hero_style' => ['hero_1','hero_3'],
				],
			]
		    );
			$this->add_control(
				'hero_bg',
				[
					'label' => esc_html__( 'Hero Bg Image', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
					'condition' => [
						'hero_style' => 'hero_1',
					],
				]
			);
			$this->add_control(
				'hero_sub_title',
				[
					'label' => esc_html__( 'Hero Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Change a child,s life with', 'donacion-core' ),
					'label_block' => true,
					'condition' => [
						'hero_style' => 'hero_3',
					],
				]

			);
			$this->add_control(
				'hero_title',
				[
					'label' => esc_html__( 'Hero Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '<span>Make</span> <br> Donation', 'donacion-core' ),
					'label_block' => true,
				]

			);
			$this->add_control(
				'hero_btn_link',
				[
					'label' => esc_html__( 'Hero Btn Link', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::URL,
					'options' => [ 'url', 'is_external', 'nofollow' ],
					'default' => [
						'url' => '#',
						'is_external' => true,
						'nofollow' => true,
					],
					'label_block' => true,
					'condition' => [
						'hero_style' => 'hero_1',
					],
				]
			);
			$this->add_control(
				'hero_btn_text',
				[
					'label' => esc_html__( 'Hero Btn Text', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( ' Explore Causes', 'donacion-core' ),
					'label_block' => true,
					'condition' => [
						'hero_style' => 'hero_1',
					],
				]
			);

		$this->end_controls_section();

		$this->start_controls_section(
			'hero_slider',
			[
				'label' => esc_html__( 'Hero Slider', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'hero_style' => 'hero_2',
				],
			]
		    );
			$repeater = new \Elementor\Repeater();
			$repeater->add_control(
				'slider_bg',
				[
					'label' => esc_html__( 'Slider Bg Image', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);
			$repeater->add_control(
				'slider_shape',
				[
					'label' => esc_html__( 'Slider Shape', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);
			$repeater->add_control(
				'slider_title',
				[
					'label' => esc_html__( 'Slider Title', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Change a Child s Life', 'textdomain' ),
				]
			);
			$repeater->add_control(
				'slider_des',
				[
					'label' => esc_html__( 'Slider Description', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Organization Set Up to Provide Help and Raise ', 'textdomain' ),
				]
			);
			$repeater->add_control(
				'slider_btn_link_1',
				[
					'label' => esc_html__( 'Slider BTN Link 01', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::URL,
					'options' => [ 'url', 'is_external', 'nofollow' ],
					'default' => [
						'url' => '#',
						'is_external' => true,
						'nofollow' => true,
					],
					'label_block' => true,
				]
			);
			$repeater->add_control(
				'slider_btn_1_text',
				[
					'label' => esc_html__( 'Hero Btn 01 Text', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( ' Our Causes', 'donacion-core' ),
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'slider_btn_link_2',
				[
					'label' => esc_html__( 'Slider BTN Link 02', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::URL,
					'options' => [ 'url', 'is_external', 'nofollow' ],
					'default' => [
						'url' => '#',
						'is_external' => true,
						'nofollow' => true,
					],
					'label_block' => true,
				]
			);
			$repeater->add_control(
				'slider_btn_2_text',
				[
					'label' => esc_html__( 'Hero Btn 02 Text', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Lern More', 'donacion-core' ),
					'label_block' => true,
				]
			);

			$this->add_control(
				'slider_list',
				[
					'label' => esc_html__( 'Slider List', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'default' => [
						[
							'slider_title' => esc_html__( 'Change a Child s Life', 'textdomain' ),
							'slider_des' => esc_html__( 'Organization Set Up to Provide Help and Raise ', 'textdomain' ),
						],
						[
							'slider_title' => esc_html__( 'Change a Child s Life', 'textdomain' ),
							'slider_des' => esc_html__( 'Organization Set Up to Provide Help and Raise ', 'textdomain' ),
						],
					],
					'title_field' => '{{{ slider_title }}}',
				]
			);
			$repeater2 = new \Elementor\Repeater();
			$repeater2->add_control(
				'slider_meta_title',
				[
					'label' => esc_html__( 'Slider Meta Title', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Education', 'textdomain' ),
				]
			);
			$repeater2->add_control(
				'slider_meta_url',
				[
					'label' => esc_html__( 'Slider Meta URL', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'textdomain' ),
				]
			);

			$this->add_control(
				'slider_meta',
				[
					'label' => esc_html__( 'Slider Meta', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater2->get_controls(),
					'default' => [
						[
							'slider_title2' => esc_html__( 'Education', 'textdomain' ),
						],
						[
							'slider_title2' => esc_html__( 'Medicle', 'textdomain' ),
						],
					],
					'title_field' => '{{{ slider_title2 }}}',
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

		// btn_url_setting 
		if ( ! empty( $settings['hero_btn_link']['url'] ) ) {
			$this->add_link_attributes( 'hero_btn_link', $settings['hero_btn_link'] );
			$this->add_render_attribute( 'hero_btn_link', 'class' ,'g_btn theme1_bg to_right2 slider_btn i_left rad-30 p-35' );
		}

		?>
		<?php if(!empty($settings['hero_style'] == 'hero_2')):?>
            <section class="hero_area fix">
				<?php if(!empty($settings['slider_list'])):?>
					<div class="swiper-container slider-active">
						<div class="swiper-wrapper">
							<?php foreach($settings['slider_list'] as $list):
							if ( ! empty( $list['slider_btn_link_1']['url'] ) ) {
								$this->add_link_attributes( 'btn_args', $list['slider_btn_link_1'] );
								$this->add_render_attribute( 'slider_btn_link_1', 'class' ,'g_btn theme1_bg to_rightout_heading rad-30 mr-20' );
							}
							if ( ! empty( $list['slider_btn_link_2']['url'] ) ) {
								$this->add_link_attributes( 'btn_args2', $list['slider_btn_link_2'] );
								$this->add_render_attribute( 'btn_args2', 'class' ,'g_btn heading_bg  to_right1 rad-30' );
							}
							$shape_img_url = (!empty($list['slider_shape']['id']))? wp_get_attachment_image_url($list['slider_shape']['id']) : $list['slider_shape']['url'];

							$image_alt = get_post_meta( $list['slider_shape']['id'], '_wp_attachment_image_alt', true );
							?>
							<div class="hero_wrapper hero_height p-rel d-flex align-items-center justify-content-center swiper-slide">
							<?php if(!empty($list['slider_bg']['url'])):?>
							   <div class="slide-bg" data-background="<?php echo esc_url($list['slider_bg']['url']);?>"></div>
							<?php endif;?>
							<?php if(!empty($shape_img_url)):?>
							<div class="img_center hero_shape" data-animation="fadeInUp" data-delay="0.9s"><img src="<?php echo esc_url($shape_img_url);?>" alt="<?php echo esc_attr($image_alt);?>"></div>
							<?php endif;?>
								<div class="hero_single p-rel">
									<div class="container">
										<div class="row">
											<div class="col-xxl-12 text-center">
												<div class="hero_content">
													<?php if(!empty($settings['slider_meta'])):?>
														<div class="hero_meta" data-animation="fadeInUp" data-delay="0.3s">
															<?php foreach($settings['slider_meta'] as $meta_item) : ?>
																<?php if(!empty($meta_item['slider_meta_title'])):?>
																<a href="<?php echo esc_url($meta_item['slider_meta_url']);?>"><?php echo esc_html($meta_item['slider_meta_title']);?></a>
																<?php endif;?>
															<?php endforeach;?>
														</div>
													<?php endif;?>

													<?php if(!empty($list['slider_title'])):?> 
													<h3 class="hero_title" data-animation="fadeInUp" data-delay="0.5s"><?php echo dc_kses($list['slider_title']);?></h3>
													<?php endif;?>

													<?php if(!empty($list['slider_des'])):?>
													<p data-animation="fadeInUp" data-delay="0.7s"><?php echo dc_kses($list['slider_des']);?></p>
													<?php endif;?>

													<?php if(!empty($list['slider_btn_1_text']) || !empty($list['slider_btn_2_text'])):?>
														<div class="hero_buttons mt-35" data-animation="fadeInUp" data-delay="0.9s">
															<?php if(!empty($list['slider_btn_1_text'])):?>
															<a <?php $this->print_render_attribute_string( 'btn_args2' );?>><?php echo esc_html($list['slider_btn_1_text']);?><span></span></a>
															<?php endif;?>

															<?php if(!empty($list['slider_btn_2_text'])):?>
															<a <?php $this->print_render_attribute_string( 'btn_args2' );?>><?php echo esc_html($list['slider_btn_2_text']);?><span></span></a>
															<?php endif;?>
														</div>
													<?php endif;?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<?php endforeach;?>
						</div>
					</div>
				<?php endif;?>
            </section>
		<?php elseif(!empty($settings['hero_style'] == 'hero_3')):?>
            <section class="hero_area">
                <div class="hero_wrapper_3 p-rel">
                    <div class="hero_single">
                        <div class="container">
                            <div class="row">
                                <div class="col-xxl-12 text-center">
                                    <div class="hero_content">
										<?php if(!empty($settings['hero_sub_title'])):?>
											<span class="sub_content"><?php echo esc_html($settings['hero_sub_title']);?></span>
										<?php endif;?>
										<?php if(!empty($settings['hero_title'])):?>
                                        <h3 class="hero_title hero_title3"><?php echo dc_kses($settings['hero_title']);?></h3>
										<?php endif;?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
		<?php else:?>
            <section class="slider_area">
                <div class="img_topleft"><img data-depth="1" src="<?php echo get_template_directory_uri();?>/assets/img/slider/lefttop.png" alt="img"></div>
                <div class="img_topright"><img data-depth="1.3" src="<?php echo get_template_directory_uri();?>/assets/img/slider/righttop.png" alt="img"></div>
                <div class="img_bottomleft"><img data-depth="1.5" src="<?php echo get_template_directory_uri();?>/assets/img/slider/bottomleft.png" alt="img"></div>
                <div class="slider_active">
                    <div class="single_slider slider_height p-rel d-flex align-items-center align-items-md-end">
                       <?php if(!empty($settings['hero_bg']['url'])):?>
							<div class="img_bottomright">
								<img data-depth="0.8" src="<?php echo esc_url($settings['hero_bg']['url']);?>" alt="img">
							</div>
                       <?php endif;?>
						<div class="container">
                            <div class="row">
                                <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-9">
                                    <div class="slider_content text_space">
                                        <div class="slider_text text_overlay">
											<?php if(!empty($settings['hero_title'])):?>
                                               <h2 class="slider_title"><?php echo dc_kses($settings['hero_title']);?></h2>
											<?php endif;?>

											<?php if(!empty($settings['hero_btn_text'])):?>
												<div class="slider_button">
													<a <?php $this->print_render_attribute_string( 'hero_btn_link' );?>>
														<i class="fal fa-heart"></i> <?php echo esc_html($settings['hero_btn_text']);?><span></span>
													</a>
												</div>
											<?php endif;?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
		<?php endif;?>
		<?php
	}

}
$widgets_manager->register( new Donacion_Hero() );