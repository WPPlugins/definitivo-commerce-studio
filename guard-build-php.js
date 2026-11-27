/**
 * Keeps the PHP files of the build from being opened directly.
 *
 * `wp-scripts build` writes PHP files that only return data: the manifest of
 * the blocks (build/blocks-manifest.php) and, for each script, the list of
 * what it needs (*.asset.php). As every PHP file of the plugin, they leave
 * when it is not WordPress that loads them: this adds that line right after
 * the opening tag of each. Run by `npm run build`.
 */
const fs = require( 'fs' );
const path = require( 'path' );

const GUARD =
	"if ( ! defined( 'ABSPATH' ) ) {\n\texit; // Exit if accessed directly.\n}\n";

/**
 * @param {string} folder A folder.
 * @return {string[]} The PHP files in it, at any depth.
 */
function findPhpFiles( folder ) {
	return fs
		.readdirSync( folder, { withFileTypes: true } )
		.flatMap( ( entry ) => {
			const file = path.join( folder, entry.name );

			if ( entry.isDirectory() ) {
				return findPhpFiles( file );
			}

			return entry.name.endsWith( '.php' ) ? [ file ] : [];
		} );
}

findPhpFiles( path.join( __dirname, 'build' ) ).forEach( ( file ) => {
	const source = fs.readFileSync( file, 'utf8' );

	if ( source.includes( "defined( 'ABSPATH' )" ) ) {
		return;
	}

	// The opening tag, and the line break or the space that follows it.
	const opening = source.match( /^<\?php\s/ );

	if ( ! opening ) {
		throw new Error( `${ file } does not start as expected.` );
	}

	fs.writeFileSync(
		file,
		'<?php\n' + GUARD + source.slice( opening[ 0 ].length )
	);
} );
