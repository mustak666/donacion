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
class Donacion_Services_Box extends Widget_Base {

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
		return 'donacion-services-box';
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
		return __( 'Donacion Services Box', 'donacion-core' );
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
			'services_box_style',
			[
				'label' => esc_html__( 'Services Box Style', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
			);
			$this->add_control(
				'box_style',
				[
					'label' => esc_html__( 'Box Style', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'box_style_01',
					'label_block' => true,
					'options' => [
						'box_style_01' => esc_html__( 'Services Box Style 01', 'donacion-core' ),
						'box_style_02' => esc_html__( 'Services Box Style 02', 'donacion-core' ),
					],
				]
			);
		$this->end_controls_section();

		// content 
		$this->start_controls_section(
			'services_box',
			[
				'label' => esc_html__( 'Services Box', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'box_style' => 'box_style_01',
				],
			]
			);
			$this->add_control(
				'icon_flat',
				[
					'label' => esc_html__( 'Icon Flaticon', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'placeholder' => dc_kses( '<i class="flaticon-lotus-flower"></i>', 'donacion-core' ),
				]
			);

			$this->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Community & Culture', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'url',
				[
					'label' => esc_html__( 'URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);

		$this->end_controls_section();
		// content 

		$this->start_controls_section(
			'services_box_Content',
			[
				'label' => esc_html__( 'Services Box Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'box_style' => 'box_style_02',
				],
			]
			);
			$this->add_control(
				'box_thumb',
				[
					'label' => esc_html__( 'Box Thumb', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);			
			$this->add_control(
				'box_title',
				[
					'label' => esc_html__( 'Box Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Places to get lost', 'donacion-core' ),
				]
			);
			$this->add_control(
				'box_deg',
				[
					'label' => esc_html__( 'Box Degicnation', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Charity is the largest global for crowdfunding community with connecting nonprofits.', 'donacion-core' ),
				]
			);

			$this->add_control(
				'box_url',
				[
					'label' => esc_html__( 'Box Url', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
				]
			);

			$this->add_control(
				'btn_text',
				[
					'label' => esc_html__( 'Btn Text', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Become Donar', 'donacion-core' ),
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
		$image_url = (!empty( $settings['box_thumb']['id'])) ? wp_get_attachment_image_url( $settings['box_thumb']['id'], 'full' ) :  $settings['box_thumb']['url'];
		$image_alt = get_post_meta( $settings['box_thumb']['id'], '_wp_attachment_image_alt', true );
		?>
			<?php if($settings['box_style'] == 'box_style_02'):?>
				<div class="services_single">

					<div class="services_img">
						<a href="<?php echo esc_url($settings['box_url']);?>">
							<img src="<?php echo esc_url($image_url);?>" alt="<?php echo esc_attr($image_alt);?>">
						</a>
					</div>
					
					<div class="services_text">
						<?php if(!empty($settings['box_url']) && !empty($settings['box_title'])):?>
						   <h5 class="services_title"><a href="<?php echo esc_url($settings['box_url']);?>"><?php echo esc_html($settings['box_title']);?></a></h5>
						<?php else:?>
						  <h5 class="services_title"><?php echo esc_html($settings['box_title']);?></h5>
						<?php endif;?>
						<?php if(!empty($settings['box_deg'])):?>
						  <p><?php echo esc_html($settings['box_deg']);?></p>
						<?php endif;?>
						<?php if(!empty($settings['btn_text'])):?>
						  <button class="service_btn"><?php echo esc_html($settings['btn_text']);?></button>
						<?php endif;?>
					</div>
				</div>
			<?php else:?>
			<div class="services-box">
				<?php if(!empty($settings['title']) || !empty($settings['icon_flat'])):?>
					<a href="<?php echo esc_url($settings['url']);?>" class="single_iconbox text-center theme-1 mb-40">
						<?php echo dc_kses($settings['icon_flat']);?>
						<h5 class="icon_title"><?php echo esc_html($settings['title']);?></h5>
					</a>
				<?php endif;?>
			</div>
			<?php endif;?>
		<?php
	}

}
$widgets_manager->register( new Donacion_Services_Box() );