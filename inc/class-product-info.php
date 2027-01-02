<?php
/**
 * Name, short description and icon of the MomentumLab plugins as shown in the backend.
 *
 * @package mlab-core
 */

namespace MomentumLab\Core;

defined( 'ABSPATH' ) || exit;

/**
 * The license server knows one language only, so the texts of known plugins live here and get
 * translated. Plugins this version does not know yet fall back to the texts of the server.
 */
final class Product_Info {

	private const BRAND = 'MomentumLab ';

	/**
	 * What to show for one product.
	 *
	 * @param array $product Catalog entry.
	 * @return array{name:string,short:string,description:string,icon:string}
	 */
	public static function of( array $product ): array {
		$slug  = (string) ( $product['slug'] ?? '' );
		$known = self::known()[ $slug ] ?? null;
		$name  = $known ? self::BRAND . $known[0] : self::server_name( $slug, (string) ( $product['name'] ?? '' ) );
		return array(
			'name'        => $name,
			'short'       => str_starts_with( $name, self::BRAND ) ? substr( $name, strlen( self::BRAND ) ) : $name,
			'description' => $known ? $known[1] : trim( (string) ( $product['description'] ?? '' ) ),
			'icon'        => $known ? $known[2] : 'admin-plugins',
		);
	}

	/**
	 * Name from the server; a bare slug such as "mlab-new-tool" becomes "MomentumLab New Tool".
	 *
	 * @param string $slug Product slug.
	 * @param string $name Name from the server.
	 */
	private static function server_name( string $slug, string $name ): string {
		$name = trim( $name );
		if ( '' !== $name && $name !== $slug ) {
			return $name;
		}
		$words = ucwords( str_replace( array( '-', '_' ), ' ', (string) preg_replace( '/\Amlab-/', '', $slug ) ) );
		return str_starts_with( $slug, 'mlab-' ) ? self::BRAND . $words : $words;
	}

	/**
	 * Known plugins: slug => [name without brand, description, dashicon].
	 *
	 * A new plugin needs a line here and its translations in languages/*.po, see docs/managed-plugins.md.
	 *
	 * @return array<string,array{0:string,1:string,2:string}>
	 */
	private static function known(): array {
		return array(
			'mlab-blocks'       => array( 'Blocks', __( 'Ready-made content blocks for building pages.', 'mlab-core' ), 'screenoptions' ),
			'mlab-eventmanager' => array( 'Event Manager', __( 'Create events and show them on your website, also from your phone.', 'mlab-core' ), 'calendar-alt' ),
			'mlab-faq'          => array( 'FAQ', __( 'Manage frequently asked questions and show them as an accordion on your website.', 'mlab-core' ), 'editor-help' ),
			'mlab-forms'        => array( 'Forms', __( 'Build contact and inquiry forms, with spam protection and an inbox for all inquiries.', 'mlab-core' ), 'feedback' ),
			'mlab-insights'     => array( 'Insights', __( 'See how your website performs on Google and where your inquiries come from.', 'mlab-core' ), 'chart-bar' ),
			'mlab-jobs'         => array( 'Jobs', __( 'Publish job openings, also visible in Google\'s job search.', 'mlab-core' ), 'businessperson' ),
			'mlab-media-folder' => array( 'Media Folder', __( 'Sort your media library into folders and find images faster.', 'mlab-core' ), 'category' ),
			'mlab-monitor'      => array( 'Monitor', __( 'Warns you about known security holes in WordPress, plugins and themes.', 'mlab-core' ), 'visibility' ),
			'mlab-multilingual' => array( 'Multilingual', __( 'Offer your website in several languages, with a language switcher.', 'mlab-core' ), 'translation' ),
			'mlab-news'         => array( 'News', __( 'Show news as cards and put a highlight on your home page.', 'mlab-core' ), 'megaphone' ),
			'mlab-security'     => array( 'Security', __( 'Protects the login against attacks and closes common security gaps.', 'mlab-core' ), 'shield' ),
			'mlab-seo'          => array( 'SEO', __( 'Helps search engines and AI assistants find and understand your pages.', 'mlab-core' ), 'search' ),
			'mlab-showcase'     => array( 'Showcase', __( 'Share videos, images and PDFs with clients through a protected link.', 'mlab-core' ), 'video-alt3' ),
			'mlab-smtp'         => array( 'SMTP', __( 'Sends website emails through your own email provider and keeps a delivery log.', 'mlab-core' ), 'email' ),
			'mlab-social-wall'  => array( 'Social Wall', __( 'Upload photos from your phone and show them as a gallery on your website.', 'mlab-core' ), 'format-gallery' ),
		);
	}
}
