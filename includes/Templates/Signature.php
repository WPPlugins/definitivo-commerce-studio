<?php
/**
 * The signature of what the templates server gives.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * The server is a folder of files, and who gets into it could change them.
 * So the catalog and the content of each pattern are signed where they are
 * made, with a key that is never on the server, and the plugin takes only
 * what has that signature: a file changed on the server is refused, and the
 * site stays with the copy it had.
 *
 * The signature is Ed25519, which WordPress brings for every version of PHP
 * (sodium_compat), over the bytes of the file as the server gives it. It is
 * a file beside the one it signs (catalog.json.sig), in base64.
 */
final class Signature {

	/**
	 * The public keys the plugin trusts, in base64: the one in use and, when
	 * the key is changed, the one before it, until every file is signed again.
	 */
	const KEYS = array(
		'1Dbhnaw711D+oaUnzBQwlAI7Agpl2ahNQ6YC3jPLvZc=',
	);

	/**
	 * The end of the name of the file with a signature.
	 */
	const SUFFIX = '.sig';

	/**
	 * The keys to check with. A site that reads a copy of the server, named
	 * in wp-config.php (WPDEFCS_TEMPLATES_URL), may name the key of that copy
	 * beside it (WPDEFCS_TEMPLATES_KEY): alone, the key is not looked at, so
	 * the server of the plugin is always checked with the keys of the plugin.
	 *
	 * @return string[] Keys, each of 32 bytes.
	 */
	public static function get_keys(): array {
		$named = defined( 'WPDEFCS_TEMPLATES_URL' ) && defined( 'WPDEFCS_TEMPLATES_KEY' ) && is_string( WPDEFCS_TEMPLATES_KEY ) ? array( WPDEFCS_TEMPLATES_KEY ) : self::KEYS;
		$keys  = array();

		foreach ( $named as $text ) {
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- A key, as it is written.
			$key = base64_decode( $text, true );

			if ( is_string( $key ) && 32 === strlen( $key ) ) {
				$keys[] = $key;
			}
		}

		return $keys;
	}

	/**
	 * Whether a text has the signature given, made with a key the plugin
	 * trusts.
	 *
	 * @param string $text      What was signed, byte by byte.
	 * @param string $signature The signature, in base64.
	 * @return bool
	 */
	public static function is_good( string $text, string $signature ): bool {
		if ( '' === $text || ! function_exists( 'sodium_crypto_sign_verify_detached' ) ) {
			return false;
		}

		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- A signature, as it is written.
		$signature = base64_decode( trim( $signature ), true );

		if ( ! is_string( $signature ) || 64 !== strlen( $signature ) ) {
			return false;
		}

		foreach ( self::get_keys() as $key ) {
			try {
				if ( sodium_crypto_sign_verify_detached( $signature, $text, $key ) ) {
					return true;
				}
			} catch ( \Throwable $error ) {
				continue;
			}
		}

		return false;
	}
}
