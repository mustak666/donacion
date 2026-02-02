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
class Donacion_Team_Author extends Widget_Base {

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
		return 'donacion-team-author';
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
		return __( 'Donacion Team Author', 'donacion-core' );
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
			'team_author',
			[
				'label' => esc_html__( 'Team Author', 'donacion-core' ),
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
				'sub_title',
				[
					'label' => esc_html__( 'Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Founder', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'title',
				[
					'label' => esc_html__( 'Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( 'Miranda H. Halim', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'url',
				[
					'label' => esc_html__( 'URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__( '#', 'donacion-core' ),
				]
			);

		$this->end_controls_section();

		// social 
		$this->start_controls_section(
			'team_social',
			[
				'label' => esc_html__( 'Team Social', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'fb_url',
				[
					'label' => esc_html__( 'Facbook URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'tw_url',
				[
					'label' => esc_html__( 'Twitter URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'be_url',
				[
					'label' => esc_html__( 'Bhence URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'yt_url',
				[
					'label' => esc_html__( 'Youtube URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
					'label_block' => true,
				]
			);
			$this->add_control(
				'li_url',
				[
					'label' => esc_html__( 'Linkedin URL', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( '#', 'donacion-core' ),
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
		$image_url = (!empty( $settings['image']['id'])) ? wp_get_attachment_image_url( $settings['image']['id'], 'full' ) :  $settings['image']['url'];
		$image_alt = get_post_meta( $settings['image']['id'], '_wp_attachment_image_alt', true );
		?>
			<div class="single_team text-center mb-30">
				<div class="team_thumb img_effect_white">
					<a href="<?php echo esc_url($settings['url']);?>"><img src="<?php echo esc_url($image_url);?>" alt="<?php echo esc_attr($image_alt);?>"></a>
				</div>

				<?php if(!empty($settings['sub_title'])):?>
				 <span class="designation"><?php echo esc_html($settings['sub_title']);?></span>
				<?php endif;?>

				<?php if(!empty($settings['title'])):?>
				  <h5 class="member_name"><a href="<?php echo esc_url($settings['url']);?>"><?php echo esc_html($settings['title']);?></a></h5>
			    <?php endif;?>

				<div class="member_social">
					<?php if(!empty($settings['fb_url'])):?>
					  <a href="<?php echo esc_url($settings['fb_url']);?>" class="facebook"><i class="fab fa-facebook-f"></i></a>
					<?php endif;?>

					<?php if(!empty($settings['tw_url'])):?>
					  <a href="<?php echo esc_url($settings['tw_url']);?>" class="twitter"><i class="fab fa-twitter"></i></a>
					<?php endif;?>

					<?php if(!empty($settings['be_url'])):?>
					  <a href="<?php echo esc_url($settings['be_url']);?>" class="behance"><i class="fab fa-behance"></i></a>
					<?php endif;?>

					<?php if(!empty($settings['yt_url'])):?>
					  <a href="<?php echo esc_url($settings['yt_url']);?>" class="youtube"><i class="fab fa-youtube"></i></a>
					<?php endif;?>

					<?php if(!empty($settings['li_url'])):?>
					   <a href="<?php echo esc_url($settings['li_url']);?>" class="youtube"><i class="fab fa-linkedin"></i></a>
				    <?php endif;?>
				</div>
			</div>
		<?php
	}

}
$widgets_manager->register( new Donacion_Team_Author() );