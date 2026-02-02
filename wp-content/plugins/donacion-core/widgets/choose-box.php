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
class Donacion_Choose_Box extends Widget_Base {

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
		return 'donacion-choose-box';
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
		return __( 'Donacion Choose Box', 'donacion-core' );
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
			'section_main',
			[
				'label' => esc_html__( 'Title And Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'sub_title',
				[
					'label' => esc_html__( 'Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Insights', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'News Feeds', 'donacion-core' ),
				]
			);
			$this->add_control(
				'content',
				[
					'label' => esc_html__( 'Content', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'content pert hear', 'donacion-core' ),
				]
			);

		$this->end_controls_section();
		// content 
		$this->start_controls_section(
			'services_box',
			[
				'label' => esc_html__( 'Choose Box', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$repeater = new \Elementor\Repeater();

				$repeater->add_control(
					'icon_style',
					[
						'label' => esc_html__( 'Icon Style', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::SELECT,
						'default' => 'svg',
						'options' => [
							'fontawesome' => esc_html__( 'Fontawesome Icon', 'textdomain' ),
							'svg' => esc_html__( 'SVG Icon', 'textdomain' ),
							'img' => esc_html__( 'Image Icon', 'textdomain' ),
						],
					]
				);  
				$repeater->add_control(
					'icon',
					[
						'label' => esc_html__( 'Icon', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::ICONS,
						'default' => [
							'value' => 'fas fa-smile',
							'library' => 'fa-solid',
						],
						'condition' => [
							'icon_style' => 'fontawesome',
						],
					]
				);
				$repeater->add_control(
					'image_icon',
					[
						'label' => esc_html__( 'Icon Image', 'textdomain' ),
						'type' => \Elementor\Controls_Manager::MEDIA,
						'default' => [
							'url' => \Elementor\Utils::get_placeholder_image_src(),
						],
						'condition' => [
							'icon_style' => 'img',
						],
					]
				);
				$repeater->add_control(
					'svg',
					[
						'label' => esc_html__( 'Svg Or FlatIcon', 'kindaid-core' ),
						'type' => \Elementor\Controls_Manager::TEXTAREA,
						'condition' => [
							'icon_style' => 'svg',
						],
					]
				);


			$repeater->add_control(
				'number',
				[
					'label' => esc_html__( 'Number', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '137', 'donacion-core' ),
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Children and families', 'donacion-core' ),
				]
			);

			$this->add_control(
				'box_list',
				[
					'label' => esc_html__( 'Box List', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'default' => [
						[
							'number' => esc_html__( '137', 'textdomain' ),
							'title' => esc_html__( 'Children and families', 'textdomain' ),
						],
						[
							'number' => esc_html__( '139', 'textdomain' ),
							'title' => esc_html__( 'Idea and growth', 'textdomain' ),
						],
					],
					'title_field' => '{{{ number }}}',
				]
			);

		$this->end_controls_section();

		$this->start_controls_section(
			'video_section',
			[
				'label' => esc_html__( 'Video', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );
			$this->add_control(
				'video_url',
				[
					'label' => esc_html__( 'Video URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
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
           <div class="chooseus_area bg_cover p-rel">
               <div class="container">
                   <div class="row align-items-center">
                       <div class="col-xxl-7 col-xl-8 col-lg-12 col-md-12">
							<div class="section_title">
								<?php if(!empty($settings['sub_title'])):?>
								<span class="sub_title sub_title_2"><?php echo esc_html($settings['sub_title']);?></span>
								<?php endif;?>
								<?php if(!empty($settings['title'])):?>
								<h3 class="title title_2"><?php echo esc_html($settings['title']);?></h3>
								<?php endif;?>
							</div>
							<?php if(!empty($settings['content'])):?>
							<p class="mb-45"><?php echo dc_kses($settings['content']);?></p>
							<?php endif;?>
                           <div class="chooseus_wrapper">
								<?php if(!empty($settings['box_list'])):?>
									<div class="row space_r60">
										<?php foreach($settings['box_list'] as $key => $list):
											$num = $key + 1;
											$theme_num = ($num == 4) ? $key + 3 : $num;
										?>
											<div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
												<div class="choose_card theme-<?php echo esc_attr($theme_num);?> mb-30">
													<span class="choose_icon">
														<?php if($list['icon_style'] == 'fontawesome'):?>
														<?php \Elementor\Icons_Manager::render_icon( $list['icon'], [ 'aria-hidden' => 'true' ] ); ?>
														<?php elseif($list['icon_style'] == 'img'):?>
															<?php echo wp_get_attachment_image( $list['image_icon']['id'], 'full' );?>
														<?php else:?>
															<?php echo dc_kses($list['svg']);?>
														<?php endif;?>
													</span>
													<div class="choose_card_text">
														<?php if(!empty($list['number'])):?>
														<span class="card_numb"><?php echo esc_html($list['number']);?></span>
														<?php endif;?>
														<?php if(!empty($list['title'])):?>
														<span><?php echo esc_html($list['title']);?></span>
														<?php endif;?>
													</div>
												</div>
											</div>
										<?php endforeach;?>
									</div>
								<?php endif;?>
                           </div>
                       </div>
                       <div class="col-xxl-5 col-xl-4 col-lg-12">
							<?php if(!empty($settings['video_url'])):?>
								<div class="video_wrapper pl-70">
									<a href="<?php echo esc_url($settings['video_url']);?>" class="play_btn"><i class="fas fa-play"></i></a>
								</div>
							<?php endif;?>
                       </div>
                   </div>
               </div>
           </div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Choose_Box() );