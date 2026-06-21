/**
 * YouTube Video Slider for Elementor — Frontend JS
 */
( function ( $ ) {
	'use strict';

	function getYouTubeEmbedSrc( videoId, autoplay ) {
		var params = [ 'rel=0', 'modestbranding=1' ];
		if ( autoplay ) {
			params.push( 'autoplay=1' );
		}
		return 'https://www.youtube.com/embed/' + videoId + '?' + params.join( '&' );
	}

	function setupThumbnailFallback( wrapper ) {
		wrapper.find( '.ytvs-card-bg' ).each( function () {
			var $img = $( this );
			var fallbacks = [];

			try {
				fallbacks = JSON.parse( $img.attr( 'data-fallbacks' ) || '[]' );
			} catch ( e ) {
				fallbacks = [];
			}

			var attemptIndex = 0;

			$img.on( 'error', function () {
				if ( attemptIndex < fallbacks.length ) {
					$img.attr( 'src', fallbacks[ attemptIndex ] );
					attemptIndex++;
				} else {
					$img.css( 'opacity', '0' );
				}
			} );
		} );
	}

	function openLightbox( wrapper, videoId ) {
		var $lightbox = wrapper.find( '.ytvs-lightbox' );
		if ( ! $lightbox.length || ! videoId ) {
			return;
		}

		var iframe = document.createElement( 'iframe' );
		iframe.setAttribute( 'src', getYouTubeEmbedSrc( videoId, true ) );
		iframe.setAttribute( 'title', 'YouTube video player' );
		iframe.setAttribute( 'frameborder', '0' );
		iframe.setAttribute(
			'allow',
			'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share'
		);
		iframe.setAttribute( 'allowfullscreen', '' );

		$lightbox.find( '.ytvs-lightbox-iframe-wrap' ).empty().append( iframe );
		$lightbox.addClass( 'is-open' ).attr( 'aria-hidden', 'false' );
		$( 'body' ).addClass( 'ytvs-lightbox-active' );
	}

	function closeLightbox( wrapper ) {
		var $lightbox = wrapper.find( '.ytvs-lightbox' );
		if ( ! $lightbox.length ) {
			return;
		}
		$lightbox.removeClass( 'is-open' ).attr( 'aria-hidden', 'true' );
		$lightbox.find( '.ytvs-lightbox-iframe-wrap' ).empty();
		$( 'body' ).removeClass( 'ytvs-lightbox-active' );
	}

	function initSlider( $scope ) {
		var $wrapper = $scope.find( '.ytvs-wrapper' );

		if ( ! $wrapper.length || typeof Swiper === 'undefined' ) {
			return;
		}

		var settings = {};
		try {
			settings = JSON.parse( $wrapper.attr( 'data-settings' ) || '{}' );
		} catch ( e ) {
			settings = {};
		}

		setupThumbnailFallback( $wrapper );

		var swiperEl = $wrapper.find( '.ytvs-swiper-container' )[ 0 ];
		var prevEl   = $wrapper.find( '.ytvs-arrow-prev' )[ 0 ];
		var nextEl   = $wrapper.find( '.ytvs-arrow-next' )[ 0 ];
		var pagEl    = $wrapper.find( '.ytvs-pagination' )[ 0 ];

		var spv = settings.slidesPerView || { desktop: 3, tablet: 2, mobile: 1 };

		var swiperConfig = {
			slidesPerView: spv.mobile || 1,
			spaceBetween: typeof settings.spaceBetween === 'number' ? settings.spaceBetween : 20,
			loop: !! settings.loop,
			grabCursor: true,
			effect: 'slide',
			breakpoints: {
				768: {
					slidesPerView: spv.tablet || 2,
				},
				1025: {
					slidesPerView: spv.desktop || 3,
				},
			},
		};

		if ( settings.showArrows && prevEl && nextEl ) {
			swiperConfig.navigation = {
				prevEl: prevEl,
				nextEl: nextEl,
			};
		}

		if ( settings.showDots && pagEl ) {
			swiperConfig.pagination = {
				el: pagEl,
				clickable: true,
			};
		}

		if ( settings.autoplay ) {
			swiperConfig.autoplay = {
				delay: settings.autoplayDelay || 4000,
				disableOnInteraction: false,
			};
		}

		// eslint-disable-next-line no-new
		var swiperInstance = new Swiper( swiperEl, swiperConfig );

		// Play button / card click handling.
		$wrapper.on( 'click', '.ytvs-play-button', function ( e ) {
			e.preventDefault();
			e.stopPropagation();

			var $card   = $( this ).closest( '.ytvs-card' );
			var videoId = $card.attr( 'data-video-id' );

			if ( settings.lightbox ) {
				openLightbox( $wrapper, videoId );
			} else if ( videoId ) {
				window.open( 'https://www.youtube.com/watch?v=' + videoId, '_blank', 'noopener' );
			}
		} );

		// Lightbox close handlers.
		$wrapper.on( 'click', '.ytvs-lightbox-close, .ytvs-lightbox-backdrop', function () {
			closeLightbox( $wrapper );
		} );

		$( document ).on( 'keydown.ytvs-' + $wrapper.attr( 'id' ), function ( e ) {
			if ( 'Escape' === e.key ) {
				closeLightbox( $wrapper );
			}
		} );
	}

	$( window ).on( 'elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction( 'frontend/element_ready/ytvs-video-slider.default', initSlider );
	} );

	// Fallback for non-Elementor preview contexts (e.g. plain page rendering).
	$( function () {
		if ( typeof elementorFrontend === 'undefined' ) {
			$( '.ytvs-wrapper' ).each( function () {
				initSlider( $( this ).parent() );
			} );
		}
	} );
} )( jQuery );
