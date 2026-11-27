import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the layout (the heading, the table with its featured column and
 * the button), in soft shapes, and one line that says where the content is
 * written.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-comparison-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
			</div>
			<div className={ `${ base }__table` } aria-hidden="true">
				{ [ 1, 2, 3, 4 ].map( ( line ) => (
					<div key={ line } className={ `${ base }__row` }>
						<span className={ `${ base }__cell` } />
						<span
							className={ `${ base }__cell ${ base }__cell--featured` }
						/>
						<span className={ `${ base }__cell` } />
					</div>
				) ) }
			</div>
			<div className={ `${ base }__button` } aria-hidden="true" />
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Comparison Table', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the title, the columns and the features in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
