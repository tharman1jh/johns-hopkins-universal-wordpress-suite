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

	var CLASS_AUTOFOCUSED = 'autofocused';
	var CLASS_MENU_FLIP = 'menu-flip';
	var CLASS_MOBILE_DEVICE = 'mobile-device';
	var CLASS_NO_SCROLL = 'no-scroll';
	var CLASS_SHOW = 'show';
	var CLASS_CLOSE_MENU_BUTTON_CONTAINER = 'close-menu-button__container';
	var CLASS_HEADER_MENU_BUTTON = 'site-header__menu-button';
	var CLASS_MAIN_NAVIGATION = 'main-navigation';
	var CLASS_MENU = 'menu';
	var CLASS_MENU_CONTAINER = 'menu-container';
	var CLASS_MENU_ITEM = 'menu-item';
	var CLASS_MENU_WITH_SUB_MENU = 'menu-item-has-children';
	var CLASS_MOBILE_MENU_BACKGROUND = 'main-navigation-background';
	var CLASS_MOBILE_MENU_BUTTON = 'mobile-navigation__menu-button';
	var CLASS_MOBILE_MENU_CLOSE_BUTTON = 'close-menu-button';
	var CLASS_SUB_MENU = 'sub-menu';
	var CLASS_SUB_MENU_TOGGLE = 'sub-menu-toggle';
	var CLASS_SUB_MENU_TOGGLE_TEXT_CLOSE = 'sub-menu-toggle-text-close';
	var CLASS_SUB_MENU_TOGGLE_TEXT_OPEN = 'sub-menu-toggle-text-open';
	var ATTRIBUTE_NAME_ARIA_EXPANDED = 'aria-expanded';
	var ATTRIBUTE_NAME_ARIA_HIDDEN = 'aria-hidden';
	var ATTRIBUTE_VALUE_FALSE = 'false';
	var ATTRIBUTE_VALUE_TRUE = 'true';
	var TAG_HYPERLINK = 'a';
	var KEY_DOWN = [ 'ArrowDown', '40' ];
	var KEY_ENTER = [ 'Enter', '13' ];
	var KEY_ESCAPE = [ 'Escape', '27' ];
	var KEY_TAB = [ 'Tab', '9' ];
	var KEY_UP = [ 'ArrowUp', '38' ];
	var KEY_ID_KEY = 0;
	var KEY_ID_KEYCODE = 1;
	var CALLBACK_MAX_RETRY = 20;
	var CALLBACK_INTERVAL = 50;
	var DELAY_SHORT = 100;
	var DELAY_SHORTER = 50;
	var IS_CLICK_ACTION = true;
	var IS_TO_OPEN_SUB_MENU = true;
	var IS_TO_CLOSE_SUB_MENU = false;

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

	function isMobile() {
		return matches( document.body, CLASS_MOBILE_DEVICE );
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

	function getHeaderMenuButton() {
		return getElementByClassName( CLASS_HEADER_MENU_BUTTON );
	}

	function getLastTopLevelMobileMenuItemLink() {
		return document.querySelector( '.'.concat( CLASS_MENU_CONTAINER, '.' ).concat( CLASS_SHOW, ' .' ).concat( CLASS_MENU, ':last-of-type > .' ).concat( CLASS_MENU_ITEM, ':last-of-type > ' ).concat( TAG_HYPERLINK ) );
	}

	function getMainNavigation() {
		return getElementByClassName( CLASS_MAIN_NAVIGATION );
	}

	function getMenu() {
		var MENU_CONTAINER = getMenuContainer();

		return MENU_CONTAINER ? getElementByClassName( CLASS_MENU, MENU_CONTAINER ) : null;
	}

	function getMenuBackground() {
		return getElementByClassName( CLASS_MOBILE_MENU_BACKGROUND );
	}

	function getMenuContainer() {
		return getElementByClassName( CLASS_MENU_CONTAINER );
	}

	function getMobileMenuButton() {
		return getElementByClassName( CLASS_MOBILE_MENU_BUTTON );
	}

	function getMobileMenuCloseButton() {
		return getElementByClassName( CLASS_MOBILE_MENU_CLOSE_BUTTON );
	}

	function getOpenedTopLevelDesktopMenuItemLink() {
		var TOP_LEVEL_DESKTOP_MENU_ITEMS = document.querySelectorAll( '.'.concat( CLASS_MENU_CONTAINER, ':not(.' ).concat( CLASS_SHOW, ') .' ).concat( CLASS_MENU, ' > .' ).concat( CLASS_MENU_ITEM ) );

		for ( var i = 0; i < TOP_LEVEL_DESKTOP_MENU_ITEMS.length; i++ ) {
			if ( matches( TOP_LEVEL_DESKTOP_MENU_ITEMS[ i ], CLASS_SHOW ) ) {
				return getElementByTagName( TAG_HYPERLINK, TOP_LEVEL_DESKTOP_MENU_ITEMS[ i ] );
			}
		}

		return null;
	}

	function focusFirstSubMenuItemLink( isClickAction ) {
		var MENU_ITEM = event.target.parentElement;
		var SUB_MENU = MENU_ITEM ? getElementByClassName( CLASS_SUB_MENU, MENU_ITEM ) : null;
		var FIRST_SUB_MENU_ITEM = SUB_MENU ? SUB_MENU.firstElementChild : null;
		var FIRST_SUB_MENU_ITEM_LINK = FIRST_SUB_MENU_ITEM && matches( FIRST_SUB_MENU_ITEM, CLASS_MENU_ITEM ) ? getElementByTagName( TAG_HYPERLINK, FIRST_SUB_MENU_ITEM ) : null;

		if ( FIRST_SUB_MENU_ITEM_LINK ) {
			focusElement( FIRST_SUB_MENU_ITEM_LINK, isClickAction );
		}
	}

	function focusHeaderMenuButton( isClickAction ) {
		var HEADER_MENU_BUTTON = getHeaderMenuButton();

		if ( HEADER_MENU_BUTTON ) {
			focusElement( HEADER_MENU_BUTTON, isClickAction );
		}
	}

	function focusLastTopLevelMobileMenuItemLink() {
		var LAST_TOP_LEVEL_MOBILE_MENU_ITEM_LINK = getLastTopLevelMobileMenuItemLink();

		if ( LAST_TOP_LEVEL_MOBILE_MENU_ITEM_LINK ) {
			focusElement( LAST_TOP_LEVEL_MOBILE_MENU_ITEM_LINK );
		}
	}

	function focusMobileMenuCloseButton( isClickAction ) {
		var MOBILE_MENU_CLOSE_BUTTON = getMobileMenuCloseButton();

		if ( MOBILE_MENU_CLOSE_BUTTON ) {
			focusElement( MOBILE_MENU_CLOSE_BUTTON, isClickAction );
		}
	}

	function focusNextMenuItemLink() {
		var NEXT_MENU_ITEM = getNextMenuItem();
		var NEXT_MENU_ITEM_LINK = NEXT_MENU_ITEM ? getElementByTagName( TAG_HYPERLINK, NEXT_MENU_ITEM ) : null;

		if ( NEXT_MENU_ITEM_LINK ) {
			NEXT_MENU_ITEM_LINK.focus();
		}
	}

	function focusPreviousMenuItemLink() {
		var PREVIOUS_MENU_ITEM = getPreviousMenuItem();
		var PREVIOUS_MENU_ITEM_LINK = PREVIOUS_MENU_ITEM ? getElementByTagName( TAG_HYPERLINK, PREVIOUS_MENU_ITEM ) : null;

		if ( PREVIOUS_MENU_ITEM_LINK ) {
			PREVIOUS_MENU_ITEM_LINK.focus();
		}
	}

	function isEndOfMainNavigation() {
		var MAIN_NAVIGATION = getElementByClassName( CLASS_MAIN_NAVIGATION );
		var MENUS = MAIN_NAVIGATION ? MAIN_NAVIGATION.getElementsByClassName( CLASS_MENU ) : null;
		var LAST_MENU = MENUS && 0 !== MENUS.length ? MENUS[ MENUS.length - 1 ] : null;

		return LAST_MENU && isDescendantOf( event.target, LAST_MENU );
	}

	function isEndOfMenu() {
		if ( ! ( isMenuItemLink() || isSubMenuToggleClosed() ) || isLinkOfMenuItemWithSubMenu() ) {
			return false;
		}

		return event.target.parentElement && isEndOfMenuCallback( event.target.parentElement );
	}

	function isHeaderMenuButton() {
		return matches( event.target, CLASS_HEADER_MENU_BUTTON );
	}

	function isLastSubMenuItemLink() {
		return isSubMenuItemLink() && ! getNextMenuItem();
	}

	function isLinkOfMenuItemWithSubMenu() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_WITH_SUB_MENU ) && TAG_HYPERLINK === event.target.tagName.toLowerCase();
	}

	function isLinkOfMenuItemWithSubMenuWithNoHref() {
		return isLinkOfMenuItemWithSubMenu() && ( ! event.target.href || '#' === event.target.href.charAt( event.target.href.length - 1 ) );
	}

	function isLinkOfNotFirstSubMenuItem() {
		var PREVIOUS_MENU_ITEM = getPreviousMenuItem();

		return isSubMenuItemLink() && PREVIOUS_MENU_ITEM;
	}

	function isLinkOfNotLastSubMenuItem() {
		var NEXT_MENU_ITEM = getNextMenuItem();

		return isSubMenuItemLink() && NEXT_MENU_ITEM;
	}

	function isMenuItemLink() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_ITEM );
	}

	function isSubMenuToggle() {
		return matches( event.target, CLASS_SUB_MENU_TOGGLE );
	}

	function isSubMenuToggleClosed() {
		var SUB_MENU = event.target.parentElement;

		return isSubMenuToggle() && SUB_MENU && ! matches( SUB_MENU, CLASS_SHOW );
	}

	function menuClicked() {
		var MENU_CONTAINER = getMenuContainer();

		return MENU_CONTAINER && 0 !== MENU_CONTAINER.getElementsByClassName( CLASS_AUTOFOCUSED ).length;
	}

	function getNextMenuItem() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_ITEM ) && MENU_ITEM.nextElementSibling && matches( MENU_ITEM.nextElementSibling, CLASS_MENU_ITEM ) ? MENU_ITEM.nextElementSibling : null;
	}

	function getPreviousMenuItem() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_ITEM ) && MENU_ITEM.previousElementSibling && matches( MENU_ITEM.previousElementSibling, CLASS_MENU_ITEM ) ? MENU_ITEM.previousElementSibling : null;
	}

	function isEndOfMenuCallback( element ) {
		if ( ! element || ! element.parentElement || ! matches( element, CLASS_MENU_ITEM ) || element.nextElementSibling ) {
			return false;
		}

		if ( matches( element.parentElement, CLASS_SUB_MENU ) ) {
			return element.parentElement.parentElement && isEndOfMenuCallback( element.parentElement.parentElement );
		}

		return matches( element.parentElement, CLASS_MENU );
	}

	function isSubMenuItemLink() {
		if ( ! isMenuItemLink() ) {
			return false;
		}

		var MENU_ITEM = event.target.parentElement;
		var PARENT_SUB_MENU = MENU_ITEM ? MENU_ITEM.parentElement : null;

		return PARENT_SUB_MENU && matches( PARENT_SUB_MENU, CLASS_SUB_MENU );
	}

	function addMenuEvents() {
		document.addEventListener( 'click', menuClickListener );
		window.addEventListener( 'resize', throttle( menuResizeListener, 150 ) );
		window.addEventListener( 'scroll', throttle( menuScrollListener, 100 ) );
	}

	function closeAllMenusAtSameLevelAndBelow() {
		var MENU_ITEM = event.target.parentElement;
		var PARENT_MENU_ITEM = MENU_ITEM ? MENU_ITEM.parentElement : null;

		if ( PARENT_MENU_ITEM ) {
			if ( matches( PARENT_MENU_ITEM, CLASS_MENU ) ) {
				closeMenu();
			}

			closeDescendantMenuItems( PARENT_MENU_ITEM );
		}
	}

	function closeMenu() {
		var MENU_CONTAINER = getMenuContainer();

		if ( MENU_CONTAINER ) {
			closeDescendantMenuItems( MENU_CONTAINER );
		}
	}

	function closeMobileMenu() {
		var MENU_BACKGROUND = getMenuBackground();
		var MENU_CONTAINER = getMenuContainer();

		if ( MENU_BACKGROUND && MENU_CONTAINER ) {
			closeMenu();
			removeClass( MENU_CONTAINER, CLASS_SHOW );
			setTimeout( function() {
				removeClass( MENU_BACKGROUND, CLASS_SHOW );
				removeClass( document.body, CLASS_NO_SCROLL );
			}, DELAY_SHORT );
		}
	}

	function focusMobileMenuButton( isClickAction ) {
		var MOBILE_MENU_BUTTON = getMobileMenuButton();

		if ( MOBILE_MENU_BUTTON ) {
			focusElement( MOBILE_MENU_BUTTON, isClickAction );
		}
	}

	function isInMainNavigation() {
		var MAIN_NAVIGATION = getMainNavigation();

		return MAIN_NAVIGATION && isDescendantOf( event.target, MAIN_NAVIGATION );
	}

	function isInOpenMobileMenu() {
		var MENU_CONTAINER = getMenuContainer();

		return MENU_CONTAINER && matches( MENU_CONTAINER, CLASS_SHOW ) && isDescendantOf( event.target, MENU_CONTAINER );
	}

	function isMobileMenuCloseButton() {
		return matches( event.target, CLASS_MOBILE_MENU_CLOSE_BUTTON );
	}

	function mobileMenuIsOpen() {
		var MENU_CONTAINER = getMenuContainer();

		return MENU_CONTAINER && matches( MENU_CONTAINER, CLASS_SHOW );
	}

	function openMobileMenu() {
		var MENU_BACKGROUND = getMenuBackground();
		var MENU_CONTAINER = getMenuContainer();
		var MENU = getMenu();
		var CLOSE_BUTTON = getMobileMenuCloseButton();

		if ( MENU_BACKGROUND && MENU_CONTAINER && MENU && CLOSE_BUTTON ) {
			addClass( document.body, CLASS_NO_SCROLL );
			addClass( MENU_BACKGROUND, CLASS_SHOW );
			setTimeout( function() {
				addClass( MENU_CONTAINER, CLASS_SHOW );
				MENU.scrollIntoView();
			}, DELAY_SHORTER );
		}
	}

	function openSubMenu() {
		var MENU_ITEM = event.target.parentElement;
		var MENU_ITEM_LINK = event.target;
		var SUB_MENU = MENU_ITEM ? getElementByClassName( CLASS_SUB_MENU, MENU_ITEM ) : null;

		if ( MENU_ITEM && MENU_ITEM_LINK && SUB_MENU ) {
			addClass( MENU_ITEM, CLASS_SHOW );
			addClass( SUB_MENU, CLASS_SHOW );
			toggleSubMenuToggle( MENU_ITEM, IS_TO_OPEN_SUB_MENU );
			event.preventDefault();
			event.stopPropagation();
		}
	}

	function setSubMenuDirection() {
		var MENU_ITEM = event.target.parentElement;
		var SUB_MENU = MENU_ITEM ? getElementByClassName( CLASS_SUB_MENU, MENU_ITEM ) : null;

		if ( SUB_MENU && matches( SUB_MENU, CLASS_SUB_MENU ) ) {
			if ( matches( SUB_MENU, CLASS_SHOW ) && document.body.clientWidth < SUB_MENU.getBoundingClientRect().left + SUB_MENU.offsetWidth ) {
				addClass( SUB_MENU, CLASS_MENU_FLIP );

				return;
			}

			removeClass( SUB_MENU, CLASS_MENU_FLIP );
		}
	}

	function closeDescendantMenuItems( element ) {
		if ( element ) {
			var OPEN_MENUS = element.querySelectorAll( '.'.concat( CLASS_SHOW ) );

			for ( var i = 0; i < OPEN_MENUS.length; i++ ) {
				removeClass( OPEN_MENUS[ i ], CLASS_SHOW );
				removeClass( OPEN_MENUS[ i ], CLASS_MENU_FLIP );
				toggleSubMenuToggle( OPEN_MENUS[ i ], IS_TO_CLOSE_SUB_MENU );
			}
		}
	}

	function isCloseMenuButtonContainer() {
		return matches( event.target, CLASS_CLOSE_MENU_BUTTON_CONTAINER );
	}

	function isMobileMenuBackground() {
		return matches( event.target, CLASS_MOBILE_MENU_BACKGROUND );
	}

	function isMobileMenuButton() {
		return matches( event.target, CLASS_MOBILE_MENU_BUTTON );
	}

	function isOpenMenuItem() {
		var MENU_ITEM = event.target.parentElement;

		return MENU_ITEM && matches( MENU_ITEM, CLASS_MENU_ITEM ) && matches( MENU_ITEM, CLASS_SHOW );
	}

	function isOpenMobileMenu() {
		var MENU_CONTAINER = event.target.parentElement;

		return MENU_CONTAINER && matches( event.target, CLASS_MENU ) && matches( MENU_CONTAINER, CLASS_MENU_CONTAINER ) && matches( MENU_CONTAINER, CLASS_SHOW );
	}

	function isOpenMobileMenuContainer() {
		return matches( event.target, CLASS_MENU_CONTAINER ) && matches( event.target, CLASS_SHOW );
	}

	function menuClickListener() {
		if ( isInMainNavigation() ) {
			if ( isSubMenuToggle() ) {
				if ( isOpenMenuItem() ) {
					closeAllMenusAtSameLevelAndBelow();
					event.preventDefault();

					return;
				}

				closeAllMenusAtSameLevelAndBelow();
				openSubMenu();

				if ( ! isInOpenMobileMenu() ) {
					setSubMenuDirection();
				}

				return;
			}

			if ( isLinkOfMenuItemWithSubMenuWithNoHref() ) {
				if ( isOpenMenuItem() ) {
					closeAllMenusAtSameLevelAndBelow();
					focusElement( event.target, IS_CLICK_ACTION );
					event.preventDefault();

					return;
				}

				closeAllMenusAtSameLevelAndBelow();
				openSubMenu();
				focusFirstSubMenuItemLink( IS_CLICK_ACTION );

				if ( ! isInOpenMobileMenu() ) {
					setSubMenuDirection();
				}

				return;
			}

			if ( isMenuItemLink() ) {
				event.stopPropagation();

				return;
			}
		}

		if ( isHeaderMenuButton() || isMobileMenuButton() ) {
			openMobileMenu();
			focusMobileMenuCloseButton( IS_CLICK_ACTION );

			return;
		}

		if ( isMobileMenuBackground() || isMobileMenuCloseButton() ) {
			closeMobileMenu();

			if ( isMobile() ) {
				focusMobileMenuButton( IS_CLICK_ACTION );

				return;
			}

			focusHeaderMenuButton( IS_CLICK_ACTION );

			return;
		}

		if ( isOpenMobileMenu() || isOpenMobileMenuContainer() || isCloseMenuButtonContainer() ) {
			event.preventDefault();

			return;
		}

		closeMenu();
	}

	function menuResizeListener() {
		var MENU_BACKGROUND = getMenuBackground();
		var MENU_CONTAINER = getMenuContainer();

		if ( MENU_BACKGROUND && MENU_CONTAINER && ! isMobile() ) {
			closeMenu();
			removeClass( MENU_CONTAINER, CLASS_SHOW );
			removeClass( MENU_BACKGROUND, CLASS_SHOW );
			removeClass( document.body, CLASS_NO_SCROLL );
		}
	}

	function menuScrollListener() {
		closeMenu();
	}

	function toggleSubMenuToggle( element, isToOpenSubMenu ) {
		if ( ! matches( element, CLASS_MENU_WITH_SUB_MENU ) || 'boolean' !== typeof isToOpenSubMenu ) {
			return;
		}

		var SUB_MENU_TOGGLE = getElementByClassName( CLASS_SUB_MENU_TOGGLE, element );

		if ( ! SUB_MENU_TOGGLE ) {
			return;
		}

		var ARIA_EXPANDED_VALUE = isToOpenSubMenu ? ATTRIBUTE_VALUE_TRUE : ATTRIBUTE_VALUE_FALSE;

		SUB_MENU_TOGGLE.setAttribute( ATTRIBUTE_NAME_ARIA_EXPANDED, ARIA_EXPANDED_VALUE );
	}

	var mouseDown = false;
	function addAccessibilityMenuEvents() {
		document.addEventListener( 'focus', accessibilityMenuFocusListener );
		document.addEventListener( 'focusin', accessibilityMenuFocusinListener );
		document.addEventListener( 'keydown', accessibilityMenuKeydownListener );
		document.addEventListener( 'mousedown', accessibilityMenuMousedownListener );
		document.addEventListener( 'mouseup', accessibilityMenuMouseupListener );
	}

	function accessibilityMenuFocusListener() {
		if ( mouseDown ) {
			event.activeElement.blur();
		}
	}

	function accessibilityMenuFocusinListener() {
		if ( isMenuItemLink() && ! isSubMenuToggle() && ! mouseDown ) {
			closeAllMenusAtSameLevelAndBelow();
		}
	}

	function accessibilityMenuKeydownListener() {
		if ( isKey( KEY_DOWN ) ) {
			if ( isInMainNavigation() ) {
				if ( isLinkOfNotLastSubMenuItem() ) {
					focusNextMenuItemLink();
					event.preventDefault();

					return;
				}

				if ( isLastSubMenuItemLink() ) {
					event.preventDefault();

					return;
				}
			}

			return;
		}

		if ( isKey( KEY_ENTER ) ) {
			if ( isHeaderMenuButton() ) {
				openMobileMenu();
				focusMobileMenuCloseButton();
				event.preventDefault();

				return;
			}

			if ( isInMainNavigation() && isSubMenuToggleClosed() ) {
				openSubMenu();

				if ( ! isInOpenMobileMenu() ) {
					setSubMenuDirection();
				}

				event.preventDefault();

				return;
			}

			if ( isInMainNavigation() && isLinkOfMenuItemWithSubMenuWithNoHref() ) {
				openSubMenu();
				focusFirstSubMenuItemLink();

				if ( ! isInOpenMobileMenu() ) {
					setSubMenuDirection();
				}

				event.preventDefault();

				return;
			}

			if ( isMobileMenuCloseButton() ) {
				closeMobileMenu();
				focusHeaderMenuButton();
				event.preventDefault();

				return;
			}

			return;
		}

		if ( isKey( KEY_ESCAPE ) ) {
			if ( mobileMenuIsOpen() ) {
				var WAS_CLICK_ACTION = menuClicked();

				closeMobileMenu();
				focusHeaderMenuButton( WAS_CLICK_ACTION );
				event.preventDefault();

				return;
			}

			var OPENED_TOP_LEVEL_DESKTOP_MENU_ITEM_LINK = getOpenedTopLevelDesktopMenuItemLink();

			if ( OPENED_TOP_LEVEL_DESKTOP_MENU_ITEM_LINK ) {
				var _WAS_CLICK_ACTION = menuClicked();

				closeMenu();
				focusElement( OPENED_TOP_LEVEL_DESKTOP_MENU_ITEM_LINK, _WAS_CLICK_ACTION );
				event.preventDefault();

				return;
			}
		}

		if ( isKey( KEY_TAB ) ) {
			if ( isInMainNavigation() ) {
				if ( event.shiftKey && isMobileMenuCloseButton() ) {
					focusLastTopLevelMobileMenuItemLink();

					return;
				}

				if ( ! event.shiftKey && isEndOfMenu() ) {
					closeMenu();

					if ( isInOpenMobileMenu() && isEndOfMainNavigation() ) {
						focusMobileMenuCloseButton();
					}

					return;
				}
			}
		}

		if ( isKey( KEY_UP ) ) {
			if ( isInMainNavigation() ) {
				if ( isLinkOfNotFirstSubMenuItem() ) {
					focusPreviousMenuItemLink();
					event.preventDefault();

					return;
				}

				if ( isMenuItemLink() ) {
					event.preventDefault();
				}
			}
		}
	}

	function accessibilityMenuMousedownListener() {
		mouseDown = true;
	}

	function accessibilityMenuMouseupListener() {
		mouseDown = false;
	}

	addMenuEvents();
	addAccessibilityMenuEvents();
}() );
