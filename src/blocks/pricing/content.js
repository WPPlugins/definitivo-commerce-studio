/**
 * What the Pricing Table block has to show, read from its attributes.
 */

// The most plans a block shows (Pricing::MAX_PLANS on the server).
export const MAX_PLANS = 4;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether a plan has anything to draw: its name, its price, what the price is
 * for, its text, its list or its button (which needs a text and an address).
 * The server leaves out a plan that has none.
 *
 * @param {Object} plan A plan.
 * @return {boolean} True when it would be drawn.
 */
export function hasPlanContent( plan ) {
	return (
		has( plan?.name ) ||
		has( plan?.price ) ||
		has( plan?.period ) ||
		has( plan?.text ) ||
		has( plan?.features ) ||
		( has( plan?.button?.text ) && has( plan?.button?.url ) )
	);
}

/**
 * Whether the block has anything to draw: a text of its heading, or a plan.
 * The server draws nothing for a block that has none, and the editor then
 * shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, plans } = attributes;

	return (
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( plans ?? [] ).some( hasPlanContent )
	);
}

/**
 * A plan as the block keeps it, with every field it has.
 *
 * @param {Object} plan What is known of the plan.
 * @return {Object} The plan.
 */
export function toPlan( plan = {} ) {
	return {
		// Whether it is the plan drawn over the dark color.
		featured: false,
		badge: '',
		name: '',
		price: '',
		// What the price is for ("per month"), beside it; it may have two lines.
		period: '',
		text: '',
		// What the plan has, one line each; a line that starts with a hyphen
		// is something it does not have.
		features: '',
		note: '',
		...plan,
		button: {
			text: '',
			url: '',
			icon: '',
			opensInNewTab: false,
			...( plan.button ?? {} ),
		},
	};
}
