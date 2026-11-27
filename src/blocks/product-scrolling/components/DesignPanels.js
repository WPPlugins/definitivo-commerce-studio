/**
 * Design panels for the Styles tab, one per element of the block: everything
 * about the price, for example, sits in the Price panel.
 */
import AccentPanel from '../../../editor/AccentPanel';
import BackdropPanel from '../../../editor/BackdropPanel';
import ListHeaderStylePanel from '../../../editor/ListHeaderStylePanel';
import SchemePanel from '../../../editor/SchemePanel';
import { useDesignControls } from '../../../editor/design-controls';
import WidthPanel from '../../../editor/WidthPanel';
import ButtonPanel from './panels/ButtonPanel';
import CardPanel from './panels/CardPanel';
import {
	DescriptionPanel,
	ImagePanel,
	PricePanel,
	RatingPanel,
	SaleBadgePanel,
	StockBadgePanel,
	TitlePanel,
} from './panels/ElementPanels';
import LayoutPanel from './panels/LayoutPanel';
import { ArrowsPanel, IndicatorsPanel } from './panels/SignalsPanel';

export default function DesignPanels( {
	attributes,
	setAttributes,
	activeLayout,
	isModified,
	device,
	onDevice,
	onChooseLayout,
	onRestoreLayout,
} ) {
	const controls = useDesignControls( attributes, setAttributes );
	const props = { attributes, setAttributes, controls };

	return (
		<>
			<SchemePanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<WidthPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<AccentPanel { ...props } />
			<BackdropPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<LayoutPanel
				{ ...props }
				activeLayout={ activeLayout }
				isModified={ isModified }
				device={ device }
				onDevice={ onDevice }
				onChooseLayout={ onChooseLayout }
				onRestoreLayout={ onRestoreLayout }
			/>
			<ListHeaderStylePanel { ...props } />
			<CardPanel { ...props } />
			<ImagePanel { ...props } />
			<TitlePanel { ...props } />
			<DescriptionPanel { ...props } />
			<PricePanel { ...props } />
			<RatingPanel { ...props } />
			<SaleBadgePanel { ...props } />
			<StockBadgePanel { ...props } />
			<ButtonPanel { ...props } />
			<ArrowsPanel { ...props } device={ device } onDevice={ onDevice } />
			<IndicatorsPanel { ...props } />
		</>
	);
}
