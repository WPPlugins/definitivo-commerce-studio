import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the footer (the brand, the columns, the strip and the last
 * line), in soft shapes, and one line that says where the content is written.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-footer-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__main` } aria-hidden="true">
				{ [ 1, 2, 3, 4 ].map( ( column ) => (
					<span key={ column } className={ `${ base }__column` }>
						<span className={ `${ base }__title` } />
						<span />
						<span />
						<span />
					</span>
				) ) }
			</div>
			<div className={ `${ base }__strip` } aria-hidden="true" />
			<div className={ `${ base }__bottom` } aria-hidden="true" />
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Page Footer', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the brand, the links and the rest in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
