import { Button, PanelBody, TextControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { arrowDown, arrowUp, plus, trash } from '@wordpress/icons';

import IconPicker from '../../../editor/IconPicker';
import ProductSourceField, {
	hasProductSource,
} from '../../../editor/ProductSourceField';
import { getItems, MAX_ITEMS } from '../content';

const FIELDS = 'wpdefcs-marquee-fields';

/**
 * The Settings tab of the Text Marquee block: the phrases, each with what
 * moves it up or down and takes it out, and the mark between two of them.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function ContentPanels( { attributes, setAttributes } ) {
	const fromProduct = hasProductSource( attributes );
	// With a product the phrases are the ones of the product, not these.
	const items = fromProduct ? [] : getItems( attributes );
	const setItems = ( next ) => setAttributes( { items: next } );
	const move = ( from, to ) => {
		const next = [ ...items ];

		next.splice( to, 0, next.splice( from, 1 )[ 0 ] );
		setItems( next );
	};

	return (
		<>
			<PanelBody
				title={ __( 'Phrases', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<ProductSourceField
						attributes={ attributes }
						setAttributes={ setAttributes }
						label={ __(
							'Where the phrases come from',
							'definitivo-commerce-studio'
						) }
						noneLabel={ __(
							'Phrases I write',
							'definitivo-commerce-studio'
						) }
						productLabel={ __(
							'The highlights of a product I choose',
							'definitivo-commerce-studio'
						) }
						pageLabel={ __(
							'The highlights of the product of the page',
							'definitivo-commerce-studio'
						) }
					/>
					{ fromProduct && (
						<p className="wpdefcs-panel-help">
							{ __(
								'The band shows the titles of the highlights written in the Commerce Studio tab of the product, in the store.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
					{ items.map( ( item, index ) => {
						// translators: %d: position of the phrase in the band.
						const label = sprintf(
							/* translators: %d: position of the phrase in the band. */
							__( 'Phrase %d', 'definitivo-commerce-studio' ),
							index + 1
						);

						return (
							<div
								key={ index }
								className="wpdefcs-marquee-item"
								role="group"
								aria-label={ label }
							>
								<TextControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									label={ label }
									value={ item }
									onChange={ ( text ) =>
										setItems(
											items.map( ( other, at ) =>
												at === index ? text : other
											)
										)
									}
								/>
								<div className="wpdefcs-marquee-actions">
									<Button
										size="small"
										icon={ arrowUp }
										label={ __(
											'Move up',
											'definitivo-commerce-studio'
										) }
										disabled={ 0 === index }
										accessibleWhenDisabled
										onClick={ () =>
											move( index, index - 1 )
										}
									/>
									<Button
										size="small"
										icon={ arrowDown }
										label={ __(
											'Move down',
											'definitivo-commerce-studio'
										) }
										disabled={ index === items.length - 1 }
										accessibleWhenDisabled
										onClick={ () =>
											move( index, index + 1 )
										}
									/>
									<Button
										size="small"
										icon={ trash }
										isDestructive
										label={ __(
											'Remove',
											'definitivo-commerce-studio'
										) }
										onClick={ () =>
											setItems(
												items.filter(
													( other, at ) =>
														at !== index
												)
											)
										}
									/>
								</div>
							</div>
						);
					} ) }
					{ ! fromProduct && items.length < MAX_ITEMS && (
						<Button
							variant="secondary"
							icon={ plus }
							onClick={ () => setItems( [ ...items, '' ] ) }
						>
							{ __(
								'Add a phrase',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</PanelBody>
			<PanelBody
				title={ __(
					'Mark between phrases',
					'definitivo-commerce-studio'
				) }
				initialOpen={ false }
			>
				<IconPicker
					label={ __( 'Icon', 'definitivo-commerce-studio' ) }
					value={ attributes.icon }
					onChange={ ( icon ) => setAttributes( { icon } ) }
				/>
				<p className="wpdefcs-panel-help">
					{ __(
						'With no icon, the mark is a dot.',
						'definitivo-commerce-studio'
					) }
				</p>
			</PanelBody>
		</>
	);
}
