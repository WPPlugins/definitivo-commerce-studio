/**
 * What a Product Scrolling row shows about where it is: the state of the
 * arrows, the bars, the dots and the live region that says the position.
 *
 * It only reads the numbers it is given and writes the controls; the row's
 * own state classes stay with the controller.
 */
import { formatPosition } from './track';

const ROOT = 'wpdefcs-product-scrolling';

/**
 * @param {Element} root    The block's element.
 * @param {Object}  options The block's data attributes.
 * @return {{render: (state: Object, say?: boolean) => void}} Writer of the controls.
 */
export function createIndicators( root, options ) {
	const pick = ( selector ) => [ ...root.querySelectorAll( selector ) ];

	return {
		/**
		 * @param {Object}  state
		 * @param {boolean} state.atStart  Whether the row is at its start.
		 * @param {boolean} state.atEnd    Whether the row is at its end.
		 * @param {number}  state.pages    Number of pages.
		 * @param {number}  state.page     Current page.
		 * @param {number}  state.position Position said in the live region.
		 * @param {number}  state.total    Products in the row.
		 * @param {number}  state.progress Share scrolled, from 0 to 1.
		 * @param {boolean} say            Whether to say the position too.
		 */
		render(
			{ atStart, atEnd, pages, page, position, total, progress },
			say = false
		) {
			pick( '[data-wpdefcs-arrow]' ).forEach( ( button ) => {
				const forward = 'next' === button.dataset.wpdefcsArrow;
				const isEnd = forward ? atEnd : atStart;
				const restarts = forward && 'restart' === options.endAction;

				button.setAttribute(
					'aria-disabled',
					String( isEnd && ! restarts )
				);
			} );

			pick( '[data-wpdefcs-bar]' ).forEach( ( bar ) => {
				bar.style.setProperty(
					'--wpdefcs-progress',
					String( progress )
				);
			} );

			pick( '[data-wpdefcs-dots]' ).forEach( ( dots ) => {
				while ( dots.children.length < pages ) {
					const dot = root.ownerDocument.createElement( 'span' );

					dot.className = `${ ROOT }__dot`;
					dot.dataset.wpdefcsDot = String( dots.children.length );
					dots.append( dot );
				}

				while ( dots.children.length > pages ) {
					dots.lastElementChild.remove();
				}

				[ ...dots.children ].forEach( ( dot, index ) => {
					dot.classList.toggle( 'is-current', index === page );
				} );
			} );

			if ( say ) {
				const live = root.querySelector( '[data-wpdefcs-live]' );

				if ( live && options.position ) {
					live.textContent = formatPosition(
						options.position,
						position,
						total
					);
				}
			}
		},
	};
}
