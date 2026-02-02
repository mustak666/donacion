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
class Donacion_Join_Us extends Widget_Base {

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
		return 'donacion-join_us';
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
		return __( 'Donacion Join Us', 'donacion-core' );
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
		// slider 
		$this->start_controls_section(
			'join_us_slider',
			[
				'label' => esc_html__( 'Join Us Slider', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'image_url',
			[
				'label' => esc_html__( 'Image Url', 'donacion-core' ),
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
        $this->add_control(
			'image_list',
			[
				'label' => esc_html__( 'Image List', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'list_title' => esc_html__( 'Item 01', 'donacion-core' ),
					],
					[
						'list_title' => esc_html__( 'Item 02', 'donacion-core' ),
					],
				],
				'title_field' => '{{{ list_title }}}',
			]
		);
		$this->end_controls_section();

		// content 
		$this->start_controls_section(
			'join_us_content',
			[
				'label' => esc_html__( 'Join Us Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'sub_title',
			[
				'label' => esc_html__( 'Sub Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Join Us', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Become an volunteer for save children', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'content',
			[
				'label' => esc_html__( 'Content', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'NewLook unlike many traditional plastic surgery centers in San Diego, are industry recognized experts in a wide variety of with an cosmetic procedure and are dedicated', 'donacion-core' ),
				'label_block' => true,
			]
		);
		
		$this->add_control(
			'btn_link',
			[
				'label' => esc_html__( 'Btn Link', 'donacion-core' ),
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

		$this->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Btn Text', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( ' Explore Causes', 'donacion-core' ),
				'label_block' => true,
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
		if ( ! empty( $settings['btn_link']['url'] ) ) {
			$this->add_link_attributes( 'btn_args', $settings['btn_link'] );
			$this->add_render_attribute( 'btn_args', 'class' ,'g_btn theme1_bg to_right2 i_right rad-30 p-45' );
		}
		?>
            <div class="support_area mtm-294 pb-90">
                <div class="container">
                    <div class="support_bg white-bg">
                        <div class="row">
							<?php if(!empty($settings['image_list'])) :?>
								<div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12">
									<div class="support_images_active swiper-container dots_style">
										<div class="swiper-wrapper">
											<?php foreach($settings['image_list'] as $list):
												$image_id = (!empty($list['image']['id'])) ? wp_get_attachment_image_url( $list['image']['id'], 'full' ) : $list['image']['url'];
												$image_alt = (!empty($list['image']['id'])) ? get_post_meta($list['image']['id'], '_wp_attachment_image_alt', true) : '';
												// img url 
												if ( ! empty( $list['image_url']['url'] ) ) {
													$this->add_link_attributes( 'img_arg', $list['image_url'] );
												}
											?>
												<div class="support_img_single swiper-slide img_effect_white">
													<a <?php $this->print_render_attribute_string( 'img_arg' ); ?>><img src="<?php echo esc_url($image_id);?>" alt="<?php echo esc_attr($image_alt);?>"></a>
												</div>
											<?php endforeach;?>
										</div>
										<!-- Add Pagination -->
										<div class="swiper-pagination-join text-center"></div>
									</div>
								</div>
							<?php endif;?>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 d-flex align-items-center">
                                <div class="support_wrapper">

                                    <div class="section_title">
										<?php if(!empty($settings['sub_title'])):?>
                                          <span class="sub_title"><i class="fal fa-users"></i> <?php echo esc_html($settings['sub_title']);?></span>
										<?php endif;?>

										<?php if(!empty($settings['title'])):?>
                                          <h3 class="title"><?php echo dc_kses($settings['title']);?></h3>
										<?php endif;?>

                                    </div>

									<?php if(!empty($settings['content'])):?>
                                      <p class="mb-45"><?php echo dc_kses($settings['content']);?></p>
									<?php endif;?>
									<?php if(!empty($settings['btn_text'])):?>
                                       <a <?php $this->print_render_attribute_string( 'btn_args' ); ?>><?php echo esc_html($settings['btn_text']);?><i class="fal fa-long-arrow-right"></i><span></span></a>
									<?php endif;?>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Join_Us() );