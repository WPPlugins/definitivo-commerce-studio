import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written and no
 * photo: a drawing of the layout (the heading, the large photo, the two beside
 * it and the thumbnails), in soft shapes, and one line that says where the
 * content is chosen.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-gallery-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
				<span className={ `${ base }__text` } />
			</div>
			<div className={ `${ base }__viewer` } aria-hidden="true">
				<span className={ `${ base }__large` } />
				<span className={ `${ base }__small` } />
				<span className={ `${ base }__small` } />
			</div>
			<div className={ `${ base }__thumbs` } aria-hidden="true">
				{ [ 1, 2, 3, 4, 5 ].map( ( key ) => (
					<span key={ key } className={ `${ base }__thumb` } />
				) ) }
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Carousel Gallery', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Choose the photos and write the title in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
