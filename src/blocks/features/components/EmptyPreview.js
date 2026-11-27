import { __ } from '@wordpress/i18n';

/**
 * What the canvas shows while the Features block has nothing written: a
 * drawing of the layout, with the place of the heading and of the cards, and a
 * line that says where the content is written. The drawing is decoration:
 * only the line is read out.
 *
 * @return {Object} The placeholder.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-features-empty';
	const card = ( name ) => (
		<span className={ `${ base }__card ${ base }__card--${ name }` }>
			<span className={ `${ base }__dot` } />
			<span className={ `${ base }__bar` } />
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
				{ card( 'large' ) }
				{ card( 'small' ) }
				{ card( 'small' ) }
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Product Features', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the content in the settings sidebar: the title, the text and the cards.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
