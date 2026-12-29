( function () {
	const reducedMotionQuery = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	function getDotLottieInstance( player ) {
		return player && player.dotLottie ? player.dotLottie : null;
	}

	function playPlayer( player ) {
		if ( reducedMotionQuery.matches ) {
			return;
		}
		const instance = getDotLottieInstance( player );
		if ( instance && typeof instance.play === 'function' ) {
			instance.play();
		}
	}

	function stopPlayer( player ) {
		const instance = getDotLottieInstance( player );
		if ( instance && typeof instance.stop === 'function' ) {
			instance.stop();
		}
	}

	function initLottieIcon( trigger ) {
		if ( trigger.dataset.nimsbLottieReady === '1' ) {
			return;
		}
		const player = trigger.querySelector( 'dotlottie-wc' );
		if ( ! player ) {
			return;
		}

		trigger.dataset.nimsbLottieReady = '1';

		const playMode = trigger.dataset.nimsbLottiePlayMode || 'hover';
		let isActive = false;

		function handleLoad() {
			if ( reducedMotionQuery.matches ) {
				stopPlayer( player );
				return;
			}
			if ( playMode === 'autoplay' || isActive ) {
				playPlayer( player );
			} else {
				stopPlayer( player );
			}
		}

		player.addEventListener( 'load', handleLoad );

		if ( getDotLottieInstance( player ) ) {
			handleLoad();
		}

		if ( playMode === 'hover' ) {
			const start = function () {
				isActive = true;
				playPlayer( player );
			};
			const end = function () {
				isActive = false;
				stopPlayer( player );
			};

			trigger.addEventListener( 'mouseenter', start );
			trigger.addEventListener( 'mouseleave', end );
			trigger.addEventListener( 'focus', start );
			trigger.addEventListener( 'blur', end );
		}

		const handleMotionChange = function () {
			if ( reducedMotionQuery.matches ) {
				stopPlayer( player );
			} else if ( playMode === 'autoplay' || isActive ) {
				playPlayer( player );
			}
		};

		if ( typeof reducedMotionQuery.addEventListener === 'function' ) {
			reducedMotionQuery.addEventListener( 'change', handleMotionChange );
		}
	}

	function initAll() {
		document.querySelectorAll( '.nimsb-lottie-icon' ).forEach( initLottieIcon );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
