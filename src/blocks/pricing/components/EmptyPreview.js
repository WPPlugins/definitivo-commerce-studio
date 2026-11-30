import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the layout (the heading and two plans, the second one featured),
 * in soft shapes, and one line that says where the content is written. The
 * drawing is decoration: only the line is read out.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-pricing-empty';
	const plan = ( name ) => (
		<span className={ `${ base }__plan ${ base }__plan--${ name }` }>
			<span className={ `${ base }__name` } />
			<span className={ `${ base }__price` } />
			<span className={ `${ base }__line` } />
			<span className={ `${ base }__line` } />
			<span className={ `${ base }__line ${ base }__line--short` } />
			<span className={ `${ base }__button` } />
		</span>
	);

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
			</div>
			<div className={ `${ base }__plans` } aria-hidden="true">
				{ plan( 'plain' ) }
				{ plan( 'featured' ) }
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Pricing Table', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the content in the settings sidebar: the title, the text and the plans.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
