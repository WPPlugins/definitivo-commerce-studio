/**
 * The tab of Commerce Studio in the data of a product: the lists (the
 * highlights, the questions) get a button that adds an item and one, in each
 * item, that takes it out. Without this script the lists still save: the
 * server draws an empty item to be filled.
 */
import './product-content.scss';

( function () {
	/**
	 * @param {HTMLElement} list A list of the tab.
	 * @return {HTMLElement[]} Its items.
	 */
	function getItems( list ) {
		return Array.prototype.slice.call(
			list.querySelectorAll( '[data-wpdefcs-item]' )
		);
	}

	/**
	 * Show or hide the button that adds an item, by the room the list has.
	 *
	 * @param {HTMLElement} list A list of the tab.
	 */
	function refresh( list ) {
		const most = parseInt( list.getAttribute( 'data-most' ), 10 ) || 0;
		const add = list.querySelector( '.wpdefcs-product-content__add' );

		if ( add ) {
			add.hidden = getItems( list ).length >= most;
		}
	}

	/**
	 * @param {HTMLElement} list A list of the tab.
	 */
	function setUp( list ) {
		const items = list.querySelector( '.wpdefcs-product-content__items' );
		const model = list.querySelector( 'template' );
		// The positions already taken; a new item gets the next one.
		let next = getItems( list ).length;

		if ( ! items || ! model ) {
			return;
		}

		list.querySelectorAll( '.wpdefcs-product-content__remove' ).forEach(
			function ( remove ) {
				remove.hidden = false;
			}
		);

		list.addEventListener( 'click', function ( event ) {
			const target = event.target;

			if ( ! ( target instanceof window.HTMLElement ) ) {
				return;
			}

			if ( target.hasAttribute( 'data-wpdefcs-add' ) ) {
				const holder = document.createElement( 'div' );

				holder.innerHTML = model.innerHTML.replace(
					/__index__/g,
					String( next++ )
				);

				const item = holder.firstElementChild;

				if ( item ) {
					const remove = item.querySelector(
						'.wpdefcs-product-content__remove'
					);

					if ( remove ) {
						remove.hidden = false;
					}

					items.appendChild( item );

					const field = item.querySelector( 'input, textarea' );

					if ( field ) {
						field.focus();
					}
				}

				refresh( list );
			}

			if ( target.hasAttribute( 'data-wpdefcs-remove' ) ) {
				const item = target.closest( '[data-wpdefcs-item]' );

				if ( item ) {
					item.remove();
				}

				refresh( list );
			}
		} );

		refresh( list );
	}

	document.querySelectorAll( '[data-wpdefcs-list]' ).forEach( setUp );
} )();
