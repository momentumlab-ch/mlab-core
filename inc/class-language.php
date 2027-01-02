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
	 * Text domains this applies to: Core and the license box it contains.
	 */
	private const DOMAINS = array( 'mlab-core', 'mlab-license-client' );

	/**
	 * Language => locale of the file that serves all its regions.
	 */
	private const FILES = array(
		'de' => 'de_CH',
		'fr' => 'fr_FR',
		'it' => 'it_IT',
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
		$file = $match[1] . self::FILES[ $match[2] ] . '.mo';
		return is_readable( $file ) ? $file : $mofile;
	}
}
