<?php
/**
 * One-time content deployment, included only in the Blackfin dev theme package.
 */

function blackfin_deploy_result( $result ) {
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( $result->get_error_message() );
	}
	return $result;
}

function blackfin_deploy_posts( $snapshot ) {
	$existing = array(
		'home' => get_post( (int) get_option( 'page_on_front' ) ),
		'residential' => get_page_by_path( 'residential' ),
		'commercial' => get_page_by_path( 'commercial' ),
		'contact' => get_page_by_path( 'home-page/contact' ),
	);
	foreach ( $existing as $slug => $page ) {
		if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status
			|| ! current_user_can( 'edit_post', $page->ID ) || ! wp_revisions_enabled( $page ) ) {
			throw new RuntimeException( "The existing $slug page could not be verified with revision history enabled." );
		}
	}
	if ( ! shortcode_exists( 'ninja_form' ) || ! function_exists( 'Ninja_Forms' )
		|| 'Contact Me - 05152026' !== Ninja_Forms()->form( 2 )->get()->get_setting( 'title' ) ) {
		throw new RuntimeException( 'The existing Ninja Forms quote form could not be verified.' );
	}
	foreach ( $snapshot['posts'] as $source ) {
		$slug = $source['post_name'];
		if ( isset( $existing[ $slug ] ) ) {
			continue;
		}
		$post = get_page_by_path( $slug, OBJECT, $source['post_type'] );
		if ( $post && '1' !== get_post_meta( $post->ID, '_blackfin_dev_import', true ) ) {
			throw new RuntimeException( "A different WordPress record already uses the slug $slug." );
		}
	}
	return $existing;
}

function blackfin_deploy_photos( $snapshot ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$photos = array();
	foreach ( $snapshot['photos'] as $photo ) {
		$filename = $photo['filename'];
		$ids = get_posts( array(
			'post_type' => 'attachment',
			'post_status' => 'inherit',
			'meta_key' => '_blackfin_source_filename',
			'meta_value' => $filename,
			'posts_per_page' => 1,
			'fields' => 'ids',
		) );
		$id = $ids ? (int) $ids[0] : 0;
		if ( ! $id ) {
			$source = __DIR__ . '/images/' . $filename;
			$temp = wp_tempnam( $filename );
			if ( ! $temp || ! is_file( $source ) || ! copy( $source, $temp ) ) {
				throw new RuntimeException( "Unable to stage $filename." );
			}
			try {
				$id = blackfin_deploy_result( media_handle_sideload(
					array( 'name' => $filename, 'tmp_name' => $temp ), 0, $photo['post_title']
				) );
			} finally {
				if ( is_file( $temp ) ) {
					wp_delete_file( $temp );
				}
			}
			update_post_meta( $id, '_blackfin_source_filename', $filename );
			update_post_meta( $id, '_wp_attachment_image_alt', $photo['alt'] ?? '' );
		}
		if ( ! wp_get_attachment_image_url( $id, 'full' ) ) {
			throw new RuntimeException( "No Media Library URL was generated for $filename." );
		}
		$photos[ $photo['ID'] ] = $id;
	}
	return $photos;
}

function blackfin_deploy_blocks( $blocks, $ids, $photos ) {
	foreach ( $blocks as &$block ) {
		$attributes = &$block['attrs'];
		switch ( $block['blockName'] ) {
			case 'core/image':
				$source_id = $attributes['id'];
				$id = $photos[ $source_id ];
				$url = wp_get_attachment_image_url( $id, $attributes['sizeSlug'] ?? 'full' );
				$attributes['id'] = $id;
				foreach ( $block['innerContent'] as &$markup ) {
					$tag = new WP_HTML_Tag_Processor( $markup );
					if ( $tag->next_tag( 'IMG' ) ) {
						$tag->set_attribute( 'src', $url );
						$tag->remove_class( 'wp-image-' . $source_id );
						$tag->add_class( 'wp-image-' . $id );
						$markup = $tag->get_updated_html();
					}
				}
				unset( $markup );
				break;
			case 'core/block':
				$attributes['ref'] = $ids[ $attributes['ref'] ];
				break;
			case 'core/navigation-link':
				if ( isset( $attributes['id'] ) ) {
					$attributes['id'] = $ids[ $attributes['id'] ];
				}
				break;
		}
		unset( $attributes );
		if ( $block['innerBlocks'] ) {
			$block['innerBlocks'] = blackfin_deploy_blocks( $block['innerBlocks'], $ids, $photos );
		}
	}
	return $blocks;
}

function blackfin_deploy_content( $snapshot ) {
	$existing = blackfin_deploy_posts( $snapshot );
	$photos = blackfin_deploy_photos( $snapshot );
	$ids = array();
	$before = array();
	$options = array();
	foreach ( $snapshot['posts'] as $source ) {
		$slug = $source['post_name'];
		$destination = $existing[ $slug ] ?? get_page_by_path( $slug, OBJECT, $source['post_type'] );
		if ( ! $destination ) {
			$id = blackfin_deploy_result( wp_insert_post( wp_slash( array(
				'post_type' => $source['post_type'],
				'post_name' => $slug,
				'post_title' => $source['post_title'],
				'post_status' => 'draft',
				'meta_input' => array( '_blackfin_dev_import' => 1 ),
			) ), true ) );
			$destination = get_post( $id );
		}
		$ids[ $source['ID'] ] = (int) $destination->ID;
		$before[ $destination->ID ] = $destination;
		if ( 'blackfin-main' === $slug ) {
			$options['blackfin_navigation_id'] = (int) $destination->ID;
		}
		if ( 'blackfin-google-reviews' === $slug ) {
			$options['blackfin_reviews_pattern_id'] = (int) $destination->ID;
		}
	}
	$urls = array(
		$snapshot['origin'] . '/contact/' => get_permalink( $existing['contact'] ),
		$snapshot['origin'] => untrailingslashit( home_url() ),
	);
	$updates = array();
	foreach ( $snapshot['posts'] as $source ) {
		$id = $ids[ $source['ID'] ];
		$content = strtr( $source['post_content'], $urls );
		$content = serialize_blocks( blackfin_deploy_blocks( parse_blocks( $content ), $ids, $photos ) );
		$updates[ $id ] = array(
			'ID' => $id,
			'post_content' => $content,
			'post_status' => 'publish',
			'meta_input' => $source['description'] ? array( '_blackfin_description' => $source['description'] ) : array(),
		);
		if ( 'page' === $source['post_type'] ) {
			$updates[ $id ]['page_template'] = 'default';
		}
	}
	$applied = array();
	foreach ( $existing as $page ) {
		blackfin_deploy_result( wp_save_post_revision( $page->ID ) );
	}
	try {
		foreach ( $updates as $id => $update ) {
			$applied[] = $id;
			blackfin_deploy_result( wp_update_post( wp_slash( $update ), true ) );
		}
	} catch ( Throwable $error ) {
		foreach ( array_reverse( $applied ) as $id ) {
			$post = $before[ $id ];
			blackfin_deploy_result( wp_update_post( wp_slash( array(
				'ID' => $id, 'post_content' => $post->post_content, 'post_status' => $post->post_status,
			) ), true ) );
		}
		throw $error;
	}
	$options['site_logo'] = $photos[ $snapshot['logo'] ];
	$options['blackfin_phone_pending'] = 1;
	foreach ( $options as $name => $value ) {
		update_option( $name, $value );
	}
	remove_filter( 'stylesheet', 'wp_get_theme_preview_path' );
	remove_filter( 'template', 'wp_get_theme_preview_path' );
	if ( 'blackfin' !== get_option( 'stylesheet' ) ) {
		switch_theme( 'blackfin' );
	}
	update_option( 'blackfin_dev_deployed', 1, false );
	do_action( 'litespeed_purge_all' );
}

add_action( 'admin_init', static function () {
	global $pagenow;
	if ( 'site-editor.php' !== $pagenow || 'dev.blackfincon.com' !== wp_parse_url( home_url(), PHP_URL_HOST )
		|| 'dev.blackfincon.com' !== wp_parse_url( site_url(), PHP_URL_HOST )
		|| ! current_user_can( 'manage_options' ) || ! current_user_can( 'switch_themes' )
		|| ! current_user_can( 'upload_files' ) || ! current_user_can( 'publish_pages' )
		|| ! current_user_can( 'unfiltered_html' ) ) {
		return;
	}
	$finished = get_option( 'blackfin_dev_deployed' );
	$error = '';
	try {
		$snapshot = json_decode( file_get_contents( __DIR__ . '/content.json' ), true, 512, JSON_THROW_ON_ERROR );
		if ( ! $finished ) {
			blackfin_deploy_posts( $snapshot );
			if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
				check_admin_referer( 'blackfin_deploy' );
				if ( ! add_option( 'blackfin_dev_deploy_lock', time(), '', false ) ) {
					throw new RuntimeException( 'A Blackfin deployment is already running.' );
				}
				try {
					blackfin_deploy_content( $snapshot );
				} finally {
					delete_option( 'blackfin_dev_deploy_lock' );
				}
				wp_safe_redirect( home_url( '/' ) );
				exit;
			}
		}
	} catch ( Throwable $problem ) {
		$error = $problem->getMessage();
	}
	ob_start();
	if ( $error ) {
		echo '<p>' . esc_html( $error ) . '</p>';
	} elseif ( $finished ) {
		echo '<p>The Blackfin rebuild has already been deployed. <a href="' . esc_url( home_url( '/' ) ) . '">View dev site</a>.</p>';
	} else {
		?>
		<p>Import the project photos, migrate nine rebuilt pages, use the existing Ninja Forms quote form, and activate Blackfin on dev.</p>
		<p>WordPress keeps revisions of the four existing pages. The customer-facing phone number stays hidden pending owner approval.</p>
		<form method="post">
			<?php wp_nonce_field( 'blackfin_deploy' ); ?>
			<button type="submit">Deploy the Blackfin rebuild on dev</button>
		</form>
		<?php
	}
	wp_die( ob_get_clean(), 'Deploy Blackfin on dev', array( 'response' => $error ? 500 : 200 ) );
} );
