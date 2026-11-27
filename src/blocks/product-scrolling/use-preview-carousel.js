/**
 * Runs the visitor's navigation on the editor's preview, so its arrows,
 * indicators and keys work the way they do on the site.
 */
import { useEffect } from '@wordpress/element';

import { createCarousel } from './view/carousel';

const ROOT = '.wpdefcs-product-scrolling';

/**
 * The preview is server-rendered HTML that the editor replaces whenever the
 * block changes; each new row gets its own controller.
 *
 * @param {{current: Element|null}} ref  Element holding the preview.
 * @param {Array}                   deps Values that replace that element.
 */
export default function usePreviewCarousel( ref, deps = [] ) {
	useEffect( () => {
		const holder = ref.current;

		if ( ! holder ) {
			return undefined;
		}

		let row = null;
		let carousel = null;

		const attach = () => {
			const next = holder.querySelector( ROOT );

			// The controller changes the row's own markup; only a new row
			// needs a new controller.
			if ( next === row ) {
				return;
			}

			carousel?.destroy();
			row = next;
			// Nothing rotates and nothing is bought on the editor's preview.
			carousel = row ? createCarousel( row, { rotate: false } ) : null;
		};

		const observer = new holder.ownerDocument.defaultView.MutationObserver(
			attach
		);

		observer.observe( holder, { childList: true, subtree: true } );
		attach();

		return () => {
			observer.disconnect();
			carousel?.destroy();
		};
		// eslint-disable-next-line react-hooks/exhaustive-deps -- The caller lists what replaces the element.
	}, [ ref, ...deps ] );
}
