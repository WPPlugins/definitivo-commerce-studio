/**
 * Which screen sizes show nothing that tells visitors the row continues.
 *
 * A row that scrolls shows it by a cut-off card, by arrows or by an
 * indicator. The tablet follows the desktop indicator. In the centered
 * arrangement the neighbors of the card in the middle are always there, so
 * they are not what tells: only the arrows and the indicator count.
 */

const SIGNALS = {
	Desktop: { peek: 'peekDesktop', arrows: 'showArrowsDesktop' },
	Tablet: { peek: 'peekTablet', arrows: 'showArrowsTablet' },
	Mobile: { peek: 'peekMobile', arrows: 'showArrowsMobile' },
};

/**
 * @param {Object} attributes Block attributes.
 * @return {string[]} Screen sizes ("Desktop", "Tablet", "Mobile") with no
 * cut-off card, no arrows and no indicator.
 */
export function getSizesWithoutSignals( attributes ) {
	return Object.keys( SIGNALS ).filter( ( device ) => {
		const { peek, arrows } = SIGNALS[ device ];
		const indicator =
			'Mobile' === device
				? attributes.indicatorMobile
				: attributes.indicatorDesktop;

		return (
			( 'centered' === attributes.arrangement || ! attributes[ peek ] ) &&
			( ! attributes[ arrows ] ||
				'none' === attributes.arrowsPosition ) &&
			'none' === indicator
		);
	} );
}
