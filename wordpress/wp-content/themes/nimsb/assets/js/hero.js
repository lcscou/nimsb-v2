( function () {
	function initHero( hero ) {
		if ( hero.dataset.nimsbInitialized ) {
			return;
		}
		hero.dataset.nimsbInitialized = 'true';

		var slides = Array.prototype.slice.call( hero.querySelectorAll( '.carousel-item' ) );
		var video = hero.querySelector( '.nimsb-hero__background-video' );
		var motion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		var activeIndex = Math.max( 0, slides.findIndex( function ( slide ) {
			return slide.classList.contains( 'active' );
		} ) );
		var indicators = Array.prototype.slice.call( hero.querySelectorAll( '[data-nimsb-slide-to]' ) );
		var pauseButton = hero.querySelector( '[data-nimsb-pause]' );
		var timer;
		var paused = motion.matches;
		var hovered = false;
		var focused = false;

		var buttons = hero.querySelectorAll( '.nimsb-hero__button-wrapper' );
		function measureButton( button ) {
			var bounds = button.getBoundingClientRect();
			button.parentElement.style.setProperty( '--hero-button-width', bounds.width + 'px' );
			button.parentElement.style.setProperty( '--hero-button-height', bounds.height + 'px' );
		}
		if ( window.ResizeObserver ) {
			var observer = new ResizeObserver( function ( entries ) {
				entries.forEach( function ( entry ) { measureButton( entry.target ); } );
			} );
			buttons.forEach( function ( button ) { observer.observe( button ); } );
		} else {
			buttons.forEach( measureButton );
			window.addEventListener( 'resize', function () { buttons.forEach( measureButton ); } );
		}

		function updatePauseButton() {
			if ( ! pauseButton ) {
				return;
			}
			pauseButton.setAttribute( 'aria-label', paused ? pauseButton.dataset.playLabel : pauseButton.dataset.pauseLabel );
			pauseButton.firstElementChild.textContent = paused ? '\u25b6' : '\u2161';
		}

		function updateVideo() {
			if ( ! video ) {
				return;
			}
			if ( paused ) {
				video.pause();
			} else {
				var playing = video.play();
				if ( playing && playing.catch ) {
					playing.catch( function ( error ) {
						console.warn( 'Hero background video could not play.', error );
					} );
				}
			}
		}

		function show( nextIndex ) {
			activeIndex = ( nextIndex + slides.length ) % slides.length;
			slides.forEach( function ( slide, index ) {
				slide.classList.toggle( 'active', index === activeIndex );
				slide.inert = index !== activeIndex;
				if ( index === activeIndex ) {
					slide.removeAttribute( 'aria-hidden' );
				} else {
					slide.setAttribute( 'aria-hidden', 'true' );
				}
			} );
			indicators.forEach( function ( indicator, index ) {
				indicator.classList.toggle( 'active', index === activeIndex );
				indicator.setAttribute( 'aria-current', index === activeIndex ? 'true' : 'false' );
			} );
		}

		function stop() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function start() {
			stop();
			if ( slides.length < 2 || paused || hovered || focused || document.hidden ) {
				return;
			}
			timer = window.setInterval( function () {
				show( activeIndex + 1 );
			}, 6000 );
		}

		hero.querySelectorAll( '[data-nimsb-slide-to]' ).forEach( function ( indicator ) {
			indicator.addEventListener( 'click', function () {
				show( Number( indicator.dataset.nimsbSlideTo ) );
				start();
			} );
		} );

		if ( pauseButton ) {
			pauseButton.hidden = false;
			pauseButton.addEventListener( 'click', function () {
				paused = ! paused;
				updatePauseButton();
				updateVideo();
				start();
			} );
		}

		function syncMotion() {
			if ( motion.matches ) {
				paused = true;
			}
			updatePauseButton();
			updateVideo();
			start();
		}

		hero.addEventListener( 'mouseenter', function () { hovered = true; stop(); } );
		hero.addEventListener( 'mouseleave', function () { hovered = false; start(); } );
		hero.addEventListener( 'focusin', function () { focused = true; stop(); } );
		hero.addEventListener( 'focusout', function ( event ) {
			focused = hero.contains( event.relatedTarget );
			start();
		} );
		document.addEventListener( 'visibilitychange', start );
		motion.addEventListener( 'change', syncMotion );
		syncMotion();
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
