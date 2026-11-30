/**
 * The content a Product Specs block is born with, in the language of the
 * editor: a heading, a row of sizes and six specifications, each a sample
 * that says what to write in its place.
 */
import { __ } from '@wordpress/i18n';

/**
 * @return {Object} Attributes of the content, filled.
 */
export function getExampleContent() {
	const row = ( name, value ) => ( { name, value } );

	return {
		label: {
			show: true,
			icon: '',
			text: __( 'Technical sheet', 'definitivo-commerce-studio' ),
		},
		heading: {
			text: __(
				'Everything you need to know.',
				'definitivo-commerce-studio'
			),
			highlight: '',
			level: 2,
		},
		description: __(
			'Say in one or two lines what helps a buyer choose: the fit, the size to ask for, how it is used.',
			'definitivo-commerce-studio'
		),
		chips: [ 'XS', 'S', 'M', 'L', 'XL' ],
		rows: [
			row(
				__( 'Material', 'definitivo-commerce-studio' ),
				__( 'What it is made of', 'definitivo-commerce-studio' )
			),
			row(
				__( 'Weight', 'definitivo-commerce-studio' ),
				__( 'How much it weighs', 'definitivo-commerce-studio' )
			),
			row(
				__( 'Fit', 'definitivo-commerce-studio' ),
				__( 'How it fits', 'definitivo-commerce-studio' )
			),
			row(
				__( 'Sizes', 'definitivo-commerce-studio' ),
				__( 'The sizes it comes in', 'definitivo-commerce-studio' )
			),
			row(
				__( 'Color', 'definitivo-commerce-studio' ),
				__( 'The name of the color', 'definitivo-commerce-studio' )
			),
			row(
				__( 'Care', 'definitivo-commerce-studio' ),
				__( 'How to wash and keep it', 'definitivo-commerce-studio' )
			),
		],
	};
}
