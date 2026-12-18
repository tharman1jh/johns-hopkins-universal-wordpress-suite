import { navigationUtil } from '../util';

const { keepSubMenusVisible, isMobile } = navigationUtil;

/**
 * Big Screens - Show/hide sub-menus onmouseenter/leave toggle buttons.
 */
function mouseNavigation() {
	// Get ALL <li.menu-item-has-children> items with nested ul.sub-menus
	// NOTE: #marie-main-menu corresponds to the 'menu_id' arg to wp_nav_menu().
	const lisWithChildren = document.querySelectorAll(
		'#marie-main-menu .menu-item-has-children'
	);

	if ( ! lisWithChildren || ! lisWithChildren.length ) {
		return;
	}

	// Show onMouseEnter.
	lisWithChildren.forEach( ( li ) => {
		li.addEventListener( 'mouseenter', function showSubMenu() {
			// Don't do anything if mobile menu is showing.
			const mobile = isMobile();
			if ( mobile ) {
				return;
			}
			this.classList.add( 'show' );
			const toggle = this.querySelector( '.sub-menu-toggle' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'true' );
			}
			const subMenu = this.querySelector( '.sub-menu' );
			if ( subMenu ) {
				subMenu.classList.add( 'show' );
			}

			// change css class if sub-menu goes off RHS of screen.
			keepSubMenusVisible( li );
		} );

		// hide onMouseLeave
		li.addEventListener( 'mouseleave', function hideSubMenu() {
			// Don't do anything if mobile menu is showing.
			const mobile = isMobile();
			if ( mobile ) {
				return;
			}
			this.classList.remove( 'show' );
			const toggle = this.querySelector( '.sub-menu-toggle' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
			const subMenu = this.querySelector( '.sub-menu' );
			if ( subMenu ) {
				subMenu.classList.remove( 'show' );
			}
		} );
	} );
}
export default mouseNavigation;
