import { __ } from '@wordpress/i18n';

/**
 * What the canvas shows while the About block has nothing written: a drawing
 * of the layout, with the place of each element (the label, the title, the
 * text, the highlights, the card, the buttons and the photo), and a line that
 * says where the content is written. The drawing is decoration: only the line
 * is read out.
 *
 * @return {Object} The placeholder.
 */
export default function EmptyPreview() {
	const base = 'wpdefcs-about-empty';

	return (
		<div className={ base }>
			<div className={ `${ base }__content` } aria-hidden="true">
				<span className={ `${ base }__label` } />
				<span className={ `${ base }__title` } />
				<span
					className={ `${ base }__title ${ base }__title--short` }
				/>
				<span className={ `${ base }__line` } />
				<span className={ `${ base }__line` } />
				<span className={ `${ base }__line ${ base }__line--short` } />
				<div className={ `${ base }__features` }>
					{ [ 0, 1, 2 ].map( ( item ) => (
						<span className={ `${ base }__feature` } key={ item }>
							<span className={ `${ base }__dot` } />
							<span className={ `${ base }__words` }>
								<span />
								<span />
							</span>
						</span>
					) ) }
				</div>
				<span className={ `${ base }__card` }>
					<span className={ `${ base }__card-icon` } />
					<span className={ `${ base }__card-text` } />
				</span>
				<div className={ `${ base }__buttons` }>
					<span className={ `${ base }__button` } />
					<span
						className={ `${ base }__button ${ base }__button--outline` }
					/>
				</div>
			</div>
			<div className={ `${ base }__photo` } aria-hidden="true">
				<svg
					xmlns="http://www.w3.org/2000/svg"
					viewBox="0 0 24 24"
					width="56"
					height="56"
					fill="none"
					stroke="currentColor"
					strokeWidth="1.25"
					strokeLinecap="round"
					strokeLinejoin="round"
					focusable="false"
				>
					<rect x="3" y="3" width="18" height="18" rx="3" />
					<circle cx="9" cy="9" r="2" />
					<path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" />
				</svg>
			</div>
			<p className={ `${ base }__hint` }>
				<strong>
					{ __( 'About the Product', 'definitivo-commerce-studio' ) }
				</strong>
				{ __(
					'Write the content in the settings sidebar: the title, the text, the highlights, the buttons and the photo.',
					'definitivo-commerce-studio'
				) }
			</p>
		</div>
	);
}
