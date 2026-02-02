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
class Donacion_Blog_Feeds extends Widget_Base {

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
		return 'donacion-blog-feeds';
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
		return __( 'Donacion Blog Feeds', 'donacion-core' );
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
			'feeds_control',
			[
				'label' => esc_html__( 'Feeds Control', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
			);
			$this->add_control(
				'feeds_style',
				[
					'label' => esc_html__( 'Feeds Style', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'feeds_style_1',
					'label_block' => true,
					'options' => [
						'feeds_style_1' => esc_html__( 'Feeds Style 01', 'donacion-core' ),
						'feeds_style_2' => esc_html__( 'Feeds Style 02', 'donacion-core' ),
					],
				]
			);
		$this->end_controls_section();


		$this->start_controls_section(
			'blog_news_feeds',
			[
				'label' => esc_html__( 'Blog News Feeds', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		    );

			$this->add_control(
				'post_item',
				[
					'label' => esc_html__( 'Post Item', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'default' => 3,
					'label_block' => true,
				]
			);
			$this->add_control(
				'cat_include',
				[
					'label' => esc_html__( 'Category Include', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat(),
				]
			);
			$this->add_control(
				'cat_exclude',
				[
					'label' => esc_html__( 'Category Exclude', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => post_cat(),
				]
			);
			$this->add_control(
				'post_exclude',
				[
					'label' => esc_html__( 'Post Exclude', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT2,
					'label_block' => true,
					'multiple' => true,
					'options' => get_all_post(),
				]
			);
			$this->add_control(
				'order',
				[
					'label' => esc_html__( 'Order', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'ASC',
					'options' => [
						'ASC' => esc_html__( 'ASC', 'textdomain' ),
						'DSC'  => esc_html__( 'DSC', 'textdomain' ),
					],
				]
			);

			$this->add_control(
				'order_by',
				[
					'label' => esc_html__( 'Order', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'name',
					'options' => [
						'name' => esc_html__( 'Name', 'textdomain' ),
						'date'  => esc_html__( 'Date', 'textdomain' ),
						'title'  => esc_html__( 'Title', 'textdomain' ),
						'rand'  => esc_html__( 'Rand', 'textdomain' ),
					],
				]
			);

		$this->end_controls_section();

		$this->start_controls_section(
			'blog_newsletter',
			[
				'label' => esc_html__( 'Blog Newsletter', 'donacion-core' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' =>[
					'feeds_style' => 'feeds_style_1',
				],
			],
			);
			$this->add_control(
				'news_sub_title',
				[
					'label' => esc_html__( 'Newsletter Sub Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__('Newsletter','donacion-core'),
					'label_block' => true,
				]
			);
			$this->add_control(
				'news_title',
				[
					'label' => esc_html__( 'Newsletter Title', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => esc_html__('Get Weekly Newsletter','donacion-core'),
					'label_block' => true,
				]
			);
			$this->add_control(
				'news_shortcode',
				[
					'label' => esc_html__( 'Newsletter Shortcode', 'donacion-core' ),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'placeholder' => esc_html__('type your shortcode here','donacion-core'),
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
		$args = array(
			'post_type'      => 'post',
			'order' => (!empty($settings['order'])) ? $settings['order'] : '',
			'orderby' => (!empty($settings['order_by'])) ? $settings['order_by'] : '',
			'posts_per_page' => (!empty($settings['post_item'])) ? $settings['post_item'] : 3,
			'post__not_in'   => (!empty($settings['post_exclude'])) ? $settings['post_exclude'] : NULL,
		);
		if(!empty($settings['cat_exclude']) || !empty($settings['cat_include'])){
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'category',
					'field' => 'slug',
					'terms' => (!empty($settings['cat_exclude'])) ? $settings['cat_exclude'] : $settings['cat_include'],
					'operator' => (!empty($settings['cat_exclude'])) ? 'NOT IN' : 'IN',
				),
			);
		}
		$query = new \WP_Query( $args );
		?>
			<?php if($settings['feeds_style'] == 'feeds_style_2'):?>
				<div class="nfeed_area nfeed_area_3">
					<div class="container">
						<div class="row">
						<?php if( $query->have_posts() ):?>
							<?php while($query->have_posts()): $query->the_post();
							$author_id = get_the_author_meta('ID');
							$author_name = get_the_author_meta( 'nicename', $author_id);
							$author_url = get_the_author_meta( 'url', $author_id);
							$categories = get_the_category(get_the_ID());
							$category_link = get_category_link( $categories );

						    ?>
							<div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-6">
								<div class="nfeed_single_3 w_img mb-30">
									<?php if(has_post_thumbnail()):?>
										<div class="single_feed_img img_effect_white">
											<a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
										</div>
									<?php endif;?>
									<div class="nfeed_content_wrapper_3 has_abs_card">
										<?php if(has_post_thumbnail()):?>
											<div class="date_card feed_card nhas_abs">
												<span class="events_date feed_date"><?php echo esc_html(get_the_date('d'));?></span>
												<span class="events_month"><?php echo esc_html(get_the_date('M'));?></span>
											</div>
										<?php endif;?>
										<div class="nfeed_cat">
											<a href="<?php echo esc_url($author_url);?>" class="nfeed_admin sep"><span class="nfeed_by">By</span><?php echo esc_html($author_name);?></a>
											<a href="<?php echo esc_url($category_link);?>" class="nfeed_cattext"><?php echo donacion_get_cat_data($categories,', ','name');?></a>
										</div>
										<div class="nfeed_content_3">
											<h3 class="nfeed_title"><a href="blog-details.html"><?php the_title();?></a></h3>
											<p><?php echo wp_trim_words(get_the_excerpt(),12);?></p>
										</div>
									</div>
								</div>
							</div> 
			      	    <?php endwhile ; wp_reset_postdata(); endif;?>
						</div>
					</div>
				</div>
			<?php else:?>
            <div class="nfeed_area">
                <div class="container">
                    <div class="row justify-content-center">
						<?php if( $query->have_posts() ):?>
							<?php while($query->have_posts()): $query->the_post();
							$author_id = get_the_author_meta('ID');
							$author_name = get_the_author_meta( 'nicename', $author_id);
							$author_url = get_the_author_meta( 'url', $author_id);
							$categories = get_the_category(get_the_ID());
						?>
							<div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
								<div class="single_nfeed mb-30">
									<?php if(has_post_thumbnail()):?>
									<div class="nfeed_img img_effect_white">
										<a href="<?php the_permalink();?>"><?php the_post_thumbnail();?></a>
									</div>
									<?php endif;?>
									<div class="nfeed_content">
										<div class="nfeed_title">
											<a href="" class="nsub_title"><?php echo dc_kses(donacion_get_cat_data($categories,' ','slug'));?></a>
											<h3 class="n_title"><a href="<?php the_permalink();?>"><?php echo wp_trim_words( get_the_title(), 8 ,'...' );?></a></h3>
										</div>
										<div class="nfeed_meta_wrapper d-flex">
											<div class="nfeed_meta mr-20">
												<a href="<?php echo esc_url($author_url);?>" class="nmeta_icon theme-1"><i class="fal fa-user"></i></a>
												<a href="<?php echo esc_url($author_url);?>" class="nmeta_text theme-1"><span class="nmeta_by">By</span><?php echo esc_html($author_name);?></a>
											</div>
											<div class="nfeed_meta">
												<a href="<?php echo get_month_link( get_the_date('Y'), get_the_date('m'));?>" class="nmeta_icon theme-2"><i class="fal fa-calendar-alt"></i></a>
												<a href="<?php echo get_month_link( get_the_date('Y'), get_the_date('m'));?>" class="nmeta_text theme-2"><span class="nmeta_date"><?php echo get_the_date();?></span></a>
											</div>
										</div>
									</div>
								</div>
							</div> 
						<?php endwhile ; wp_reset_postdata(); endif;?>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
                            <div class="newsletter_feed mb-30">
                                <div class="nfeed_title">
									<?php if(!empty($settings['news_sub_title'])):?>
                                     <span class="nsub_title"><?php echo esc_html($settings['news_sub_title']);?></span>
									<?php endif;?>
                                    <?php if(!empty($settings['news_title'])):?>
									 <h3 class="n_title"><?php echo esc_html($settings['news_title']);?></h3>
									<?php endif;?>
								</div>
								<?php if(!empty($settings['news_shortcode'])):?>
									<div class="newsletter_content">
										<?php echo do_shortcode($settings['news_shortcode']);?>
									</div>
								<?php endif;?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<?php endif;?>
		<?php
	}

}
$widgets_manager->register( new Donacion_Blog_Feeds() );