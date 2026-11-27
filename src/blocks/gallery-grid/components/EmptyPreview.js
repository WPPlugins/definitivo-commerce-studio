import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written and no
 * photo: a drawing of the layout (the heading and the photos in a grid, each
 * over the line of its caption), in soft shapes, and one line that says where
 * the content is chosen.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-gallery-grid-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
			</div>
			<div className={ `${ base }__grid` } aria-hidden="true">
				{ [ 1, 2, 3, 4, 5, 6 ].map( ( key ) => (
					<span key={ key } className={ `${ base }__card` }>
						<span />
						<span />
					</span>
				) ) }
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Grid Gallery', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Choose the photos and write the title in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
