/**
 * Two-step setup shown when the block is not configured yet:
 * choose a product source, then choose a layout. The preview follows.
 */
import { Button, Placeholder } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { chevronLeft, Icon } from '@wordpress/icons';

import LayoutGallery from '../../../editor/LayoutGallery';
import QuickStartSteps from '../../../editor/QuickStartSteps';
import SourceCard from '../../../editor/SourceCard';
import useSourceCounts from '../../../editor/use-source-counts';
import {
	getSourceAttributes,
	getSourceCountLabel,
	isSourceReady,
	SOURCES,
	SOURCES_WITH_SELECTION,
} from '../sources';
import productGridIcon from '../icon';
import SourceSelection from './SourceSelection';

export default function QuickStart( {
	attributes,
	setAttributes,
	layouts,
	activeLayoutName,
	renderThumbnail,
	onApplyLayout,
	onFinish,
} ) {
	const [ step, setStep ] = useState( 'source' );
	const [ pendingSource, setPendingSource ] = useState( null );
	const counts = useSourceCounts();

	const confirmSource = ( source ) => {
		setAttributes( getSourceAttributes( source, attributes ) );
		setPendingSource( null );
		setStep( 'layout' );
	};

	const chooseSource = ( source ) => {
		if ( SOURCES_WITH_SELECTION.includes( source ) ) {
			setPendingSource( source );
			return;
		}

		confirmSource( source );
	};

	const placeholderProps = {
		className: 'wpdefcs-quick-start',
		icon: productGridIcon,
		label: __( 'Product Grid', 'definitivo-commerce-studio' ),
	};

	if ( 'layout' === step ) {
		return (
			<Placeholder { ...placeholderProps }>
				<QuickStartSteps current={ 2 } />
				<p className="wpdefcs-quick-start__question">
					{ __(
						'Choose a layout. You can change it at any time.',
						'definitivo-commerce-studio'
					) }
				</p>
				<LayoutGallery
					layouts={ layouts }
					activeLayoutName={ activeLayoutName }
					isModified={ false }
					renderThumbnail={ renderThumbnail }
					onSelect={ ( layout ) => {
						onApplyLayout( layout );
						onFinish();
					} }
				/>
				<div className="wpdefcs-quick-start__footer">
					<Button
						variant="tertiary"
						icon={ chevronLeft }
						onClick={ () => setStep( 'source' ) }
					>
						{ __( 'Back', 'definitivo-commerce-studio' ) }
					</Button>
					<Button variant="link" onClick={ onFinish }>
						{ __(
							'Keep the default layout',
							'definitivo-commerce-studio'
						) }
					</Button>
				</div>
			</Placeholder>
		);
	}

	const pending = SOURCES.find(
		( source ) => source.value === pendingSource
	);

	return (
		<Placeholder { ...placeholderProps }>
			<QuickStartSteps current={ 1 } />
			{ pending ? (
				<div className="wpdefcs-quick-start__selection">
					<div className="wpdefcs-quick-start__selection-header">
						<span className="wpdefcs-quick-start__source-icon">
							<Icon icon={ pending.icon } />
						</span>
						<span>
							<span className="wpdefcs-quick-start__source-label">
								{ pending.label }
							</span>
							<span className="wpdefcs-quick-start__source-description">
								{ pending.description }
							</span>
						</span>
					</div>
					<SourceSelection
						source={ pendingSource }
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
					<div className="wpdefcs-quick-start__footer">
						<Button
							variant="tertiary"
							icon={ chevronLeft }
							onClick={ () => setPendingSource( null ) }
						>
							{ __( 'Back', 'definitivo-commerce-studio' ) }
						</Button>
						<Button
							variant="primary"
							disabled={
								! isSourceReady( pendingSource, attributes )
							}
							accessibleWhenDisabled
							onClick={ () => confirmSource( pendingSource ) }
						>
							{ __( 'Continue', 'definitivo-commerce-studio' ) }
						</Button>
					</div>
				</div>
			) : (
				<>
					<p className="wpdefcs-quick-start__question">
						{ __(
							'Where should the products come from?',
							'definitivo-commerce-studio'
						) }
					</p>
					<ul className="wpdefcs-quick-start__sources">
						{ SOURCES.map( ( source ) => (
							<li key={ source.value }>
								<SourceCard
									source={ source }
									count={ counts?.[ source.value ] }
									countLabel={
										'number' ===
										typeof counts?.[ source.value ]
											? getSourceCountLabel(
													source.value,
													counts[ source.value ]
												)
											: undefined
									}
									onClick={ () =>
										chooseSource( source.value )
									}
								/>
							</li>
						) ) }
					</ul>
				</>
			) }
		</Placeholder>
	);
}
