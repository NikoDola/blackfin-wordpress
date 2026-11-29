<?php
/** Refresh the Residential seed's repeated bathroom images without rebuilding page content. */
function bf_refine_residential_photos( $id, $page, $media = null ) {
	$key = '_blackfin_residential_photos_refined';
	$revision = (int) get_post_meta( $id, $key, true );
	if ( $revision >= 2 ) {
		return 'The Residential photo update is already complete.';
	}
	$content = get_post_field( 'post_content', $id, 'raw' );
	$heroes = array_filter( parse_blocks( $content ), static function ( $block ) {
		return 'core/group' === $block['blockName'] && in_array( 'bf-hero-section', wp_parse_list( $block['attrs']['className'] ?? '' ), true )
			&& in_array( 'bf-hero-slide', array_column( array_column( $block['innerBlocks'], 'attrs' ), 'className' ), true );
	} );
	if ( ! $heroes ) {
		return 'Skipped. The Residential page does not contain the Blackfin block carousel.';
	}

	$feature = $page['features'][0];
	if ( null === $media ) {
		$files = array( 'residential-project.jpg', basename( $page['slides'][0]['image'] ) );
		if ( $revision < 1 ) {
			$files[] = basename( $page['slides'][1]['image'] );
			$files[] = basename( $feature['image'] );
		}
		$media = array();
		foreach ( array_unique( $files ) as $file ) {
			$ids = get_posts( array(
				'post_type' => 'attachment', 'post_status' => 'inherit', 'fields' => 'ids', 'posts_per_page' => 2,
				'meta_key' => '_blackfin_source_filename', 'meta_value' => $file,
			) );
			if ( 1 !== count( $ids ) || ! wp_get_attachment_image_url( $ids[0], 'full' ) ) {
				WP_CLI::error( "Expected one imported Media Library image with _blackfin_source_filename = $file. No changes saved." );
			}
			$media[ $file ] = $ids[0];
		}
	}

	$edits = array();
	$bathroom = $media['residential-project.jpg'];
	$stock_image = trim( bf_image( $bathroom, '', 'bf-hero-bgImg' ) );
	foreach ( $heroes as $hero ) {
		foreach ( $hero['innerBlocks'] as $slide ) {
			if ( 'bf-hero-slide' !== ( $slide['attrs']['className'] ?? '' ) ) {
				continue;
			}
			$html = serialize_block( $slide );
			foreach ( $page['slides'] as $index => $stock ) {
				// Revision one already migrated the second slide. Respect subsequent editor choices.
				if ( $revision && $index > 0 ) {
					continue;
				}
				$heading = trim( bf_heading( $stock['headline'], 'bf-hero-headline', 0 === $index ? 1 : 2 ) );
				if ( str_contains( $html, $heading ) && str_contains( $html, $stock_image ) ) {
					$image = trim( bf_image( bf_image_id( $stock['image'], $media ), '', 'bf-hero-bgImg' ) );
					$edits[ $html ] = str_replace( $stock_image, $image, $html );
					break;
				}
			}
		}
	}
	if ( $revision < 1 ) {
		$old_photo = trim( bf_image( $bathroom, $feature['headline'], 'bf-feature-imageBg' ) );
		$edits[ $old_photo ] = trim( bf_image( bf_image_id( $feature['image'], $media ), $feature['alt'], 'bf-feature-imageBg' ) );
	}
	$updated = strtr( $content, $edits );
	if ( $updated !== $content ) {
		$result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $updated ) ), true );
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
	}
	update_post_meta( $id, $key, 2 );
	return $updated === $content ? 'No untouched stock placements needed updating.' : 'Updated the stock Residential photos.';
}
