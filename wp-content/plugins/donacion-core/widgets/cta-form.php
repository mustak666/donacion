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
class Donacion_Cta_Form extends Widget_Base {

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
		return 'donacion-cta-form';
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
		return __( 'Donacion Cta Form', 'donacion-core' );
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
		$this->cta_tab_content();
	}

	protected function cta_tab_content(){
		$this->start_controls_section(
			'cta_form_section',
			[
				'label' => esc_html__( 'Cta Form Section', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'cta_form_bg_color',
			[
				'label' => esc_html__( 'Cta Form Bg Color', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta_custom_bg' => 'background-color: {{VALUE}}',
				],
			]
		);
		
		$this->add_control(
			'cta_form_sub_title',
			[
				'label' => esc_html__( 'Cta Form Sub Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Make Donation', 'donacion-core' ),
				'label_block' => true,
			]

		);
		$this->add_control(
			'cta_form_title',
			[
				'label' => esc_html__( 'Cta Form Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Become a Donar', 'donacion-core' ),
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
		?>
            <!--cta area start-->
            <section class="cta_area cta_custom_bg cta-bg text-white pt-90 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xxl-4 text-center text-xxl-start">
                            <div class="section_title_2 mb-30">
								<?php if(!empty($settings['cta_form_sub_title'])):?>
                                  <span class="sub_title_2"><?php echo esc_html($settings['cta_form_sub_title']);?></span>
								<?php endif;?>
								<?php if(!empty($settings['cta_form_title'])):?>
                                  <h3 class="section_title_2 mb-0"><?php echo esc_html($settings['cta_form_title']);?></h3>
							    <?php endif;?>
                            </div>
                        </div>
                        <div class="col-xxl-8">
                            <?php echo do_shortcode('[contact-form-7 id="67f85a2" title="Donacion Contect Form"]');?>
                        </div>
                    </div>
                </div>
            </section>
            <!--cta area end-->
		<?php
	}

}
$widgets_manager->register( new Donacion_Cta_Form() );