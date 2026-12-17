( function () {
	function initHero( hero ) {
		if ( hero.dataset.nimsbInitialized ) {
			return;
		}
		hero.dataset.nimsbInitialized = 'true';

		var slides = Array.prototype.slice.call( hero.querySelectorAll( '.carousel-item' ) );
		if ( slides.length < 2 ) {
			return;
		}

		var activeIndex = Math.max( 0, slides.findIndex( function ( slide ) {
			return slide.classList.contains( 'active' );
		} ) );
		var indicators = Array.prototype.slice.call( hero.querySelectorAll( '[data-nimsb-slide-to]' ) );
		var timer;

		function show( nextIndex ) {
			activeIndex = ( nextIndex + slides.length ) % slides.length;
			slides.forEach( function ( slide, index ) {
				slide.classList.toggle( 'active', index === activeIndex );
			} );
			indicators.forEach( function ( indicator, index ) {
				indicator.classList.toggle( 'active', index === activeIndex );
				indicator.setAttribute( 'aria-current', index === activeIndex ? 'true' : 'false' );
			} );
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
			}
		}

		function start() {
			stop();
			timer = window.setInterval( function () {
				show( activeIndex + 1 );
			}, 7000 );
		}

		hero.querySelectorAll( '[data-nimsb-slide-to]' ).forEach( function ( indicator ) {
			indicator.addEventListener( 'click', function () {
				show( Number( indicator.dataset.nimsbSlideTo ) );
				start();
			} );
		} );

		hero.querySelectorAll( '[data-nimsb-slide]' ).forEach( function ( control ) {
			control.addEventListener( 'click', function () {
				show( activeIndex + ( control.dataset.nimsbSlide === 'next' ? 1 : -1 ) );
				start();
			} );
		} );

		hero.addEventListener( 'mouseenter', stop );
		hero.addEventListener( 'mouseleave', start );
		hero.addEventListener( 'focusin', stop );
		hero.addEventListener( 'focusout', start );
		start();
	}

	function init() {
		document.querySelectorAll( '[data-nimsb-carousel]' ).forEach( initHero );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
