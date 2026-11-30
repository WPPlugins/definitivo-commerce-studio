/**
 * The step a template of the store asks before it is used: whether it is for
 * every product or for one alone, with what it replaces said before anything
 * is saved. After it is saved, where to change it and where to see it.
 */
import { Button, Notice, RadioControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

import ProductChoice from './ProductChoice';
import { getSettings } from './patterns';
import {
	canBeForOneProduct,
	getProduct,
	getTemplate,
	getTemplateSlug,
	saveTemplate,
} from './templates';

/**
 * @param {Object}     props
 * @param {Object}     props.page   The template of the library.
 * @param {Object}     props.thumb  Its small preview.
 * @param {() => void} props.onBack Goes back to the template.
 * @return {Object} The step.
 */
export default function TemplateStep( { page, thumb, onBack } ) {
	const { templates } = getSettings();
	const [ scope, setScope ] = useState( 'all' );
	const [ productId, setProductId ] = useState( 0 );
	// The template every product uses now: undefined while it is looked for.
	const [ current, setCurrent ] = useState( undefined );
	const [ isBusy, setIsBusy ] = useState( false );
	const [ error, setError ] = useState( '' );
	// What was saved: the template and, for one product, the product.
	const [ saved, setSaved ] = useState( null );
	const forOne = 'one' === scope;

	useEffect( () => {
		let isCurrent = true;

		getTemplate( templates.theme, page.templateType ).then( ( found ) => {
			if ( isCurrent ) {
				setCurrent( found );
			}
		} );

		return () => {
			isCurrent = false;
		};
	}, [ templates.theme, page.templateType ] );

	const use = async () => {
		setIsBusy( true );
		setError( '' );

		try {
			const product = forOne ? await getProduct( productId ) : null;
			const template = await saveTemplate( {
				theme: templates.theme,
				slug: getTemplateSlug( page, product?.slug ),
				title: product
					? sprintf(
							/* translators: %s: name of a product. */
							__( 'Product: %s', 'definitivo-commerce-studio' ),
							product.title
						)
					: page.title,
				content: page.content,
			} );

			setSaved( { template, product } );
		} catch ( failure ) {
			setError(
				failure?.message ||
					__(
						'The template could not be saved. Please try again.',
						'definitivo-commerce-studio'
					)
			);
		}

		setIsBusy( false );
	};

	let body;

	if ( saved ) {
		body = (
			<>
				<p className="wpdefcs-library__eyebrow">
					{ __( 'Done', 'definitivo-commerce-studio' ) }
				</p>
				<h2 className="wpdefcs-library__title">
					{ saved.product
						? sprintf(
								/* translators: %s: name of a product. */
								__(
									'The page of %s uses this template now.',
									'definitivo-commerce-studio'
								),
								saved.product.title
							)
						: __(
								'Every product of the store uses this template now.',
								'definitivo-commerce-studio'
							) }
				</h2>
				<p className="wpdefcs-library__description">
					{ __(
						'It is a template of your site: change it in the editor of the site, in Appearance. The same editor restores the template of the theme.',
						'definitivo-commerce-studio'
					) }
				</p>
				<div className="wpdefcs-library__actions">
					<Button
						variant="primary"
						href={ templates.editUrl.replace(
							'%s',
							encodeURIComponent(
								`/wp_template/${ saved.template.id }`
							)
						) }
					>
						{ __(
							'Open it in the editor of the site',
							'definitivo-commerce-studio'
						) }
					</Button>
					{ saved.product?.link && (
						<Button
							variant="secondary"
							href={ saved.product.link }
							target="_blank"
							rel="noopener noreferrer"
						>
							{ __(
								'See the page of the product ↗',
								'definitivo-commerce-studio'
							) }
						</Button>
					) }
				</div>
			</>
		);
	} else if ( ! templates.isOn || ! templates.canEdit ) {
		body = (
			<>
				<h2 className="wpdefcs-library__title">
					{ __(
						'This template cannot be used here',
						'definitivo-commerce-studio'
					) }
				</h2>
				<p className="wpdefcs-library__description">
					{ ! templates.isOn
						? __(
								'The theme of this site has no templates made of blocks. A template of the store needs a block theme, which has the editor of the site in Appearance.',
								'definitivo-commerce-studio'
							)
						: __(
								'Only who may change the templates of the site can use it. Ask an administrator.',
								'definitivo-commerce-studio'
							) }
				</p>
			</>
		);
	} else {
		body = (
			<>
				<p className="wpdefcs-library__eyebrow">
					{ __( 'One more step', 'definitivo-commerce-studio' ) }
				</p>
				<h2 className="wpdefcs-library__title">
					{ __(
						'Which products is this template for?',
						'definitivo-commerce-studio'
					) }
				</h2>
				{ canBeForOneProduct( page ) && (
					<RadioControl
						className="wpdefcs-library__choice"
						label={ __(
							'Products that use the template',
							'definitivo-commerce-studio'
						) }
						hideLabelFromVision
						selected={ scope }
						options={ [
							{
								value: 'all',
								label: __(
									'Every product of the store',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'one',
								label: __(
									'One product only',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ setScope }
					/>
				) }
				{ forOne && (
					<ProductChoice
						productId={ productId }
						onChange={ setProductId }
					/>
				) }
				{ ! forOne && 'custom' === current?.source && (
					<Notice status="warning" isDismissible={ false }>
						{ __(
							'The page of the products of this site was changed in the editor of the site. Using this template replaces what was changed.',
							'definitivo-commerce-studio'
						) }
					</Notice>
				) }
				<p className="wpdefcs-library__description">
					{ forOne
						? __(
								'Only the page of this product changes; the other products keep the page they have. If this product already has a template of its own, it is replaced.',
								'definitivo-commerce-studio'
							)
						: __(
								'The page of every product of the store changes at once. The template of the theme can be restored in the editor of the site, in Appearance.',
								'definitivo-commerce-studio'
							) }
				</p>
				{ error && (
					<Notice status="error" isDismissible={ false }>
						{ error }
					</Notice>
				) }
				<div className="wpdefcs-library__actions">
					<Button
						variant="primary"
						isBusy={ isBusy }
						disabled={
							isBusy ||
							undefined === current ||
							( forOne && ! productId )
						}
						onClick={ use }
					>
						{ forOne
							? __(
									'Use it for this product',
									'definitivo-commerce-studio'
								)
							: __(
									'Use it for every product',
									'definitivo-commerce-studio'
								) }
					</Button>
				</div>
			</>
		);
	}

	return (
		<div className="wpdefcs-library__step">
			<div className="wpdefcs-library__step-card">
				<div className="wpdefcs-library__step-page" aria-hidden="true">
					<span className="wpdefcs-library__thumb">{ thumb }</span>
					<span className="wpdefcs-library__step-name">
						{ page.title }
					</span>
				</div>
				<div className="wpdefcs-library__step-box">
					<Button
						className="wpdefcs-library__back"
						variant="tertiary"
						onClick={ onBack }
					>
						{ sprintf(
							/* translators: %s: title of a template. */
							__( '← Back to %s', 'definitivo-commerce-studio' ),
							page.title
						) }
					</Button>
					{ body }
				</div>
			</div>
		</div>
	);
}
