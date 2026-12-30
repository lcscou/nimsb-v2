( function () {
	var lastPatternUrl = '';
	var openerMap = new WeakMap();

	function parsePatterns( wrapper ) {
		if ( ! wrapper ) {
			return [];
		}
		var raw = wrapper.getAttribute( 'data-nimsb-team-patterns' );
		if ( ! raw ) {
			return [];
		}
		try {
			var parsed = JSON.parse( raw );
			return Array.isArray( parsed ) ? parsed.filter( function ( item ) {
				return typeof item === 'string' && item.length > 0;
			} ) : [];
		} catch ( error ) {
			return [];
		}
	}

	function pickRandomPattern( patterns, currentSrc ) {
		if ( ! patterns.length ) {
			return '';
		}
		if ( patterns.length === 1 ) {
			return patterns[ 0 ];
		}
		var pool = patterns.filter( function ( url ) {
			return url !== lastPatternUrl && url !== currentSrc;
		} );
		if ( ! pool.length ) {
			pool = patterns.filter( function ( url ) {
				return url !== lastPatternUrl;
			} );
		}
		if ( ! pool.length ) {
			pool = patterns;
		}
		var chosen = pool[ Math.floor( Math.random() * pool.length ) ];
		lastPatternUrl = chosen;
		return chosen;
	}

	function updateScrollLock() {
		var hasOpen = Boolean( document.querySelector( 'dialog.nimsb-team-modal[open]' ) );
		document.documentElement.classList.toggle( 'nimsb-team-modal-open', hasOpen );
		document.body.classList.toggle( 'nimsb-team-modal-open', hasOpen );
	}

	function isOutsideDialog( dialog, event ) {
		var rect = dialog.getBoundingClientRect();
		return (
			event.clientX < rect.left ||
			event.clientX > rect.right ||
			event.clientY < rect.top ||
			event.clientY > rect.bottom
		);
	}

	function bindModalLifecycle( dialog ) {
		if ( dialog.dataset.nimsbModalBound === '1' ) {
			return;
		}
		dialog.dataset.nimsbModalBound = '1';

		var pointerDownOutside = false;

		dialog.addEventListener( 'mousedown', function ( event ) {
			pointerDownOutside = event.target === dialog && isOutsideDialog( dialog, event );
		} );

		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target !== dialog ) {
				pointerDownOutside = false;
				return;
			}
			if ( pointerDownOutside && isOutsideDialog( dialog, event ) ) {
				closeModal( dialog );
			}
			pointerDownOutside = false;
		} );

		dialog.addEventListener( 'close', function () {
			updateScrollLock();
			var trigger = openerMap.get( dialog );
			if ( trigger && trigger.isConnected && typeof trigger.focus === 'function' ) {
				trigger.focus();
			}
		} );
	}

	function openModal( dialog, trigger ) {
		bindModalLifecycle( dialog );

		var wrapper = dialog.closest( '[data-nimsb-team-patterns]' ) || dialog.closest( '.nimsb-team-members' );
		var patternImg = dialog.querySelector( '.nimsb-team-modal__pattern' );
		if ( patternImg ) {
			var patterns = parsePatterns( wrapper );
			var nextSrc = pickRandomPattern( patterns, patternImg.getAttribute( 'src' ) || '' );
			if ( nextSrc ) {
				patternImg.setAttribute( 'src', nextSrc );
			}
		}

		var body = dialog.querySelector( '.nimsb-team-modal__body' );
		if ( body ) {
			body.scrollTop = 0;
		}

		openerMap.set( dialog, trigger );

		if ( typeof dialog.showModal === 'function' ) {
			if ( ! dialog.open ) {
				dialog.showModal();
			}
		} else {
			dialog.setAttribute( 'open', 'open' );
		}

		updateScrollLock();

		var closeBtn = dialog.querySelector( '[data-nimsb-team-modal-close]' );
		if ( closeBtn && typeof closeBtn.focus === 'function' ) {
			closeBtn.focus();
		}
	}

	function closeModal( dialog ) {
		if ( ! dialog ) {
			return;
		}
		if ( typeof dialog.close === 'function' ) {
			if ( dialog.open ) {
				dialog.close();
			}
		} else {
			dialog.removeAttribute( 'open' );
			updateScrollLock();
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var closeButton = event.target.closest( '[data-nimsb-team-modal-close]' );
		if ( closeButton ) {
			closeModal( closeButton.closest( 'dialog.nimsb-team-modal' ) );
			return;
		}

		var trigger = event.target.closest( '[data-nimsb-team-modal-trigger]' );
		if ( ! trigger ) {
			return;
		}

		var modalId = trigger.getAttribute( 'data-nimsb-team-modal-trigger' );
		if ( ! modalId ) {
			return;
		}

		var dialog = document.getElementById( modalId );
		if ( ! dialog || dialog.tagName !== 'DIALOG' ) {
			return;
		}

		event.preventDefault();
		openModal( dialog, trigger );
	} );
} )();
