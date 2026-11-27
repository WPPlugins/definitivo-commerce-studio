/**
 * The preview device of the editor, kept in step with the block's panels.
 */
import { useDispatch, useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';

export const DEVICES = [ 'Desktop', 'Tablet', 'Mobile' ];

/**
 * The device the editor previews, and a setter that changes it.
 *
 * Uses the editor's own device type, so the panels and the preview agree.
 * Where the editor offers none, it falls back to a local value.
 *
 * @return {[string, (device: string) => void]} Device ("Desktop", "Tablet" or
 * "Mobile") and its setter.
 */
export default function useDevice() {
	const [ local, setLocal ] = useState( 'Desktop' );

	const stored = useSelect( ( select ) => {
		const editor = select( 'core/editor' );

		return editor?.getDeviceType?.();
	}, [] );
	const editor = useDispatch( 'core/editor' );

	if ( stored && editor?.setDeviceType ) {
		return [
			DEVICES.includes( stored ) ? stored : 'Desktop',
			editor.setDeviceType,
		];
	}

	return [ local, setLocal ];
}
