/**
 * Which Product Heroes of a post load their image first (decision 0014).
 *
 * The server gives the high priority to the first Hero drawn in the page when
 * the block is on "Automatic", and to every one on "Yes". The editor reads the
 * blocks of the post in the same order to say what each will get.
 */
import { store as blockEditorStore } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';

import metadata from './block.json';
import { canAsk } from './store';

/**
 * The Heroes of a list of blocks, in document order, inside groups too. One with
 * no product does not show on the site, so it is not counted.
 *
 * @param {Object[]} blocks Blocks of the editor.
 * @return {{clientId: string, topOfPage: string}[]} The Heroes.
 */
export function listHeroes( blocks = [] ) {
	return blocks.flatMap( ( block ) => [
		...( metadata.name === block.name &&
		canAsk(
			block.attributes?.productId,
			block.attributes?.productSource,
			block.attributes?.autoCriterion
		)
			? [
					{
						clientId: block.clientId,
						topOfPage: block.attributes?.topOfPage ?? 'auto',
					},
				]
			: [] ),
		...listHeroes( block.innerBlocks ),
	] );
}

/**
 * What one Hero gets, and how many of the post get the high priority.
 *
 * @param {{clientId: string, topOfPage: string}[]} heroes   The Heroes of the post, in order.
 * @param {string}                                  clientId The Hero to describe.
 * @return {{first: boolean, priority: boolean, count: number}} Whether it is the first Hero,
 *                                                              whether its image gets the high priority, and how many images of
 *                                                              the post do.
 */
export function describeTopOfPage( heroes, clientId ) {
	const hasPriority = ( hero, index ) =>
		'yes' === hero.topOfPage ||
		( 'auto' === hero.topOfPage && 0 === index );
	const index = heroes.findIndex( ( hero ) => hero.clientId === clientId );

	return {
		first: 0 === index,
		priority: index >= 0 && hasPriority( heroes[ index ], index ),
		count: heroes.filter( hasPriority ).length,
	};
}

/**
 * @param {string} clientId The Hero to describe.
 * @return {{first: boolean, priority: boolean, count: number}} See describeTopOfPage().
 */
export default function useTopOfPage( clientId ) {
	const blocks = useSelect(
		( select ) => select( blockEditorStore ).getBlocks(),
		[]
	);

	return describeTopOfPage( listHeroes( blocks ), clientId );
}
