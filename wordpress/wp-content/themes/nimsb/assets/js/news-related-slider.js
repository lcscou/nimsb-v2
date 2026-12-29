( function () {
	function initRelatedSlider( slider ) {
		if ( slider.dataset.nimsbInitialized ) {
			return;
		}
		slider.dataset.nimsbInitialized = 'true';

		var track = slider.querySelector( '[data-nimsb-news-related-track]' );
		var prevBtn = slider.querySelector( '[data-nimsb-news-related-prev]' );
		var nextBtn = slider.querySelector( '[data-nimsb-news-related-next]' );

		if ( ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		var motionQuery = window.matchMedia( '(prefers-reduced-motion: reduce)' );

		function getStepDistance() {
			var styles = window.getComputedStyle( track );
			var gap = parseFloat( styles.columnGap || styles.gap || '0' ) || 0;
			return track.clientWidth + gap;
		}

		function updateControls() {
			var maxScroll = track.scrollWidth - track.clientWidth;
			var hasOverflow = maxScroll > 2;

			prevBtn.hidden = ! hasOverflow;
			nextBtn.hidden = ! hasOverflow;

			if ( ! hasOverflow ) {
				return;
			}

			prevBtn.disabled = track.scrollLeft <= 2;
			nextBtn.disabled = track.scrollLeft >= maxScroll - 2;
		}

		function scrollByGroup( direction ) {
			var distance = getStepDistance() * direction;
			track.scrollBy( {
				left: distance,
				behavior: motionQuery.matches ? 'auto' : 'smooth',
			} );
		}

		prevBtn.addEventListener( 'click', function () {
			scrollByGroup( -1 );
		} );

		nextBtn.addEventListener( 'click', function () {
			scrollByGroup( 1 );
		} );

		track.addEventListener( 'scroll', updateControls, { passive: true } );

		if ( window.ResizeObserver ) {
			var observer = new ResizeObserver( updateControls );
			observer.observe( track );
		} else {
			window.addEventListener( 'resize', updateControls );
		}

		updateControls();
	}

	function initAll() {
		document.querySelectorAll( '[data-nimsb-news-related-slider]' ).forEach( initRelatedSlider );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
