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
class Donacion_About_Us extends Widget_Base {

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
		return 'donacion-about-us';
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
		return __( 'Donacion About Us', 'donacion-core' );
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
		$this->about_us_tab_content();
	}

	protected function about_us_tab_content(){
		// item long 
		$this->start_controls_section(
			'about_us_box_item_long',
			[
				'label' => esc_html__( 'About Us Box Item Long', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );
			$this->add_control(
				'about_us_long_thumb',
				[
					'label' => esc_html__( 'About Us long Thumb', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$this->add_control(
				'about_us_long_title',
				[
					'label' => esc_html__( 'About Us long Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Pure Water', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'about_us_long_url',
				[
					'label' => esc_html__( 'About Us long Url', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
		$this->end_controls_section();
		// item long 

		// item circle 
		$this->start_controls_section(
			'about_us_box_item_circle',
			[
				'label' => esc_html__( 'About Us Box Item Cirecle ', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'about_us_circle_thumb',
				[
					'label' => esc_html__( 'About Us Circle Thumb', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$this->add_control(
				'about_us_circle_title',
				[
					'label' => esc_html__( 'About Us Circle Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Education', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'about_us_circle_url',
				[
					'label' => esc_html__( 'About Us Circle Url', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
		$this->end_controls_section();
	      // item circle 

		// item short 
		$this->start_controls_section(
			'about_us_box_item_short',
			[
				'label' => esc_html__( 'About Us Box Item Short ', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'about_us_short_thumb',
				[
					'label' => esc_html__( 'About Us Short Thumb', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$this->add_control(
				'about_us_short_title',
				[
					'label' => esc_html__( 'About Us Short Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Medical & Health', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'about_us_short_url',
				[
					'label' => esc_html__( 'About Us Short Url', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
		$this->end_controls_section();
	      // item short 

		//   content pert 
		$this->start_controls_section(
			'about_us_content_section',
			[
				'label' => esc_html__( 'About Us Content Section', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'about_us_sub_title',
			[
				'label' => esc_html__( 'About Us Sub Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'About Us', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'about_us_title',
			[
				'label' => esc_html__( 'About Us Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Fight for right cause for save the world', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'about_us_content',
			[
				'label' => esc_html__( 'About Us Content', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'NewLook unlike many traditional plastic surgery centers in San Diego, are industry recognized experts in a wide variety of cosmetic procedure and are dedicated to providing customers.', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'about_us_services',
			[
				'label' => esc_html__( 'About Us Services', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
	     	);
			$repeater = new \Elementor\Repeater();

			$repeater->add_control(
				'about_us_services_title',
				[
					'label' => esc_html__( 'About Us Service Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Food & water charity', 'donacion-core' ),
					'label_block' => true,
				]
			);

			$this->add_control(
				'about_us_services_list',
				[
					'label' => esc_html__( 'About Us Services List', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'default' => [
						[
							'about_us_services_title' => esc_html__( 'Title #1', 'textdomain' ),
						],
					],
					'title_field' => '{{{ about_us_services_title }}}',
				]
			);

		$this->end_controls_section();


		$this->start_controls_section(
			'about_us_review',
			[
				'label' => esc_html__( 'About Us Review', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
	       );

			$this->add_control(
				'about_us_review_bg',
				[
					'label' => esc_html__( 'Choose Image', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);			
			$this->add_control(
				'about_us_review_subtitle',
				[
					'label' => esc_html__( 'About Us Review Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '-Mironton T.', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'about_us_review_title',
				[
					'label' => esc_html__( 'About Us Review Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Life is a long lesson in humanity', 'donacion-core' ),
					'label_block' => true,
				]
			);

		$this->end_controls_section();
		//content pert 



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
            <!--about area start-->
            <section class="about_area pt-120 pb-80">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            <div class="about_img_wrapper fix mr-30">
                                <div class="row mb-40">
                                    <div class="col-12 custom_col">
                                        <a href="<?php echo (!empty($settings['about_us_long_url'])) ? esc_url($settings['about_us_long_url']) : '';?>" class="about_img w_img">
											<?php if(!empty($settings['about_us_long_thumb']['url'])):?>
                                              <img src="<?php echo esc_url($settings['about_us_long_thumb']['url']);?>" alt="<?php echo bloginfo();?>">
                                            <?php endif;?>
											<div class="about_img_text theme-2">
												<i class="flaticon-water-drop"></i>
												<?php if(!empty($settings['about_us_long_title'])):?>
													<h6 class="img_text"><?php echo esc_html($settings['about_us_long_title']);?></h6>
												<?php endif;?>
											</div>
                                        </a>
                                    </div>
                                </div>
                                <div class="row gutter_40">
                                    <div class="col-xxl-6 col-md-6 col-sm-6 custom_col mb-40">
                                        <a href="<?php echo (!empty($settings['about_us_circle_url'])) ? esc_url($settings['about_us_circle_url']) : '';?>" class="about_img w_img rad-50p fix">
											<?php if(!empty($settings['about_us_circle_thumb']['url'])):?>
                                              <img src="<?php echo esc_url($settings['about_us_circle_thumb']['url']);?>" alt="<?php echo bloginfo();?>">
                                            <?php endif;?>
											<div class="about_img_text theme-no1">
												<i class="flaticon-doctor"></i>
												<?php if(!empty($settings['about_us_circle_title'])):?>
													<h6 class="img_text"><?php echo esc_html($settings['about_us_circle_title']);?></h6>
												<?php endif;?>
											</div>
                                        </a>
                                    </div>
                                    <div class="col-xxl-6 col-md-6 col-sm-6 custom_col mb-40">
                                      <a href="<?php echo (!empty($settings['about_us_short_url'])) ? esc_url($settings['about_us_short_url']) : '';?>" class="about_img w_img">
											<?php if(!empty($settings['about_us_short_thumb']['url'])):?>
                                              <img src="<?php echo esc_url($settings['about_us_short_thumb']['url']);?>" alt="<?php echo bloginfo();?>">
                                            <?php endif;?>
											<div class="about_img_text theme-no">
												<i class="flaticon-stethoscope"></i>
												<?php if(!empty($settings['about_us_short_title'])):?>
													<h6 class="img_text"><?php echo esc_html($settings['about_us_short_title']);?></h6>
												<?php endif;?>
											</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex align-items-center">
                            <div class="about_wrapper_home pl-20">
									<div class="section_title">
										<?php if(!empty($settings['about_us_sub_title'])) : ?>
										<span class="sub_title"><i class="fal fa-heart"></i> <?php echo esc_html($settings['about_us_sub_title']);?></span>
										<?php endif;?>
										<?php if(!empty($settings['about_us_title'])):?>
										<h3 class="title"><?php echo donacian_kses_post($settings['about_us_title']);?></h3>
										<?php endif;?>
									</div>
									<?php if(!empty($settings['about_us_content'])):?>
									<p class="mb-45"><?php echo esc_html($settings['about_us_content']);?></p>
									<?php endif;?>
                                    <div class="row">
										<?php if(!empty($settings['about_us_services_list'])):?>
											<div class="col-xxl-5 col-xl-6 col-lg-6 col-md-6 col-sm-6">
												<ul class="about_list mtm-20 mb-30">
													<?php foreach($settings['about_us_services_list'] as $list):?>
													<li><?php echo esc_html($list['about_us_services_title']);?></li>
													<?php endforeach;?>
												</ul>
											</div>
										<?php endif;?>
										<div class="col-xxl-5 col-xl-6 col-lg-6 col-md-6 col-sm-6">  
											<div class="about_review text-center mb-30" data-background="<?php echo esc_url($settings['about_us_review_bg']['url']);?>
											">
												<?php if(!empty($settings['about_us_review_subtitle'])):?>
											    	<span class="author"><?php echo esc_html($settings['about_us_review_subtitle']);?></span>
												<?php endif;?>
												<?php if(!empty($settings['about_us_review_title'])):?>
												  <h5 class="review_text"><?php echo esc_html($settings['about_us_review_title']);?></h5>
												<?php endif;?>
											</div>
										</div>
									</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--about area end-->

		<?php
	}

}
$widgets_manager->register( new Donacion_About_Us() );