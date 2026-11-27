import { Notice } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

/**
 * The warning about the contrast of the text. It only advises: nothing stops
 * the block from being published.
 *
 * @param {Object}      props
 * @param {Object|null} props.result From checkContrast().
 */
export default function ContrastNotice( { result } ) {
	if ( ! result || ( 'ok' === result.state && ! result.secondary ) ) {
		return null;
	}

	const ratio = result.ratio.toFixed( 1 );
	const titleMin = result.titleMin ?? 3;

	if ( 'ok' === result.state ) {
		return (
			<Notice
				className="wpdefcs-product-hero-contrast"
				status="warning"
				isDismissible={ false }
			>
				{ sprintf(
					/* translators: %s: the contrast, such as 3.8. */
					__(
						'The secondary text may be hard to read: in the worst case the contrast is %s:1, and it needs 4.5:1.',
						'definitivo-commerce-studio'
					),
					result.secondary.toFixed( 1 )
				) }
			</Notice>
		);
	}

	return (
		<Notice
			className="wpdefcs-product-hero-contrast"
			status="warning"
			isDismissible={ false }
		>
			{ 'all' === result.state
				? sprintf(
						/* translators: 1: the contrast, such as 2.1. 2: the least the title needs, 3 or 4.5. */
						__(
							'The text may be hard to read: in the worst case the contrast is %1$s:1, and even the title needs %2$s:1.',
							'definitivo-commerce-studio'
						),
						ratio,
						titleMin
					)
				: sprintf(
						/* translators: %s: the contrast, such as 3.8. */
						__(
							'The description and the buttons may be hard to read: in the worst case the contrast is %s:1, and they need 4.5:1.',
							'definitivo-commerce-studio'
						),
						ratio
					) }{ ' ' }
			{ __(
				'This is an estimate for any image, and it does not stop you from publishing.',
				'definitivo-commerce-studio'
			) }
		</Notice>
	);
}
