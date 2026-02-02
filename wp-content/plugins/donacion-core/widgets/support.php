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
class Donacion_Support extends Widget_Base {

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
		return 'donacion-support';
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
		return __( 'Donacion Support', 'donacion-core' );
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
			'choose_content',
			[
				'label' => esc_html__( 'Choose Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'icon_style',
			[
				'label' => esc_html__( 'Icon Style', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'fontawesome',
				'options' => [
					'fontawesome' => esc_html__( 'Fontawesome', 'textdomain' ),
					'svg' => esc_html__( 'Svg', 'textdomain' ),
				],
			]
		);

        $repeater->add_control(
			'icon',
			[
				'label' => esc_html__( 'Icon', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
				'condition' => [
					'icon_style' => 'fontawesome'
				],
			]
		);

		$repeater->add_control(
			'svg',
			[
				'label' => esc_html__( 'SVG', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
				'condition' => [
					'icon_style' => 'svg'
				],
			]
		);

		$repeater->add_control(
			'choose_number',
			[
				'label' => esc_html__( 'Choose Number', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '01', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$repeater->add_control(
			'choose_title',
			[
				'label' => esc_html__( 'Choose Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Places to get lost', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$repeater->add_control(
			'choose_content',
			[
				'label' => esc_html__( 'Choose Content', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Lorem ipsum dolor sit ametco bns ectetur adi pisicing elit sed do eiusmod tempor incid.', 'donacion-core' ),
				'label_block' => true,
			]
		);
        $this->add_control(
			'choose_list',
			[
				'label' => esc_html__( 'Choose List', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'choose_title' => esc_html__( 'Places to get lost', 'donacion-core' ),
						'choose_content' => esc_html__( 'Charity is the largest global for crowdfunding community with connecting nonprofits.', 'donacion-core' ),
					],
					[
						'choose_title' => esc_html__( 'Free Refuge Shelter', 'donacion-core' ),
						'choose_content' => esc_html__( 'Lorem ipsum dolor sit ametco bns ectetur adi pisicing elit sed do eiusmod tempor incid.', 'donacion-core' ),
					],
				],
				'title_field' => '{{{ choose_title }}}',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'support_form',
			[
				'label' => esc_html__( 'Support Form', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'support_title',
			[
				'label' => esc_html__( 'Support Title', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Support Us', 'donacion-core' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'support_des',
			[
				'label' => esc_html__( 'Support Description', 'donacion-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Support Us', 'donacion-core' ),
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
            <div class="support_area_2">
                <div class="container pt-120">
                    <div class="row">
                        <div class="col-xxl-6 col-xl-6 col-lg-12 col-sm-12">
                            <div class="section_title mb-55">
                                <span class="sub_title"><i class="fal fa-heart"></i>Why Choose Us</span>
                                <h3 class="title">The perfect help</h3>
                            </div>
                            <div class="row">
								<?php foreach($settings['choose_list'] as $list):?>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-sm-6">
                                    <div class="choose_single_card theme-2 p-rel mb-30">
                                        <div class="choose_abs theme-2">
											<?php if(!empty($list['icon_style'] == 'svg')):?>
												<?php echo dc_kses($list['svg']);?>
											<?php else :?>
												<?php \Elementor\Icons_Manager::render_icon( $list['icon'], [ 'aria-hidden' => 'true' ] ); ?>
											<?php endif;?>
                                        </div>
										<?php if(!empty($list['choose_number'])):?>
                                        <span class="card_number"><?php echo esc_html($list['choose_number']);?></span>
										<?php endif;?>
                                        <div class="choose_card_content">
											<?php if(!empty($list['choose_title'])):?>
                                            <h5 class="choose_card_title"><?php echo esc_html($list['choose_title']);?></h5>
											<?php endif;?>
											<?php if(!empty($list['choose_content'])):?>
                                            <p><?php echo esc_html($list['choose_content']);?></p>
											<?php endif;?>
                                        </div>
                                    </div>
                                </div>
								<?php endforeach;?>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-6 col-lg-12 col-sm-12 d-flex align-items-center text-center">
                            <div class="single-support p-rel ml-50 mb-30" data-background="assets/img/bg/support_bg.jpg">
                                <form action="#">
                                    <div class="support-wrapper p-rel">
										<?php if(!empty($settings['support_title'])):?>
                                         <h4 class="support_title"><?php echo esc_html($settings['support_title']);?></h4>
										<?php endif;?>
										<?php if(!empty($settings['support_des'])):?>
                                          <p class="mb-35 opacity_6"><?php echo esc_html($settings['support_des']);?></p>
										<?php endif;?>
										
										 <?php echo do_shortcode('[charitable_donation_form]'); ?>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Support() );