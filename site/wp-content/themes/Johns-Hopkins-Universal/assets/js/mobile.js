/**
 * Theme Name: errigal
 * Theme URI: https://projecterrigal.com/themes/errigal/
 * Author: Project errigal
 * Author URI: https://projecterrigal.com/
 * Version: 1.0.3
 */
( function() {
	'use strict';

	function throttle(fn, wait) {
		var lastTime = 0;
		return function() {
			var now = Date.now();
			if (now - lastTime >= wait) {
				lastTime = now;
				fn.apply(this, arguments);
			}
		};
	}

	function debounce(fn, wait) {
		var timer;
		return function() {
			clearTimeout(timer);
			timer = setTimeout(fn, wait);
		};
	}

	var CLASS_INPUT_FIELD = 'input-field';
	var CLASS_ACTIVE = 'active';
	var CLASS_AUTOFOCUSED = 'autofocused';
	var CLASS_BOTTOM = 'bottom';
	var CLASS_NO_SCROLL = 'no-scroll';
	var CLASS_SHOW = 'show';
	var CLASS_STICKY = 'sticky';
	var CLASS_PAGE_NUMBERS = 'page-numbers';
	var CLASS_PAGE_TITLE = 'page-title';
	var CLASS_POST_CONTENT = 'post-content';
	var CLASS_POST_TITLE = 'post-header__post-title';
	var DISTANCE_MD = 1.5;
	var DISTANCE_LG = 2;
	var CLASS_BLOCK_EMBED_YOUTUBE = 'wp-block-embed-youtube';
	var CLASS_MOBILE_SEARCH_BACKGROUND = 'mobile-search';
	var CLASS_MOBILE_SEARCH_BUTTON = 'mobile-navigation__search-button';
	var CLASS_MOBILE_SEARCH_CONTAINER = 'mobile-search__container';
	var CLASS_MOBILE_SEARCH_FORM = 'search-form';
	var CLASS_MOBILE_SEARCH_CLOSE_BUTTON = 'mobile-search__close-search-button';
	var CLASS_BACK_TO_TOP = 'back-to-top';
	var CLASS_BOTTOM_NAVBAR = 'bottom-navbar';
	var CLASS_MAIN_NAVIGATION = 'main-navigation';
	var CLASS_MENU_WITH_SUB_MENU = 'menu-item-has-children';
	var CLASS_SKIP_LINK = 'skip-link';
	var CLASS_SEARCH_CLEAR_BUTTON = 'search-clear-button';
	var CLASS_SEARCH_FIELD = 'search-field';
	var CLASS_SEARCH_SUBMIT = 'search-submit';
	var CLASS_SITE_CONTENT = 'site-content';
	var CLASS_SITE_FOOTER = 'site-footer';
	var CLASS_SITE_HEADER = 'site-header';
	var TAG_H1 = 'h1';
	var TAG_HYPERLINK = 'a';
	var TAG_IFRAME = 'iframe';
	var TAG_INPUT = 'input';
	var TAG_LABEL = 'label';
	var TAG_TEXTAREA = 'textarea';
	var TAG_TIME = 'time';
	var KEY_ENTER = [ 'Enter', '13' ];
	var KEY_ID_KEY = 0;
	var KEY_ID_KEYCODE = 1;
	var CALLBACK_MAX_RETRY = 20;
	var CALLBACK_INTERVAL = 50;
	var IS_CLICK_ACTION = true;

	function focusElementCallback( element, isClickAction, interval, count ) {
		if ( ! element || isNaN( interval ) || isNaN( count ) || count === CALLBACK_MAX_RETRY ) {
			return;
		}

		setTimeout( function() {
			element.focus();

			if ( document.activeElement === element ) {
				if ( true === isClickAction ) {
					addClass( element, CLASS_AUTOFOCUSED );

					return;
				}

				removeClass( element, CLASS_AUTOFOCUSED );

				return;
			}

			count++;

			focusElementCallback( element, isClickAction, CALLBACK_INTERVAL, count );
		}, interval );
	}

	function getPositionY( element ) {
		if ( ! element ) {
			return 0;
		}

		var TARGET_ELEMENT_OFFSET_HEIGHT = getElementTop( element );

		if ( document.body === element || 0 === TARGET_ELEMENT_OFFSET_HEIGHT ) {
			return TARGET_ELEMENT_OFFSET_HEIGHT;
		}

		var FIXED_ELEMENT_HEIGHT = getFixedElementHeight();
		var TOP_MARGIN = convertRemToPx( DISTANCE_LG );

		return TARGET_ELEMENT_OFFSET_HEIGHT - FIXED_ELEMENT_HEIGHT - TOP_MARGIN;
	}

	function scrollCallback( currentTime, currentY, destinationY, element, startTime, duration ) {
		currentY = document.documentElement.scrollTop;
		destinationY = getPositionY( element );

		var PROGRESS = currentTime - startTime;
		var TIME = Math.min( 1, ( currentTime - startTime ) / duration );

		if ( PROGRESS < duration ) {
			// eslint-disable-next-line no-mixed-operators
			window.scrollTo( 0, currentY + ( destinationY - currentY ) * TIME );
			requestAnimationFrame( function( currentTime ) {
				scrollCallback( currentTime, currentY, destinationY, element, startTime, duration );
			} );

			return;
		}

		window.scrollTo( 0, destinationY );
	}

	function getElementTop( element ) {
		if ( ! element ) {
			return 0;
		}

		var RECT = element.getBoundingClientRect();
		var SCROLL_TOP = window.pageYOffset || document.documentElement.scrollTop;

		return RECT.top + SCROLL_TOP;
	}

	function getFixedElementHeight() {
		var SITE_HEADER = getSiteHeader();

		if ( SITE_HEADER && isFixed( SITE_HEADER ) ) {
			return SITE_HEADER.getBoundingClientRect().bottom;
		}

		var STICKY_ELEMENTS_IN_SITE_HEADER = SITE_HEADER && SITE_HEADER.getElementsByClassName( CLASS_STICKY );

		if ( STICKY_ELEMENTS_IN_SITE_HEADER && 0 !== STICKY_ELEMENTS_IN_SITE_HEADER.length ) {
			return STICKY_ELEMENTS_IN_SITE_HEADER[ STICKY_ELEMENTS_IN_SITE_HEADER.length - 1 ].getBoundingClientRect().bottom;
		}

		return 0;
	}

	function addClass( element, className ) {
		if ( element ) {
			element.classList.add( className );
		}
	}

	function matches( element, selectorString, isTag ) {
		if ( ! element || ! selectorString ) {
			return false;
		}

		isTag = 'boolean' === typeof isTag ? isTag : false;

		if ( ! isTag && 0 !== selectorString.indexOf( '.' ) ) {
			selectorString = '.' + selectorString;
		}

		return element.matches ? element.matches( selectorString ) : element.msMatchesSelector( selectorString );
	}

	function removeClass( element, className ) {
		if ( element ) {
			element.classList.remove( className );
		}
	}

	function getElementByClassName( className, rootElement ) {
		if ( ! className ) {
			return null;
		}

		if ( ! rootElement ) {
			rootElement = document;
		}

		return rootElement.getElementsByClassName( className )[ 0 ];
	}

	function getElementByTagName( qualifiedName, rootElement ) {
		if ( ! qualifiedName ) {
			return null;
		}

		if ( ! rootElement ) {
			rootElement = document;
		}

		return rootElement.getElementsByTagName( qualifiedName )[ 0 ];
	}

	function convertRemToPx( rem ) {
		if ( ! parseFloat( rem ) ) {
			return 0;
		}

		return rem * parseFloat( getComputedStyle( document.documentElement ).fontSize );
	}

	function focusElement( element, isClickAction ) {
		if ( ! element ) {
			return false;
		}

		var INITIAL_INTERVAL = 0;
		var initialCount = 0;

		focusElementCallback( element, isClickAction, INITIAL_INTERVAL, initialCount );
	}

	function isDescendantOf( element, parentElement ) {
		if ( ! element || ! parentElement ) {
			return false;
		}

		var target = element;

		while ( target.parentElement ) {
			if ( parentElement === target.parentElement ) {
				return true;
			}

			target = target.parentElement;
		}

		return false;
	}

	function isFixed( element ) {
		if ( ! element ) {
			return false;
		}

		return 'fixed' === window.getComputedStyle( element, null ).position;
	}

	function scrollTo( element, duration ) {
		if ( ! element ) {
			return;
		}

		var currentY = document.documentElement.scrollTop;
		var destinationY = getPositionY( element );

		if ( ! duration ) {
			var DISTANCE = Math.abs( currentY - destinationY );

			switch ( true ) {
				case DISTANCE < 200:
					duration = 50;
					break;

				case DISTANCE < 1000:
					duration = 200;
					break;

				case DISTANCE < 2000:
					duration = 300;
					break;

				default:
					duration = 400;
			}
		}

		var START_TIME = performance.now();

		requestAnimationFrame( function( currentTime ) {
			scrollCallback( currentTime, currentY, destinationY, element, START_TIME, duration );
		} );
	}

	function isKey( key ) {
		if ( ! key ) {
			return false;
		}

		if ( isIe() ) {
			return parseInt( key[ KEY_ID_KEYCODE ] ) === event.keyCode;
		}

		return event.key === key[ KEY_ID_KEY ];
	}

	function isIe() {
		return /(trident|msie)/i.test( navigator.userAgent );
	}

	function getAutoFocusedElements() {
		return document.querySelectorAll( '.'.concat( CLASS_AUTOFOCUSED ) );
	}

	function getIframes() {
		return document.getElementsByTagName( TAG_IFRAME );
	}

	function getBackToTopButton() {
		return getElementByClassName( CLASS_BACK_TO_TOP );
	}

	function getBottomNavbar() {
		return getElementByClassName( CLASS_BOTTOM_NAVBAR );
	}

	function getMainNavigation() {
		return getElementByClassName( CLASS_MAIN_NAVIGATION );
	}

	function getMobileSearchBackground() {
		return getElementByClassName( CLASS_MOBILE_SEARCH_BACKGROUND );
	}

	function getMobileSearchButton() {
		return getElementByClassName( CLASS_MOBILE_SEARCH_BUTTON );
	}

	function getMobileSearchCloseButton() {
		return getElementByClassName( CLASS_MOBILE_SEARCH_CLOSE_BUTTON );
	}

	function getSiteFooter() {
		return getElementByClassName( CLASS_SITE_FOOTER );
	}

	function getSiteHeader() {
		return getElementByClassName( CLASS_SITE_HEADER );
	}

	function getSkipLinkFocusElement() {
		var H1 = getElementByTagName( TAG_H1 );

		if ( H1 && ( matches( H1, CLASS_PAGE_TITLE ) || matches( H1, CLASS_POST_TITLE ) ) ) {
			return H1;
		}

		var FIRST_ELEMENT_IN_POST_CONTENT = document.querySelector( '.'.concat( CLASS_POST_CONTENT, ' > :first-child' ) );

		if ( FIRST_ELEMENT_IN_POST_CONTENT ) {
			return FIRST_ELEMENT_IN_POST_CONTENT;
		}

		var SITE_CONTENT = getElementByClassName( CLASS_SITE_CONTENT );

		if ( SITE_CONTENT ) {
			return SITE_CONTENT;
		}

		return document.body;
	}

	function focusSkipLinkFocusElement() {
		var SKIP_LINK_FOCUS_ELEMENT = getSkipLinkFocusElement();

		if ( SKIP_LINK_FOCUS_ELEMENT ) {
			SKIP_LINK_FOCUS_ELEMENT.tabIndex = -1;
			focusElement( SKIP_LINK_FOCUS_ELEMENT, IS_CLICK_ACTION );
		}
	}

	function isSkipLink() {
		return matches( event.target, CLASS_SKIP_LINK );
	}

	function addAccessibilityCommonEvents() {
		document.addEventListener( 'click', accessibilityClickListener );
		document.addEventListener( 'focusout', accessibilityFocusoutListener );
	}

	function accessibilityClickListener() {
		if ( isSkipLink() ) {
			focusSkipLinkFocusElement();
			event.preventDefault();
		}
	}

	function accessibilityFocusoutListener() {
		var AUTOFOCUSED_ELEMENTS = getAutoFocusedElements();

		for ( var i = 0; i < AUTOFOCUSED_ELEMENTS.length; i++ ) {
			removeClass( AUTOFOCUSED_ELEMENTS[ i ], CLASS_AUTOFOCUSED );
		}
	}

	function addInputFieldEvents() {
		document.addEventListener( 'focusin', inputFieldFocusinListener );
		document.addEventListener( 'focusout', inputFieldFocusoutListener );
	}

	function getLabel( inputField ) {
		if ( ! inputField ) {
			return null;
		}

		var INPUT_FIELD_PARENT = inputField.parentElement;

		return INPUT_FIELD_PARENT ? getElementByTagName( TAG_LABEL, INPUT_FIELD_PARENT ) : null;
	}

	function inputFieldFocusinListener() {
		if ( isInputField() ) {
			moveInputFieldNameToLegend();
		}
	}

	function inputFieldFocusoutListener() {
		if ( isInputField() && ! event.target.value ) {
			moveLegendToInputField();
		}
	}

	function isInputField() {
		var INPUT_FIELD = event.target.parentElement;

		return ( matches( event.target, TAG_INPUT, true ) || matches( event.target, TAG_TEXTAREA, true ) ) && INPUT_FIELD && matches( INPUT_FIELD, CLASS_INPUT_FIELD );
	}

	function moveInputFieldNameToLegend() {
		var LABEL = getLabel( event.target );

		if ( LABEL ) {
			addClass( LABEL, CLASS_ACTIVE );
		}
	}

	function moveLegendToInputField() {
		var LABEL = getLabel( event.target );

		if ( LABEL ) {
			removeClass( LABEL, CLASS_ACTIVE );
		}
	}

	function isLinkOfMenuItemWithSubMenu() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_WITH_SUB_MENU ) && TAG_HYPERLINK === event.target.tagName.toLowerCase();
	}

	function isInMainNavigation() {
		var MAIN_NAVIGATION = getMainNavigation();

		return MAIN_NAVIGATION && isDescendantOf( event.target, MAIN_NAVIGATION );
	}

	function addAnchorLinkEvents() {
		document.addEventListener( 'click', anchorLinkClickListener );
		window.addEventListener( 'load', anchorLinkLoadListener );
	}

	function isAnchorLink() {
		var LINK_ELEMENT = getLinkElement();

		return LINK_ELEMENT && isLocalAnchorLink( LINK_ELEMENT ) && ! isPaginationNavLink() && ! ( isLinkOfMenuItemWithSubMenu() && isInMainNavigation() );
	}

	function scrollToAnchorLinkDestination() {
		var LINK_ELEMENT = getLinkElement();

		if ( LINK_ELEMENT ) {
			var ANCHOR_LINK_DESTINATION = getAnchorLinkDestination( LINK_ELEMENT );

			if ( ANCHOR_LINK_DESTINATION ) {
				scrollTo( ANCHOR_LINK_DESTINATION );
				event.preventDefault();
				event.stopPropagation();
			}
		}
	}

	function anchorLinkClickListener() {
		if ( isAnchorLink() ) {
			scrollToAnchorLinkDestination();
		}
	}

	function anchorLinkLoadListener() {
		if ( ! window.location.hash ) {
			return;
		}

		var ANCHOR_LINK_DESTINATION = getAnchorLinkDestination( window.location );

		if ( ! ANCHOR_LINK_DESTINATION ) {
			return;
		}

		if ( isIe() ) {
			var initialCount = 0;
			ensureAnchorLinkDestinationIsVisibleCallback( ANCHOR_LINK_DESTINATION, initialCount );
			return;
		}

		ensureAnchorLinkDestinationIsVisible( ANCHOR_LINK_DESTINATION );
	}

	function ensureAnchorLinkDestinationIsVisible( anchorLinkDestination ) {
		if ( anchorLinkDestination ) {
			scrollTo( anchorLinkDestination, 0 );
		}
	}

	function ensureAnchorLinkDestinationIsVisibleCallback( anchorLinkDestination, count ) {
		if ( ! anchorLinkDestination || isNaN( count ) || count === CALLBACK_MAX_RETRY ) {
			return;
		}

		setTimeout( function() {
			scrollTo( anchorLinkDestination, 0 );

			if ( document.documentElement.scrollTop === getPositionY( anchorLinkDestination ) ) {
				return;
			}

			count++;

			ensureAnchorLinkDestinationIsVisibleCallback( anchorLinkDestination, count );
		}, CALLBACK_INTERVAL );
	}

	function getAnchorLinkDestination( linkElement ) {
		if ( ! linkElement || ! hasAnchorLink( linkElement ) ) {
			return null;
		}

		if ( isHashOnly( linkElement ) ) {
			return document.body;
		}

		var ID = linkElement.hash.substring( 1 );

		return document.getElementById( ID );
	}

	function getLinkElement() {
		var LINK_CANDIDATE_ELEMENT = matches( event.target, TAG_TIME, true ) ? event.target.parentElement : event.target;

		return LINK_CANDIDATE_ELEMENT && matches( LINK_CANDIDATE_ELEMENT, TAG_HYPERLINK, true ) ? LINK_CANDIDATE_ELEMENT : null;
	}

	function hasAnchorLink( linkElement ) {
		return linkElement && ( linkElement.hash || isHashOnly( linkElement ) );
	}

	function isAnotherLocalAnchorLink( linkElement ) {
		return linkElement && linkElement.pathname && window.location.pathname === linkElement.pathname;
	}

	function isHashOnly( linkElement ) {
		return linkElement && linkElement.href && '#' === linkElement.href.charAt( linkElement.href.length - 1 );
	}

	function isLocalAnchorLink( linkElement ) {
		if ( ! linkElement ) {
			return false;
		}

		var ANCHOR_LINK_DESTINATION = getAnchorLinkDestination( linkElement );

		return hasAnchorLink( linkElement ) && ( ANCHOR_LINK_DESTINATION || isAnotherLocalAnchorLink( linkElement ) );
	}

	function isPaginationNavLink() {
		return matches( event.target, CLASS_PAGE_NUMBERS );
	}

	function addEmbedIframeEvents() {
		window.addEventListener( 'resize', debounce( embedIframeResizeListener, 150 ) );
	}

	function initialiseIframes() {
		setIframeSize();
	}

	function embedIframeResizeListener() {
		setIframeSize();
	}

	function isYouTube( iframe ) {
		if ( ! iframe ) {
			return false;
		}

		var WRAPPER = iframe.parentElement;
		var FIGURE = WRAPPER ? WRAPPER.parentElement : null;

		if ( ! FIGURE ) {
			return false;
		}

		return matches( FIGURE, CLASS_BLOCK_EMBED_YOUTUBE );
	}

	function setIframeSize() {
		var IFRAMES = getIframes();

		if ( IFRAMES ) {
			for ( var i = 0; i < IFRAMES.length; i++ ) {
				var IFRAME = IFRAMES[ i ];

				if ( ! isYouTube( IFRAME ) && IFRAME.width && IFRAME.height ) {
					var ASPECT_RATIO = parseFloat( IFRAME.width ) / parseFloat( IFRAME.height );
					var PARENT_WIDTH = parseFloat( window.getComputedStyle( IFRAME.parentElement, null ).width );

					IFRAME.style.width = '100%';
					IFRAME.style.height = Math.round( PARENT_WIDTH / ASPECT_RATIO ) + 'px';
				}
			}
		}
	}

	function addBackToTopEvents() {
		document.addEventListener( 'click', backToTopButtonClickListener );
		window.addEventListener( 'scroll', throttle( backToTopButtonScrollListener, 100 ) );
	}

	function backToTop() {
		scrollTo( document.documentElement );
	}

	function initialiseBackToTopVisibility() {
		toggleBackToTopButtonVisibilityAndBottomPosition();
	}

	function backToTopButtonClickListener() {
		if ( isBackToTopButton() ) {
			backToTop();
		}
	}

	function backToTopButtonScrollListener() {
		toggleBackToTopButtonVisibilityAndBottomPosition();
	}

	function isBackToTopButton() {
		return matches( event.target, CLASS_BACK_TO_TOP );
	}

	function setBackToTopBottom() {
		var BACK_TO_TOP_BUTTON = getBackToTopButton();
		var BOTTOM_NAVBAR = getBottomNavbar();

		if ( BACK_TO_TOP_BUTTON && BOTTOM_NAVBAR ) {
			var BACK_TO_TOP_BOTTOM_MARGIN = convertRemToPx( DISTANCE_MD );
			var BOTTOM = BOTTOM_NAVBAR ? BOTTOM_NAVBAR.offsetHeight + BACK_TO_TOP_BOTTOM_MARGIN : BACK_TO_TOP_BOTTOM_MARGIN;

			BACK_TO_TOP_BUTTON.style.bottom = BOTTOM + 'px';
		}
	}

	function toggleBackToTopButtonBottomPosition() {
		var BACK_TO_TOP_BUTTON = getBackToTopButton();
		var SITE_FOOTER = getSiteFooter();

		if ( BACK_TO_TOP_BUTTON && SITE_FOOTER ) {
			var WINDOW_BOTTOM_POSITION = window.pageYOffset + window.innerHeight;
			var BOTTOM_NAVBAR = getBottomNavbar();
			var FOOTER_TOP = BOTTOM_NAVBAR ? SITE_FOOTER.offsetTop + BOTTOM_NAVBAR.offsetHeight : SITE_FOOTER.offsetTop;

			if ( WINDOW_BOTTOM_POSITION > FOOTER_TOP ) {
				addClass( BACK_TO_TOP_BUTTON, CLASS_BOTTOM );
				BACK_TO_TOP_BUTTON.style.bottom = null;

				return;
			}

			removeClass( BACK_TO_TOP_BUTTON, CLASS_BOTTOM );
			setBackToTopBottom();
		}
	}

	function toggleBackToTopButtonVisibility() {
		var BACK_TO_TOP_BUTTON = getBackToTopButton();

		if ( BACK_TO_TOP_BUTTON ) {
			var BACK_TO_TOP_BUTTON_SHOW_AT = convertRemToPx( DISTANCE_MD );

			if ( window.pageYOffset > BACK_TO_TOP_BUTTON_SHOW_AT ) {
				addClass( BACK_TO_TOP_BUTTON, CLASS_SHOW );

				return;
			}

			removeClass( BACK_TO_TOP_BUTTON, CLASS_SHOW );
		}
	}

	function toggleBackToTopButtonVisibilityAndBottomPosition() {
		toggleBackToTopButtonVisibility();
		toggleBackToTopButtonBottomPosition();
	}

	function addMobileSearchEvents() {
		document.addEventListener( 'click', mobileSearchClickListener );
	}

	function focusMobileSearchButton( isClickAction ) {
		var MOBILE_SEARCH_BUTTON = getMobileSearchButton();

		if ( MOBILE_SEARCH_BUTTON ) {
			focusElement( MOBILE_SEARCH_BUTTON, isClickAction );
		}
	}

	function hideMobileSearch() {
		var MOBILE_SEARCH_BACKGROUND = getMobileSearchBackground();

		if ( MOBILE_SEARCH_BACKGROUND ) {
			removeClass( document.documentElement, CLASS_NO_SCROLL );
			removeClass( MOBILE_SEARCH_BACKGROUND, CLASS_SHOW );
		}
	}

	function isMobileSearchCloseButton() {
		return matches( event.target, CLASS_MOBILE_SEARCH_CLOSE_BUTTON );
	}

	function focusMobileSearchCloseButton( isClickAction ) {
		var MOBILE_SEARCH_CLOSE_BUTTON = getMobileSearchCloseButton();

		if ( MOBILE_SEARCH_CLOSE_BUTTON ) {
			focusElement( MOBILE_SEARCH_CLOSE_BUTTON, isClickAction );
		}
	}

	function isMobileSearchBackground() {
		var IS_MOBILE_SEARCH_CONTAINER = matches( event.target, CLASS_MOBILE_SEARCH_CONTAINER );
		var IS_SHOWN_MOBILE_SEARCH_BACKGROUND = matches( event.target, CLASS_MOBILE_SEARCH_BACKGROUND ) && matches( event.target, CLASS_SHOW );

		return IS_MOBILE_SEARCH_CONTAINER || IS_SHOWN_MOBILE_SEARCH_BACKGROUND;
	}

	function isMobileSearchButton() {
		return matches( event.target, CLASS_MOBILE_SEARCH_BUTTON );
	}

	function isMobileSearchForm() {
		return matches( event.target, CLASS_MOBILE_SEARCH_FORM );
	}

	function mobileSearchClickListener() {
		if ( isMobileSearchBackground() || isMobileSearchCloseButton() ) {
			hideMobileSearch();
			focusMobileSearchButton( IS_CLICK_ACTION );

			return;
		}

		if ( isMobileSearchButton() ) {
			showMobileSearch();
			focusMobileSearchCloseButton( IS_CLICK_ACTION );

			return;
		}

		if ( isMobileSearchForm() ) {
			event.stopPropagation();
		}
	}

	function showMobileSearch() {
		var MOBILE_SEARCH_BACKGROUND = getMobileSearchBackground();

		if ( MOBILE_SEARCH_BACKGROUND ) {
			addClass( document.documentElement, CLASS_NO_SCROLL );
			addClass( MOBILE_SEARCH_BACKGROUND, CLASS_SHOW );
		}
	}

	function addSearchFormEvents() {
		document.addEventListener( 'click', searchFormClickListener, true );
		document.addEventListener( 'input', searchFormInputListener );
		document.addEventListener( 'keydown', searchFormKeydownListener );
	}

	function clearSearchField( isClickAction ) {
		var SEARCH_FIELD_CONTAINER = event.target.parentElement;
		var SEARCH_FIELD = SEARCH_FIELD_CONTAINER ? getElementByClassName( CLASS_SEARCH_FIELD, SEARCH_FIELD_CONTAINER ) : null;

		if ( SEARCH_FIELD ) {
			removeClass( event.target, CLASS_SHOW );
			SEARCH_FIELD.value = '';
			focusElement( SEARCH_FIELD, isClickAction );
		}
	}

	function isSearchClearButton() {
		return matches( event.target, CLASS_SEARCH_CLEAR_BUTTON ) && matches( event.target, CLASS_SHOW );
	}

	function isSearchField() {
		return matches( event.target, CLASS_SEARCH_FIELD );
	}

	function searchFormClickListener() {
		if ( isSearchClearButton() ) {
			clearSearchField( IS_CLICK_ACTION );
			event.preventDefault();
		}
	}

	function searchFormInputListener() {
		if ( isSearchField() ) {
			toggleSearchClearButton();
		}
	}

	function searchFormKeydownListener() {
		if ( isKey( KEY_ENTER ) ) {
			if ( isSearchClearButton() ) {
				clearSearchField();
				event.preventDefault();

				return;
			}

			if ( isSearchField() ) {
				var SEARCH_FIELD_CONTAINER = event.target.parentElement;
				var SEARCH_FORM = SEARCH_FIELD_CONTAINER ? SEARCH_FIELD_CONTAINER.parentElement : null;
				var SEARCH_SUBMIT = SEARCH_FORM ? getElementByClassName( CLASS_SEARCH_SUBMIT, SEARCH_FORM ) : null;

				if ( SEARCH_SUBMIT ) {
					SEARCH_SUBMIT.click();
					event.preventDefault();
				}
			}
		}
	}

	function toggleSearchClearButton() {
		if ( ! matches( event.target, CLASS_SEARCH_FIELD ) ) {
			return;
		}

		var SEARCH_FIELD_CONTAINER = event.target.parentElement;
		var CLEAR_BUTTON = SEARCH_FIELD_CONTAINER ? getElementByClassName( CLASS_SEARCH_CLEAR_BUTTON, SEARCH_FIELD_CONTAINER ) : null;

		if ( CLEAR_BUTTON && undefined !== event.target.value ) {
			if ( 0 === event.target.value.length ) {
				removeClass( CLEAR_BUTTON, CLASS_SHOW );

				return;
			}

			addClass( CLEAR_BUTTON, CLASS_SHOW );
		}
	}

	addAccessibilityCommonEvents();
	addAnchorLinkEvents();
	addBackToTopEvents();
	addEmbedIframeEvents();
	addInputFieldEvents();
	addMobileSearchEvents();
	addSearchFormEvents();
	initialiseBackToTopVisibility();
	initialiseIframes();
}() );
