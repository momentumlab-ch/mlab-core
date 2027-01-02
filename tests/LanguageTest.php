<?php
use MomentumLab\Core\Language;
use PHPUnit\Framework\TestCase;

final class LanguageTest extends TestCase {

	private const DIR = __DIR__ . '/../languages/mlab-core-';

	/**
	 * @return array<string,array{string,string}>
	 */
	public function locale_provider(): array {
		return array(
			'German, Switzerland'           => array( 'de_CH', 'de_CH' ),
			'German, Switzerland, informal' => array( 'de_CH_informal', 'de_CH' ),
			'German'                        => array( 'de_DE', 'de_CH' ),
			'German, formal'                => array( 'de_DE_formal', 'de_CH' ),
			'German, Austria'               => array( 'de_AT', 'de_CH' ),
			'German without region'         => array( 'de', 'de_CH' ),
			'French, Switzerland'           => array( 'fr_CH', 'fr_FR' ),
			'French, Canada'                => array( 'fr_CA', 'fr_FR' ),
			'Italian, Switzerland'          => array( 'it_CH', 'it_IT' ),
			'English keeps the source'      => array( 'en_GB', 'en_GB' ),
			'Spanish falls back to English' => array( 'es_ES', 'es_ES' ),
			'Frisian is not French'         => array( 'fur', 'fur' ),
		);
	}

	/**
	 * @dataProvider locale_provider
	 */
	public function test_every_region_uses_the_file_of_its_language( string $locale, string $expected ): void {
		$this->assertSame( self::DIR . $expected . '.mo', Language::mofile( self::DIR . $locale . '.mo', 'mlab-core' ) );
	}

	public function test_license_box_follows_the_same_rule(): void {
		$dir = __DIR__ . '/../lib/mlab-license-client/languages/mlab-license-client-';
		$this->assertSame( $dir . 'fr_FR.mo', Language::mofile( $dir . 'fr_CH.mo', 'mlab-license-client' ) );
	}

	public function test_other_plugins_and_missing_files_stay_unchanged(): void {
		$this->assertSame( '/x/other-de_AT.mo', Language::mofile( '/x/other-de_AT.mo', 'other' ) );
		$this->assertSame( '/x/mlab-core-de_AT.mo', Language::mofile( '/x/mlab-core-de_AT.mo', 'mlab-core' ) );
	}

	public function test_every_language_has_the_same_texts(): void {
		$expected = null;
		foreach ( array( 'de_CH', 'fr_FR', 'it_IT' ) as $locale ) {
			$messages = ( require self::DIR . $locale . '.l10n.php' )['messages'];
			$this->assertNotContains( '', $messages, $locale );
			$keys = array_keys( $messages );
			sort( $keys );
			$expected ??= $keys;
			$this->assertSame( $expected, $keys, $locale );
		}
	}
}
