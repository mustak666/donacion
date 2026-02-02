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
class Donacion_About_Us_Quote extends Widget_Base {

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
		return 'donacion-about-us-quote';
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
		return __( 'Donacion About Us Quote', 'donacion-core' );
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

		//   content pert 
		$this->start_controls_section(
			'about_us_content',
			[
				'label' => esc_html__( 'About Us Content', 'donacion-core' ),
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
			$this->add_control(
				'about_us_summery',
				[
					'label' => esc_html__( 'About Us Summery', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Helped Fund 24,537 Projects in 24 Countries,Benefiting Over 8.2 Million People.', 'donacion-core' ),
					'label_block' => true,
				]
			);
		$this->end_controls_section();


		// Btn
		$this->start_controls_section(
			'btn',
			[
				'label' => esc_html__( 'BTN', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );
			$this->add_control(
				'btn_link',
				[
					'label' => esc_html__( 'Btn Link', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::URL,
					'options' => [ 'url', 'is_external', 'nofollow' ],
					'default' => [
						'url' => '',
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
					'default' => esc_html__( 'About Us', 'donacion-core' ),
					'label_block' => true,
				]
			);
		$this->end_controls_section();
	    // Btn

		// thumb
		$this->start_controls_section(
			'thumb',
			[
				'label' => esc_html__( 'Thumb Image', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );
			$this->add_control(
				'image',
				[
					'label' => esc_html__( 'Image', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);
			$this->add_control(
				'img_url',
				[
					'label' => esc_html__( 'Image URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
				]
			);

		$this->end_controls_section();
	    // thumb

		$this->start_controls_section(
			'about_us_review',
			[
				'label' => esc_html__( 'About Us Review', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
	       );
			
			$this->add_control(
				'review_icon',
				[
					'label' => esc_html__( 'Review Icon', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => dc_kses('<i class="flaticon-creativity"></i>','donacion-core'),
				]
			);
			$this->add_control(
				'review_num',
				[
					'label' => esc_html__( 'Review Number', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '40', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'review_per',
				[
					'label' => esc_html__( 'Review Peramiter', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '+', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'review_title',
				[
					'label' => esc_html__( 'Review Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Years Experience', 'donacion-core' ),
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
			if ( ! empty( $settings['btn_link']['url'] ) ) {
				$this->add_link_attributes( 'btn_args', $settings['btn_link'] );
				$this->add_render_attribute( 'btn_args', 'class' , 'g_btn trans_btn rad-50 p-45' );
			}
		$image_url = (!empty( $settings['image']['id'])) ? wp_get_attachment_image_url( $settings['image']['id'], 'full' ) :  $settings['image']['url'];
		$image_alt = get_post_meta( $settings['image']['id'], '_wp_attachment_image_alt', true );
		?>
            <section class="about_area about_area_2 pt-120 pb-100">
                <div class="container">
                    <div class="row flex-column-reverse flex-lg-row">
                        <div class="col-xxl-6 col-xl-6 col-lg-6">
                            <div class="about_wrapper">
								<div class="section_title">
									<?php if(!empty($settings['about_us_sub_title'])) : ?>
									<span class="sub_title"><i class="fal fa-heart"></i> <?php echo esc_html($settings['about_us_sub_title']);?></span>
									<?php endif;?>
									<?php if(!empty($settings['about_us_title'])):?>
									<h3 class="title"><?php echo donacian_kses_post($settings['about_us_title']);?></h3>
									<?php endif;?>
								</div>
								<?php if(!empty($settings['about_us_content'])):?>
									<p class="mb-40 n_mb20"><?php echo esc_html($settings['about_us_content']);?></p>
								<?php endif;?>
								<?php if(!empty($settings['about_us_summery'])):?>
									<div class="about_summary">
										<p><?php echo dc_kses($settings['about_us_summery']);?></p>
									</div>
								<?php endif;?>

                                <a <?php $this->print_render_attribute_string( 'btn_args' ); ?>><?php echo esc_html($settings['btn_text']);?><span></span></a>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-6 col-lg-6">
                            <div class="about_img_wrapper_2 w_img border_radius10 ml-100">
                                <a href="<?php echo esc_url($settings['img_url']);?>"><img src="<?php echo esc_url($image_url);?>" alt="<?php echo esc_attr($image_alt);?>"></a>
								<div class="about_champ_card about_abs2">
                                    <?php echo dc_kses($settings['review_icon']);?>
									<?php if(!empty($settings['review_num'])):?>
                                      <h3 class="abs_numb"><?php echo esc_html($settings['review_num']);?> <span class="plus"><?php echo esc_html($settings['review_per']);?></span></h3>
									<?php endif;?>
									<?php if(!empty($settings['review_title'])):?>
                                      <span><?php echo esc_html($settings['review_title']);?></span>
									<?php endif;?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
		<?php
	}

}
$widgets_manager->register( new Donacion_About_Us_Quote() );