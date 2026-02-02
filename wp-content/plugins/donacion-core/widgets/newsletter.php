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
class Donacion_Newsletter extends Widget_Base {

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
		return 'donacion-newsletter';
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
		return __( 'Donacion Newsletter', 'donacion-core' );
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
			'newsletter_icons',
			[
				'label' => esc_html__( 'Newsletter Icons', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			],
		    );
			$this->add_control(
				'icon_style',
				[
					'label' => esc_html__( 'Icon Style', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'fontawesome',
					'options' => [
						'fontawesome' => esc_html__( 'Fontawesome Icon', 'textdomain' ),
						'svg' => esc_html__( 'SVG Icon', 'textdomain' ),
						'img' => esc_html__( 'Image Icon', 'textdomain' ),
					],
				]
			);  
			$this->add_control(
				'icon_font',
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
			$this->add_control(
				'icon_img',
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
			$this->add_control(
				'icon_svg',
				[
					'label' => esc_html__( 'Svg Or FlatIcon', 'kindaid-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'condition' => [
						'icon_style' => 'svg',
					],
				]
			);
		$this->end_controls_section();

		$this->start_controls_section(
			'newsletter_content',
			[
				'label' => esc_html__( 'Newsletter Content', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			],
		    );

			$this->add_control(
				'sub_title',
				[
					'label' => esc_html__( 'Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Support Hotline:', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '987 987 987 97', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title_url',
				[
					'label' => esc_html__( 'Title URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '987 987 987 97', 'donacion-core' ),
				]
			);

			$this->add_control(
				'title_2',
				[
					'label' => esc_html__( 'Title 02', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '034 654 765 78', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title_url_2',
				[
					'label' => esc_html__( 'Title URL 02', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '034 654 765 78', 'donacion-core' ),
				]
			);

		$this->end_controls_section();

		$this->start_controls_section(
			'newsletter_shortcode',
			[
				'label' => esc_html__( 'Newsletter Shortcode', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			],
		    );

			$this->add_control(
				'shortcode',
				[
					'label' => esc_html__( 'Shortcode', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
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
		if(!empty($settings['icon_img'])){
			$image_url = (!empty( $settings['icon_img']['id'])) ? wp_get_attachment_image_url( $settings['icon_img']['id'], 'full' ) :  $settings['icon_img']['url'];
			$image_alt = get_post_meta( $settings['icon_img']['id'], '_wp_attachment_image_alt', true );
		}
		?>
            <div class="subscribe_area">
                <div class="container">
                    <div class="footer_subscribe_wrapper">
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6">
                                <div class="hotline_wrapper mb-30">
                                    <a href="tel:<?php echo esc_attr($settings['title_url']);?>">
										<?php if($settings['icon_style'] == 'svg'):?>
											<?php echo dc_kses($settings['icon_svg']);?>
										<?php elseif($settings['icon_style'] == 'fontawesome'):?>
											<?php \Elementor\Icons_Manager::render_icon( $settings['icon_font'], [ 'aria-hidden' => 'true' ] ); ?>
										<?php else:?>
											<img src="<?php echo esc_url($image_url);?>" alt="<?php echo esc_url($image_alt);?>">
										<?php endif;?>
									</a>
                                    <div class="hotline_text">
										<?php if(!empty($settings['sub_title'])):?>
                                        <span class="sub_hottext"><?php echo esc_html($settings['sub_title']);?> </span>
										<?php endif;?>
										<?php if(!empty($settings['title'])):?>
											<span class="cell_number">
												<a href="tel:<?php echo esc_attr($settings['title_url']);?>"><?php echo esc_html($settings['title']);?></a>
												<?php if(!empty($settings['title_2'])):?>
													- 
													<a href="tel:<?php echo esc_attr($settings['title_url_2']);?>"><?php echo esc_html($settings['title_2']);?></a>
												<?php endif;?>
											</span>
										<?php endif;?>	
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 text-end">
                                <div class="subscribe_form mb-30">
                                   <?php echo do_shortcode($settings['shortcode']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Newsletter() );