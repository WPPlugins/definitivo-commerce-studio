import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the layout (the heading and the questions in two columns, the
 * first of each open), in soft shapes, and one line that says where the
 * content is written.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-faq-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
			</div>
			<div className={ `${ base }__list` } aria-hidden="true">
				{ [ 1, 2, 3, 4, 5, 6 ].map( ( key ) => (
					<span
						key={ key }
						className={ `${ base }__item${
							key <= 2 ? ` ${ base }__item--open` : ''
						}` }
					/>
				) ) }
			</div>
			<p className={ `${ base }__hint` }>
				<strong>{ __( 'FAQ', 'definitivo-commerce-studio' ) }</strong>
				{ __(
					'Write the title, the questions and the answers in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
