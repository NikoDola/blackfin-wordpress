<?php
/**
 * Plugin Name: Blackfin Legacy Quote Links
 * Description: Restore quote links on Blackfin's Residential and Commercial pages when their old Contact Form 7 form is unavailable.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'BLACKFIN_LEGACY_QUOTE_LINKS_LOADED' ) ) {
	define( 'BLACKFIN_LEGACY_QUOTE_LINKS_LOADED', true );

	function blackfin_contact_page() {
		$paths = 'blackfin' === get_template() ? array( 'contact', 'home-page/contact' ) : array( 'home-page/contact', 'contact' );
		foreach ( $paths as $path ) {
			$page = get_page_by_path( $path, OBJECT, 'page' );
			if ( $page && 'publish' === $page->post_status ) {
				return $page;
			}
		}
		return null;
	}

	function blackfin_quote_url( $project = '' ) {
		$page = blackfin_contact_page();
		if ( ! $page ) {
			return 'mailto:info@blackfincon.com';
		}
		$url = get_permalink( $page );
		if ( '' !== $project ) {
			$url = add_query_arg( 'your-subject', rawurlencode( $project ), $url );
		}
		return 'blackfin' === get_template() ? $url . '#request-a-quote' : $url;
	}

	function blackfin_legacy_quote_replacement( $attributes ) {
		$attributes = html_entity_decode( $attributes, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$attributes = str_replace( array( '“', '”', '″', '‘', '’' ), '"', $attributes );
		if ( ! preg_match( '~^\s*id\s*=\s*(?:"82"|\'82\'|82)\s*/?\s*$~iu', $attributes ) ) {
			return null;
		}
		if ( shortcode_exists( 'contact-form-7' ) && 'wpcf7_contact_form' === get_post_type( 82 ) && 'publish' === get_post_status( 82 ) ) {
			return '[contact-form-7 id="82"]';
		}
		$url = blackfin_quote_url( is_page( 'residential' ) ? 'Residential' : 'Commercial' );
		return sprintf( '<a class="bf-legacy-quote-link" href="%s">Request a project quote</a>', esc_url( $url ) );
	}

	// A builder or a shared UX Block may expand its shortcode after the main page content is read.
	add_filter( 'pre_do_shortcode_tag', function ( $result, $tag, $attributes, $match ) {
		if ( false !== $result || 'contact-form-7' !== $tag || ! is_page( array( 'residential', 'commercial' ) ) ) {
			return $result;
		}
		$replacement = blackfin_legacy_quote_replacement( $match[3] );
		if ( null === $replacement ) {
			return $result;
		}
		if ( '[contact-form-7 id="82"]' === $replacement ) {
			// Let the provider render a valid form; normalize historically broken quote characters once.
			return '82' === ( $attributes['id'] ?? '' ) ? $result : do_shortcode( $replacement );
		}
		return $replacement;
	}, 10, 4 );

	// With no provider registered, WordPress leaves the shortcode as visible text.
	add_filter( 'the_content', function ( $content ) {
		if ( false === strpos( $content, '[contact-form-7' ) || ! is_page( array( 'residential', 'commercial' ) ) ) {
			return $content;
		}
		$parts = wp_html_split( $content );
		$protected = 0;
		foreach ( $parts as &$part ) {
			if ( 0 === strpos( $part, '<' ) ) {
				if ( preg_match( '~^<(/?)(?:code|pre|script|style|textarea)\b~i', $part, $tag ) ) {
					$protected = max( 0, $protected + ( '/' === $tag[1] ? -1 : 1 ) );
				}
				continue;
			}
			if ( $protected || false === strpos( $part, '[contact-form-7' ) ) {
				continue;
			}
			$part = preg_replace_callback( '~(?<!\[)\[contact-form-7\s+([^\[\]]+)\](?!\])~', static function ( $match ) {
				$replacement = blackfin_legacy_quote_replacement( $match[1] );
				return '[contact-form-7 id="82"]' === $replacement ? do_shortcode( $replacement ) : ( $replacement ?? $match[0] );
			}, $part );
		}
		return implode( '', $parts );
	}, 20 );

	// The original Contact page uses Ninja Forms. Keep its configured fields, actions and existing defaults.
	add_filter( 'ninja_forms_render_default_value', function ( $value, $field_type, $settings ) {
		$project = $_GET['your-subject'] ?? '';
		if ( 'blackfin' === get_template() || ! in_array( $project, array( 'Residential', 'Commercial' ), true )
			|| ( null !== $value && '' !== $value ) || 'textbox' !== ( $settings['type'] ?? $field_type )
			|| ! in_array( strtolower( trim( wp_strip_all_tags( $settings['label'] ?? '' ) ) ), array( 'subject', 'project type' ), true ) ) {
			return $value;
		}
		$contact = blackfin_contact_page();
		return $contact && is_page( $contact->ID ) ? $project : $value;
	}, 10, 3 );
}
