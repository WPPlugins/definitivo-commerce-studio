/**
 * A pattern of the templates server put in a page by the inserter: the blocks
 * that take a picture by its ID come with a number that stands for the
 * picture. This brings each picture to the media library and gives the block
 * the ID of the copy, so the photo shows without the page being saved.
 *
 * @param {Object} wp       The scripts of WordPress.
 * @param {Object} settings The route that brings the pictures, and where the
 *                          numbers that stand for them start.
 */
( function ( wp, settings ) {
	if ( ! wp || ! wp.data || ! wp.apiFetch || ! settings ) {
		return;
	}

	const STORE = 'core/block-editor';
	const KEY = /^(?:id|imageId|[A-Za-z]+ImageId)$/;
	const BATCH = 10;
	const asked = new Set();
	const copies = new Map();
	let busy = false;

	// A number that stands for a picture: 13 digits, from the base on.
	function isStandIn( value ) {
		return (
			Number.isInteger( value ) &&
			value >= settings.base &&
			value < settings.base + 4294967296
		);
	}

	// Every number that stands for a picture in the attributes of a block.
	function collect( value, key, found ) {
		if ( Array.isArray( value ) ) {
			value.forEach( ( item ) => collect( item, '', found ) );
		} else if ( value && typeof value === 'object' ) {
			Object.keys( value ).forEach( ( name ) =>
				collect( value[ name ], name, found )
			);
		} else if ( KEY.test( key ) && isStandIn( value ) ) {
			found.add( value );
		}
	}

	// The same attributes with the copies in the place of the numbers.
	function swap( value, key ) {
		if ( Array.isArray( value ) ) {
			return value.map( ( item ) => swap( item, '' ) );
		}

		if ( value && typeof value === 'object' ) {
			const next = {};

			Object.keys( value ).forEach( ( name ) => {
				next[ name ] = swap( value[ name ], name );
			} );

			return next;
		}

		return KEY.test( key ) && copies.has( value )
			? copies.get( value )
			: value;
	}

	// The blocks of Definitivo Commerce Studio of the page, at any depth.
	function getBlocks( blocks, list ) {
		blocks.forEach( ( block ) => {
			if ( String( block.name ).startsWith( 'wpdefcs/' ) ) {
				list.push( block );
			}

			getBlocks( block.innerBlocks || [], list );
		} );

		return list;
	}

	function apply( blocks ) {
		const { updateBlockAttributes } = wp.data.dispatch( STORE );

		blocks.forEach( ( block ) => {
			const found = new Set();

			collect( block.attributes, '', found );

			if ( [ ...found ].some( ( id ) => copies.has( id ) ) ) {
				updateBlockAttributes(
					block.clientId,
					swap( block.attributes, '' )
				);
			}
		} );
	}

	function look() {
		if ( busy ) {
			return;
		}

		const blocks = getBlocks( wp.data.select( STORE ).getBlocks(), [] );
		const found = new Set();

		blocks.forEach( ( block ) => collect( block.attributes, '', found ) );

		if ( ! found.size ) {
			return;
		}

		const fresh = [ ...found ].filter( ( id ) => ! asked.has( id ) );

		if ( ! fresh.length ) {
			// Pictures already brought, in a pattern put a second time.
			if ( [ ...found ].some( ( id ) => copies.has( id ) ) ) {
				busy = true;
				apply( blocks );
				busy = false;
			}

			return;
		}

		fresh.forEach( ( id ) => asked.add( id ) );
		busy = true;

		// A few pictures at a time: each request is short, and a pattern with
		// many pictures is not refused for having too many.
		const batches = [];

		for ( let index = 0; index < fresh.length; index += BATCH ) {
			batches.push( fresh.slice( index, index + BATCH ) );
		}

		batches
			.reduce(
				( before, ids ) =>
					before.then( () =>
						wp
							.apiFetch( {
								path: settings.path,
								method: 'POST',
								data: { ids },
							} )
							.then( ( answer ) => {
								Object.keys(
									( answer && answer.copies ) || {}
								).forEach( ( id ) =>
									copies.set(
										Number( id ),
										answer.copies[ id ]
									)
								);
								apply(
									getBlocks(
										wp.data.select( STORE ).getBlocks(),
										[]
									)
								);
							} )
							.catch( () => {
								// The page keeps the place of these photos:
								// saving it tries again.
							} )
					),
				Promise.resolve()
			)
			.finally( () => {
				busy = false;
			} );
	}

	wp.data.subscribe( look, STORE );
} )( window.wp, window.wpdefcsTemplatePictures );
