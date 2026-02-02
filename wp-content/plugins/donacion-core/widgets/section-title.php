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
class Donacion_Section_Title extends Widget_Base {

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
		return 'donacion-section-title';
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
		return __( 'Donacion Section Title', 'donacion-core' );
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
		$this->tab_content();
	}

	protected function tab_content(){
		$this->start_controls_section(
			'section_control',
			[
				'label' => esc_html__( 'Section Control', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
			);
			$this->add_control(
				'section_style',
				[
					'label' => esc_html__( 'Section Style', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'style_1',
					'label_block' => true,
					'options' => [
						'style_1' => esc_html__( 'Style 01', 'donacion-core' ),
						'style_2' => esc_html__( 'Style 02', 'donacion-core' ),
					],
				]
			);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_main',
			[
				'label' => esc_html__( 'Title And Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
			);
			$this->add_control(
				'icon_control',
				[
					'label' => esc_html__( 'Icon ON/OFF', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SWITCHER,
					'label_on' => esc_html__( 'On', 'textdomain' ),
					'label_off' => esc_html__( 'Off', 'textdomain' ),
					'return_value' => 'yes',
					'default' => 'yes',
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
				'back_title',
				[
					'label' => esc_html__( 'Back Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'News Feeds', 'donacion-core' ),
					'condition' =>[
						'section_style' => 'style_2',
					]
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
			<?php if($settings['section_style'] == 'style_2'):?>
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-12 text-center">
                            <div class="section_title mb-45">
								<?php if(!empty($settings['sub_title'])):?>
									<span class="sub_title sub_title_2">
										<?php if(!empty($settings['icon_control'])):?>
										<i class="fal fa-heart"></i> 
										<?php endif;?>
										<?php echo esc_html($settings['sub_title']);?>
									</span>
								<?php endif;?>
								<?php if(!empty($settings['title'])):?>
								    <h3 class="title"><?php echo esc_html($settings['title']);?></h3>
								<?php endif;?>
								<?php if(!empty($settings['back_title'])):?>
                                   <span class="back_title"><?php echo esc_html($settings['back_title']);?></span>
								<?php endif;?>
								<?php if(!empty($settings['content'])):?>
									<p><?php echo esc_html($settings['content']);?></p>
								<?php endif;?>
                            </div>
                        </div>
                    </div>
			    </div>
			<?php else:?>
				<div class="container">
					<?php if(!empty($settings['sub_title']) || !empty($settings['title'])):?>
						<div class="section_title mb-45">
							<?php if(!empty($settings['sub_title'])):?>
							<span class="sub_title">
								<?php if(!empty($settings['icon_control'])):?>
								<i class="fal fa-heart"></i> 
								<?php endif;?>
								<?php echo esc_html($settings['sub_title']);?></span>
							<?php endif;?>
							<?php if(!empty($settings['title'])):?>
							<h3 class="title"><?php echo esc_html($settings['title']);?></h3>
							<?php endif;?>
							<?php if(!empty($settings['content'])):?>
								<p><?php echo esc_html($settings['content']);?></p>
							<?php endif;?>
						</div>
					<?php endif;?>	
				</div>
			<?php endif;?>
		<?php
	}

}
$widgets_manager->register( new Donacion_Section_Title() );