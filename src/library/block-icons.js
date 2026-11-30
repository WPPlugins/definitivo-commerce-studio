/**
 * The drawing of each block of the plugin, by the name of the block: the one
 * the inserter of the editor shows, read from the folder of each block.
 */
const drawings = require.context(
	'../blocks',
	true,
	/^\.\/[a-z-]+\/icon\.js$/
);

const icons = {};

drawings.keys().forEach( ( path ) => {
	icons[ `wpdefcs/${ path.split( '/' )[ 1 ] }` ] = drawings( path ).default;
} );

/**
 * @param {string} name Name of a block, such as "wpdefcs/about".
 * @return {Object|null} Its drawing: an SVG element; nothing for a block
 * without one.
 */
export function getBlockIcon( name ) {
	return icons[ name ] ?? null;
}
