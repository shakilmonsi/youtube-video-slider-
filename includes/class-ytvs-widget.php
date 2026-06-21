<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

class YTVS_Video_Slider_Widget extends Widget_Base {

	public function get_name() {
		return 'ytvs-video-slider';
	}

	public function get_title() {
		return esc_html__( 'YouTube Video Slider', 'yt-video-slider' );
	}

	public function get_icon() {
		return 'eicon-youtube';
	}

	public function get_categories() {
		return array( 'ytvs-category' );
	}

	public function get_keywords() {
		return array( 'youtube', 'video', 'slider', 'carousel', 'review' );
	}

	public function get_script_depends() {
		return array( 'ytvs-swiper', 'ytvs-frontend' );
	}

	public function get_style_depends() {
		return array( 'ytvs-swiper', 'ytvs-frontend' );
	}

	protected function register_controls() {

		/* =========================================================
		 * CONTENT TAB
		 * ========================================================= */

		$this->start_controls_section(
			'section_videos',
			array(
				'label' => esc_html__( 'Videos', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'youtube_url',
			array(
				'label'       => esc_html__( 'YouTube Video URL', 'yt-video-slider' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://www.youtube.com/watch?v=xxxxxxx',
				'default'     => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'video_title',
			array(
				'label'       => esc_html__( 'Title', 'yt-video-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'ভিডিও রিভিউ', 'yt-video-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'channel_name',
			array(
				'label'       => esc_html__( 'Channel / Brand Name', 'yt-video-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'KayaKare', 'yt-video-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'show_rating',
			array(
				'label'        => esc_html__( 'Show Star Rating', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'yt-video-slider' ),
				'label_off'    => esc_html__( 'No', 'yt-video-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$repeater->add_control(
			'rating_value',
			array(
				'label'     => esc_html__( 'Rating (out of 5)', 'yt-video-slider' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 5,
				'step'      => 0.5,
				'default'   => 5,
				'condition' => array(
					'show_rating' => 'yes',
				),
			)
		);

		$repeater->add_control(
			'custom_channel_icon',
			array(
				'label'   => esc_html__( 'Custom Channel Icon (optional)', 'yt-video-slider' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		$this->add_control(
			'videos_list',
			array(
				'label'       => esc_html__( 'Video Items', 'yt-video-slider' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'video_title'  => 'ভিডিও রিভিউ',
						'channel_name' => 'KayaKare',
						'youtube_url'  => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
						'show_rating'  => 'yes',
						'rating_value' => 5,
					),
					array(
						'video_title'  => 'Video Review',
						'channel_name' => 'KayaKare',
						'youtube_url'  => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
						'show_rating'  => 'yes',
						'rating_value' => 5,
					),
					array(
						'video_title'  => 'ভিডিও রিভিউ',
						'channel_name' => 'KayaKare',
						'youtube_url'  => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
						'show_rating'  => 'yes',
						'rating_value' => 5,
					),
				),
				'title_field' => '{{{ video_title }}}',
			)
		);

		$this->end_controls_section();

		/* ---- Field Visibility Section ---- */
		$this->start_controls_section(
			'section_field_visibility',
			array(
				'label' => esc_html__( 'Card Fields', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => esc_html__( 'Show Title', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_channel',
			array(
				'label'        => esc_html__( 'Show Channel Name', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_channel_icon',
			array(
				'label'        => esc_html__( 'Show Channel Icon', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_watch_link',
			array(
				'label'        => esc_html__( 'Show "Watch on YouTube" Link', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'watch_link_text',
			array(
				'label'     => esc_html__( 'Watch Link Text', 'yt-video-slider' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Watch on YouTube', 'yt-video-slider' ),
				'condition' => array(
					'show_watch_link' => 'yes',
				),
			)
		);

		$this->add_control(
			'lightbox_on_click',
			array(
				'label'        => esc_html__( 'Open Video in Lightbox', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__( 'If off, play button opens YouTube in a new tab instead.', 'yt-video-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		/* ---- Layout Section ---- */
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout & Slider Settings', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'slides_per_view',
			array(
				'label'           => esc_html__( 'Slides Per View', 'yt-video-slider' ),
				'type'            => Controls_Manager::NUMBER,
				'min'             => 1,
				'max'             => 6,
				'step'            => 1,
				'desktop_default' => 3,
				'tablet_default'  => 2,
				'mobile_default'  => 1,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'space_between',
			array(
				'label'   => esc_html__( 'Space Between Slides (px)', 'yt-video-slider' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 100,
				'default' => 20,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'show_arrows',
			array(
				'label'        => esc_html__( 'Show Arrows', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'show_dots',
			array(
				'label'        => esc_html__( 'Show Dots/Pagination', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'yt-video-slider' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 4000,
				'condition' => array(
					'autoplay' => 'yes',
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Infinite Loop', 'yt-video-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->end_controls_section();

		/* =========================================================
		 * STYLE TAB
		 * ========================================================= */

		// ---- Card Style ----
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'card_background',
				'label'    => esc_html__( 'Background', 'yt-video-slider' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ytvs-card',
			)
		);

		$this->add_control(
			'card_overlay_color',
			array(
				'label'     => esc_html__( 'Image Overlay Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.35)',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-card-overlay' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_height',
			array(
				'label'      => esc_html__( 'Card Height (px)', 'yt-video-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 120,
						'max' => 500,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 200,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-card' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'label'    => esc_html__( 'Border', 'yt-video-slider' ),
				'selector' => '{{WRAPPER}} .ytvs-card',
			)
		);

		$this->add_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'yt-video-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'top'      => 12,
					'right'    => 12,
					'bottom'   => 12,
					'left'     => 12,
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .ytvs-card',
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'yt-video-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'      => 16,
					'right'    => 16,
					'bottom'   => 16,
					'left'     => 16,
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-card-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Title Style ----
		$this->start_controls_section(
			'section_style_title',
			array(
				'label'     => esc_html__( 'Title', 'yt-video-slider' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_title' => 'yes',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .ytvs-title',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
			)
		);

		$this->end_controls_section();

		// ---- Channel Style ----
		$this->start_controls_section(
			'section_style_channel',
			array(
				'label'     => esc_html__( 'Channel Name', 'yt-video-slider' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_channel' => 'yes',
				),
			)
		);

		$this->add_control(
			'channel_color',
			array(
				'label'     => esc_html__( 'Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4dabf7',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-channel' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'channel_typography',
				'selector' => '{{WRAPPER}} .ytvs-channel',
			)
		);

		$this->add_control(
			'channel_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size (px)', 'yt-video-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 16,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 32,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-channel-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Rating Style ----
		$this->start_controls_section(
			'section_style_rating',
			array(
				'label' => esc_html__( 'Star Rating', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'star_color',
			array(
				'label'     => esc_html__( 'Star Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffc107',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-rating' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'star_size',
			array(
				'label'      => esc_html__( 'Star Size (px)', 'yt-video-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 14,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Play Button Style ----
		$this->start_controls_section(
			'section_style_play_button',
			array(
				'label' => esc_html__( 'Play Button', 'yt-video-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'play_button_color',
			array(
				'label'     => esc_html__( 'Background Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ff0000',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-play-button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'play_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-play-button svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'play_button_size',
			array(
				'label'      => esc_html__( 'Size (px)', 'yt-video-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 30,
						'max' => 120,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 56,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-play-button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Watch Link Style ----
		$this->start_controls_section(
			'section_style_watch_link',
			array(
				'label'     => esc_html__( 'Watch Link', 'yt-video-slider' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_watch_link' => 'yes',
				),
			)
		);

		$this->add_control(
			'watch_link_color',
			array(
				'label'     => esc_html__( 'Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4dabf7',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-watch-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'watch_link_typography',
				'selector' => '{{WRAPPER}} .ytvs-watch-link',
			)
		);

		$this->end_controls_section();

		// ---- Arrows Style ----
		$this->start_controls_section(
			'section_style_arrows',
			array(
				'label'     => esc_html__( 'Arrows', 'yt-video-slider' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrow_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-arrow' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'arrow_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#222222',
				'selectors' => array(
					'{{WRAPPER}} .ytvs-arrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'arrow_size',
			array(
				'label'      => esc_html__( 'Size (px)', 'yt-video-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min' => 24,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 40,
				),
				'selectors'  => array(
					'{{WRAPPER}} .ytvs-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Dots Style ----
		$this->start_controls_section(
			'section_style_dots',
			array(
				'label'     => esc_html__( 'Pagination Dots', 'yt-video-slider' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dot_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.5)',
				'selectors' => array(
					'{{WRAPPER}} .swiper-pagination-bullet' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dot_active_color',
			array(
				'label'     => esc_html__( 'Active Dot Color', 'yt-video-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .swiper-pagination-bullet-active' => 'background: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Extract YouTube video ID from various URL formats.
	 */
	private function get_youtube_id( $url ) {
		$pattern = '/(?:youtube(?:-nocookie)?\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';
		if ( preg_match( $pattern, $url, $matches ) ) {
			return $matches[1];
		}
		return '';
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$videos     = $settings['videos_list'];
		$widget_id  = $this->get_id();

		if ( empty( $videos ) ) {
			return;
		}

		$slider_settings = array(
			'lightbox' => 'yes' === $settings['lightbox_on_click'],
			'loop'     => 'yes' === $settings['loop'],
			'autoplay' => 'yes' === $settings['autoplay'],
			'autoplayDelay' => ! empty( $settings['autoplay_delay'] ) ? (int) $settings['autoplay_delay'] : 4000,
			'spaceBetween'  => isset( $settings['space_between'] ) ? (int) $settings['space_between'] : 20,
			'slidesPerView' => array(
				'desktop' => ! empty( $settings['slides_per_view'] ) ? (int) $settings['slides_per_view'] : 3,
				'tablet'  => ! empty( $settings['slides_per_view_tablet'] ) ? (int) $settings['slides_per_view_tablet'] : 2,
				'mobile'  => ! empty( $settings['slides_per_view_mobile'] ) ? (int) $settings['slides_per_view_mobile'] : 1,
			),
			'showArrows' => 'yes' === $settings['show_arrows'],
			'showDots'   => 'yes' === $settings['show_dots'],
		);
		?>
		<div class="ytvs-wrapper" id="ytvs-<?php echo esc_attr( $widget_id ); ?>" data-settings='<?php echo wp_json_encode( $slider_settings ); ?>'>
			<div class="swiper ytvs-swiper-container">
				<div class="swiper-wrapper">
					<?php foreach ( $videos as $index => $video ) :
						$video_id  = $this->get_youtube_id( $video['youtube_url'] );
						$thumb_url = $video_id ? "https://i.ytimg.com/vi/{$video_id}/hqdefault.jpg" : '';
						$watch_url = $video_id ? "https://www.youtube.com/watch?v={$video_id}" : $video['youtube_url'];
						?>
						<div class="swiper-slide">
							<div class="ytvs-card" data-video-id="<?php echo esc_attr( $video_id ); ?>">
								<?php if ( $thumb_url ) : ?>
									<img
										class="ytvs-card-bg"
										src="<?php echo esc_url( $thumb_url ); ?>"
										data-fallbacks="<?php echo esc_attr( wp_json_encode( array(
											"https://i.ytimg.com/vi/{$video_id}/sddefault.jpg",
											"https://i.ytimg.com/vi/{$video_id}/mqdefault.jpg",
											"https://i.ytimg.com/vi/{$video_id}/default.jpg",
										) ) ); ?>"
										alt="<?php echo esc_attr( $video['video_title'] ); ?>"
										loading="lazy"
									/>
								<?php endif; ?>

								<div class="ytvs-card-overlay"></div>

								<div class="ytvs-card-content">
									<?php if ( 'yes' === $settings['show_title'] || 'yes' === $settings['show_channel'] ) : ?>
										<div class="ytvs-card-header">
											<?php if ( 'yes' === $settings['show_channel_icon'] ) : ?>
												<span class="ytvs-channel-icon">
													<?php if ( ! empty( $video['custom_channel_icon']['url'] ) ) : ?>
														<img src="<?php echo esc_url( $video['custom_channel_icon']['url'] ); ?>" alt="" />
													<?php else : ?>
														<svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15.5v-7l6 3.5-6 3.5z"/></svg>
													<?php endif; ?>
												</span>
											<?php endif; ?>

											<span class="ytvs-header-text">
												<?php if ( 'yes' === $settings['show_title'] ) : ?>
													<span class="ytvs-title"><?php echo esc_html( $video['video_title'] ); ?></span>
												<?php endif; ?>
												<?php if ( 'yes' === $settings['show_channel'] ) : ?>
													<span class="ytvs-channel">
														<?php echo esc_html( $video['channel_name'] ); ?>
														<?php if ( 'yes' === $video['show_rating'] && ! empty( $video['rating_value'] ) ) : ?>
															<span class="ytvs-rating"><?php echo esc_html( $this->render_stars( $video['rating_value'] ) ); ?></span>
														<?php endif; ?>
													</span>
												<?php endif; ?>
											</span>
										</div>
									<?php endif; ?>

									<?php if ( 'yes' === $settings['show_watch_link'] ) : ?>
										<a href="<?php echo esc_url( $watch_url ); ?>" target="_blank" rel="noopener noreferrer" class="ytvs-watch-link">
											<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15.5v-7l6 3.5-6 3.5z"/></svg>
											<?php echo esc_html( $settings['watch_link_text'] ); ?>
										</a>
									<?php endif; ?>
								</div>

								<button type="button" class="ytvs-play-button" aria-label="<?php esc_attr_e( 'Play video', 'yt-video-slider' ); ?>">
									<svg viewBox="0 0 24 24" width="50%" height="50%"><path d="M8 5v14l11-7z"/></svg>
								</button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( $slider_settings['showArrows'] ) : ?>
					<button type="button" class="ytvs-arrow ytvs-arrow-prev" aria-label="<?php esc_attr_e( 'Previous', 'yt-video-slider' ); ?>">
						<svg viewBox="0 0 24 24" width="40%" height="40%" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
					</button>
					<button type="button" class="ytvs-arrow ytvs-arrow-next" aria-label="<?php esc_attr_e( 'Next', 'yt-video-slider' ); ?>">
						<svg viewBox="0 0 24 24" width="40%" height="40%" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
					</button>
				<?php endif; ?>

				<?php if ( $slider_settings['showDots'] ) : ?>
					<div class="swiper-pagination ytvs-pagination"></div>
				<?php endif; ?>
			</div>

			<?php if ( $slider_settings['lightbox'] ) : ?>
				<div class="ytvs-lightbox" aria-hidden="true">
					<div class="ytvs-lightbox-backdrop"></div>
					<div class="ytvs-lightbox-inner">
						<button type="button" class="ytvs-lightbox-close" aria-label="<?php esc_attr_e( 'Close', 'yt-video-slider' ); ?>">&times;</button>
						<div class="ytvs-lightbox-iframe-wrap"></div>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render star rating as unicode stars (used in editor-safe context, escaped on output).
	 */
	private function render_stars( $rating ) {
		$rating     = max( 0, min( 5, floatval( $rating ) ) );
		$full_stars = floor( $rating );
		$half_star  = ( $rating - $full_stars ) >= 0.5;
		$empty_stars = 5 - $full_stars - ( $half_star ? 1 : 0 );

		$output = str_repeat( '★', (int) $full_stars );
		if ( $half_star ) {
			$output .= '⯨';
		}
		$output .= str_repeat( '☆', (int) $empty_stars );

		return $output;
	}
}
