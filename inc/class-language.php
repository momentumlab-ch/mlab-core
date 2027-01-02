<?php
/**
 * Language of the backend texts: German, English, French and Italian, whatever the region.
 *
 * @package mlab-core
 */

namespace MomentumLab\Core;

defined( 'ABSPATH' ) || exit;

/**
 * WordPress looks for one file per region (de_CH, de_CH_informal, fr_CH ...). Core ships one file per
 * language and sends every region there. Any other language finds no file and shows English, the source.
 */
final class Language {

	/**
	 * Text domains this applies to: Core, the license box and the update checker it contains.
	 */
	private const DOMAINS = array( 'mlab-core', 'mlab-license-client', 'plugin-update-checker' );

	/**
	 * Language => locales whose file serves all its regions; the first one that exists is used.
	 */
	private const FILES = array(
		'de' => array( 'de_CH', 'de_DE' ),
		'fr' => array( 'fr_FR' ),
		'it' => array( 'it_IT' ),
	);

	/**
	 * Filter for load_textdomain_mofile. A file that exists for the exact locale always wins.
	 *
	 * @param mixed $mofile Path WordPress is about to load.
	 * @param mixed $domain Text domain.
	 * @return mixed Path of the file that serves the language, else the unchanged path.
	 */
	public static function mofile( $mofile, $domain ) {
		if ( ! in_array( $domain, self::DOMAINS, true ) || ! is_string( $mofile ) || is_readable( $mofile ) ) {
			return $mofile;
		}
		if ( 1 !== preg_match( '/\A(.*' . preg_quote( $domain, '/' ) . '-)([a-z]{2,3})(?:_\w+)?\.mo\z/s', $mofile, $match ) || ! isset( self::FILES[ $match[2] ] ) ) {
			return $mofile;
		}
		foreach ( self::FILES[ $match[2] ] as $locale ) {
			if ( is_readable( $match[1] . $locale . '.mo' ) ) {
				return $match[1] . $locale . '.mo';
			}
		}
		return $mofile;
	}
}
