import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written and no
 * photo: a drawing of the layout (the heading, the photo with its points, the
 * panel beside it and the names under them), in soft shapes, and one line
 * that says where the content is chosen.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-hotspots-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
			</div>
			<div className={ `${ base }__stage` } aria-hidden="true">
				<span className={ `${ base }__photo` }>
					<span className={ `${ base }__spot` } />
					<span className={ `${ base }__spot` } />
					<span className={ `${ base }__spot` } />
				</span>
				<span className={ `${ base }__panel` } />
			</div>
			<div className={ `${ base }__tabs` } aria-hidden="true">
				<span className={ `${ base }__tab ${ base }__tab--open` } />
				<span className={ `${ base }__tab` } />
				<span className={ `${ base }__tab` } />
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Product Hotspots', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Choose the photo and write the points in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
