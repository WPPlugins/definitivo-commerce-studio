/**
 * The build of the plugin: the one of @wordpress/scripts, plus the stylesheets of
 * the Product Hero that are not imported by a script (HERO-002, F2.0).
 *
 * The Hero draws its CSS in sheets: the base (style-index.css, imported by the
 * editor script) and one for each layout, so that a page loads only the ones its
 * Heroes use. They are entries of their own, made of a .scss file; the script a
 * style-only entry leaves is dropped.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const HERO = 'blocks/product-hero';
const SHEETS = [
	'layout-split',
	'layout-spotlight',
	'layout-immersive',
	// The quick buy dialog, which a page loads only for a button that opens it.
	'quick-buy',
];

/**
 * @return {Object<string,string>} The entries of the sheets, by output name.
 */
function getSheetEntries() {
	return Object.fromEntries(
		SHEETS.map( ( name ) => [
			`${ HERO }/${ name }`,
			path.resolve( __dirname, `src/${ HERO }/${ name }.scss` ),
		] )
	);
}

/**
 * Takes out of the output the script and the asset file that an entry made of a
 * stylesheet alone leaves behind.
 */
class DropStyleOnlyScripts {
	apply( compiler ) {
		const { Compilation } = compiler.webpack;
		const names = SHEETS.flatMap( ( name ) => [
			`${ HERO }/${ name }.js`,
			`${ HERO }/${ name }.js.map`,
			`${ HERO }/${ name }.asset.php`,
		] );

		compiler.hooks.thisCompilation.tap(
			'DropStyleOnlyScripts',
			( compilation ) => {
				compilation.hooks.processAssets.tap(
					{
						name: 'DropStyleOnlyScripts',
						stage: Compilation.PROCESS_ASSETS_STAGE_REPORT,
					},
					() => {
						names.forEach( ( name ) => {
							if ( compilation.getAsset( name ) ) {
								compilation.deleteAsset( name );
							}
						} );
					}
				);
			}
		);
	}
}

/**
 * Writes every character of a stylesheet that is not ASCII as a CSS escape
 * ("\201C " for a quotation mark). The minifier turns the escapes of the
 * sources into the characters themselves and the sheets declare no encoding,
 * so a page that reads one as anything but UTF-8 would draw other characters
 * in the place of a quotation mark or of a star. An ASCII sheet is read the
 * same by all.
 */
class AsciiStylesheets {
	apply( compiler ) {
		const { Compilation, sources } = compiler.webpack;

		compiler.hooks.thisCompilation.tap(
			'AsciiStylesheets',
			( compilation ) => {
				compilation.hooks.processAssets.tap(
					{
						name: 'AsciiStylesheets',
						stage: Compilation.PROCESS_ASSETS_STAGE_REPORT,
					},
					() => {
						compilation
							.getAssets()
							.filter( ( { name } ) => name.endsWith( '.css' ) )
							.forEach( ( { name, source } ) => {
								const css = source.source().toString();
								const ascii = css.replace(
									/[^\x00-\x7f]/gu,
									( character ) =>
										'\\' +
										character
											.codePointAt( 0 )
											.toString( 16 ) +
										' '
								);

								if ( ascii !== css ) {
									compilation.updateAsset(
										name,
										new sources.RawSource( ascii )
									);
								}
							} );
					}
				);
			}
		);
	}
}

/**
 * @param {Object} config A configuration of @wordpress/scripts.
 * @return {Object} The same, with the sheets of the Hero in its entries.
 */
function withSheets( config ) {
	const entry = config.entry;

	return {
		...config,
		entry: async () => ( {
			...( 'function' === typeof entry ? await entry() : entry ),
			...getSheetEntries(),
			// The library of landing pages, which is of no block: the window
			// of the editor and the screen of the dashboard.
			'library/index': path.resolve( __dirname, 'src/library/index.js' ),
			// Not "admin": `wp i18n make-json` reads "admin.js" as a ".min.js"
			// file and names its translations for "a.js", which WordPress never asks for.
			'library/screen': path.resolve( __dirname, 'src/library/screen.js' ),
			// The tab of the plugin in the data of a product, in the dashboard.
			'product-content/index': path.resolve(
				__dirname,
				'src/product-content/index.js'
			),
		} ),
		plugins: [
			...( config.plugins ?? [] ),
			new DropStyleOnlyScripts(),
			new AsciiStylesheets(),
		],
	};
}

/**
 * Empties build/ when a build starts (and once: a watch does it at its first
 * run only). With the modules the default does not clean, because each of the two
 * compilations would take the other's output, so a piece that changed its name
 * would stay behind and a page could name an old one. It is a hook of the
 * compiler, not a line of this file, so that whatever only reads the file (a
 * resolver of imports of the editor or of the lint) never empties the folder.
 * The folders of fonts and images are kept, as the default keeps them, and
 * the one of the pictures of the patterns, whose source (src/patterns/) does
 * not go in the ZIP: there they are in build/patterns/ only.
 */
class CleanBuild {
	/**
	 * @param {string} folder The folder to empty.
	 */
	constructor( folder ) {
		this.folder = folder;
		this.done = false;
	}

	apply( compiler ) {
		const clean = () => {
			if ( this.done || ! fs.existsSync( this.folder ) ) {
				return;
			}

			this.done = true;
			fs.readdirSync( this.folder )
				.filter( ( name ) => ! /^(fonts|images|patterns)$/.test( name ) )
				.forEach( ( name ) =>
					fs.rmSync( path.join( this.folder, name ), {
						recursive: true,
						force: true,
					} )
				);
		};

		compiler.hooks.beforeRun.tap( 'CleanBuild', clean );
		compiler.hooks.watchRun.tap( 'CleanBuild', clean );
	}
}

/**
 * @param {Object} config The first configuration (the scripts).
 * @return {Object} The same, with the cleaning of build/ in its plugins.
 */
function withCleaning( config ) {
	return {
		...config,
		plugins: [
			...( config.plugins ?? [] ),
			new CleanBuild( path.resolve( __dirname, 'build' ) ),
		],
	};
}

/**
 * The pieces that load on demand are named by what they hold, so that a piece
 * that changes has another name (a cache never serves the old one) and one that
 * does not keeps its name. Only the visitor's modules have such pieces.
 *
 * @param {Object} config The configuration of the modules.
 * @return {Object} The same, with the name of the pieces.
 */
function withHashedPieces( config ) {
	return {
		...config,
		output: {
			...config.output,
			chunkFilename: '[name].[contenthash:8].js',
		},
	};
}

/**
 * What comes with the plugin as it is goes to build/, which is what a site
 * serves: the fonts (src/fonts/, with their licenses) to build/fonts/, and the
 * pictures of the patterns (src/patterns/) to build/patterns/.
 */
const COPIED = [ 'fonts', 'patterns' ];

class CopyFolders {
	apply( compiler ) {
		const { Compilation, sources } = compiler.webpack;

		compiler.hooks.thisCompilation.tap( 'CopyFolders', ( compilation ) => {
			compilation.hooks.processAssets.tap(
				{
					name: 'CopyFolders',
					stage: Compilation.PROCESS_ASSETS_STAGE_ADDITIONAL,
				},
				() => {
					COPIED.forEach( ( name ) => {
						const folder = path.resolve( __dirname, 'src', name );

						if ( ! fs.existsSync( folder ) ) {
							return;
						}

						compilation.contextDependencies.add( folder );

						// A file that is no longer in the folder (a picture
						// renamed, or taken away) does not stay in its copy,
						// which the cleaning of the build leaves alone.
						const built = path.resolve( __dirname, 'build', name );

						if ( fs.existsSync( built ) ) {
							const kept = new Set( fs.readdirSync( folder ) );

							fs.readdirSync( built ).forEach( ( item ) => {
								if ( ! kept.has( item ) ) {
									fs.rmSync( path.join( built, item ), {
										force: true,
									} );
								}
							} );
						}

						fs.readdirSync( folder ).forEach( ( item ) => {
							const file = path.join( folder, item );

							compilation.fileDependencies.add( file );
							compilation.emitAsset(
								`${ name }/${ item }`,
								new sources.RawSource( fs.readFileSync( file ) )
							);
						} );
					} );
				}
			);
		} );
	}
}

/**
 * @param {Object} config The configuration of the scripts.
 * @return {Object} The same, with the copy of the folders in its plugins.
 */
function withFonts( config ) {
	return {
		...config,
		plugins: [ ...( config.plugins ?? [] ), new CopyFolders() ],
	};
}

// With the experimental modules, the default is two configurations: the
// scripts, and the modules. The sheets and the fonts go with the scripts.
module.exports = Array.isArray( defaultConfig )
	? [
			withCleaning( withFonts( withSheets( defaultConfig[ 0 ] ) ) ),
			...defaultConfig.slice( 1 ).map( withHashedPieces ),
		]
	: withCleaning( withFonts( withSheets( defaultConfig ) ) );

// For the test of the hook.
Object.defineProperty( module.exports, 'CleanBuild', { value: CleanBuild } );
