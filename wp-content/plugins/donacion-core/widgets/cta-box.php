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
class Donacion_Cta_Box extends Widget_Base {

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
		return 'donacion-cta-box';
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
		return __( 'Donacion Cta Box', 'donacion-core' );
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

		//box style
		$this->start_controls_section(
			'cta_box_style',
			[
				'label' => esc_html__( 'Cta Box Style', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );
			$this->add_control(
				'box_style',
				[
					'label' => esc_html__( 'Box Style', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'box_content',
					'options' => [
						'box_content' => esc_html__( 'Box Content', 'textdomain' ),
						'box_video' => esc_html__( 'Box Video', 'textdomain' ),
					],
				]
			);
		$this->end_controls_section();

		// box contnt 
		$this->start_controls_section(
			'cta_box',
			[
				'label' => esc_html__( 'Cta Box', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'box_style' => 'box_content',
				],
			],
		    );

			$this->add_control(
				'sub_title',
				[
					'label' => esc_html__( 'Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Make Donation', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Don’t make you hurter for saving this world. Just we are like postman for takeout to children.', 'donacion-core' ),
				]
			);

			$this->add_control(
				'btn_text',
				[
					'label' => esc_html__( 'Btn Text', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Donate Now', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'btn_url',
				[
					'label' => esc_html__( 'Btn URL', 'textdomain' ),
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

		
		$this->end_controls_section();

		// video 
		$this->start_controls_section(
			'cta_video',
			[
				'label' => esc_html__( 'Cta Box', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'box_style' => 'box_video',
				],
			],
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
		if ( ! empty( $settings['btn_url']['url'] ) ) {
			$this->add_link_attributes( 'btn_args', $settings['btn_url'] );
			$this->add_render_attribute( 'btn_args', 'class' ,'g_btn red_bg to_right1 rad-50 p-55' );
		}
		?>
		<?php if($settings['box_style'] == 'box_video' ):?>
			<?php if(!empty($settings['video_url'])):?>
				<div class="video_wrapper video_wrapper_3">
					<a href="<?php echo esc_url($settings['video_url']);?>" class="play_btn p-rel focus_theme-1"><i class="fas fa-play"></i></a>
				</div>
			<?php endif;?>
		<?php else:?>
			<div class="cta_single cta_color_1">
				<?php if(!empty($settings['sub_title'])):?>
				<span class="cta_sub"><?php echo esc_html($settings['sub_title']);?></span>
				<?php endif;?>
				<?php if(!empty($settings['title'])):?>
				<p><?php echo esc_html($settings['title']);?></p>
				<?php endif;?>
				<?php if(!empty($settings['btn_text'])):?>
				<a <?php $this->print_render_attribute_string( 'btn_args' ); ?>><?php echo esc_html($settings['btn_text']);?> <span></span></a>
				<?php endif;?>
			</div>
		<?php endif;?>
		<?php
	}

}
$widgets_manager->register( new Donacion_Cta_Box() );