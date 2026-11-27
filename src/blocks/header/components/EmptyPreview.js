import { __ } from '@wordpress/i18n';

/**
 * What the editor shows in the place of a block with nothing written: a
 * drawing of the bar (the brand, the links and the button), in soft shapes,
 * and one line that says where the content is written.
 *
 * @return {Object} The drawing.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-header-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__bar` } aria-hidden="true">
				<span className={ `${ base }__brand` } />
				<span className={ `${ base }__links` }>
					<span />
					<span />
					<span />
				</span>
				<span className={ `${ base }__button` } />
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'Page Header', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the brand, the links and the button in the settings sidebar.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
