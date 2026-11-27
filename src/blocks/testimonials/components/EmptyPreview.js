import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the layout (the heading, three cards and the strip), in soft
 * shapes, and one line that says where the content is written.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-testimonials-empty';
	const card = () => (
		<span className={ `${ base }__card` }>
			<span className={ `${ base }__person` }>
				<span className={ `${ base }__dot` } />
				<span className={ `${ base }__bar` } />
			</span>
			<span className={ `${ base }__line` } />
			<span className={ `${ base }__line` } />
			<span className={ `${ base }__line ${ base }__line--short` } />
		</span>
	);

	return (
		<div className={ base }>
			<div className={ `${ base }__header` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
				<span className={ `${ base }__text` } />
			</div>
			<div className={ `${ base }__cards` } aria-hidden="true">
				{ card() }
				{ card() }
				{ card() }
			</div>
			<div className={ `${ base }__strip` } aria-hidden="true" />
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Testimonials', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the content in the settings sidebar: the title, the testimonials and the facts.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
