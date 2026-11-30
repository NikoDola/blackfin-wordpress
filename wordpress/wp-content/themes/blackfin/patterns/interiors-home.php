<?php
/**
 * Title: Editorial construction homepage
 * Slug: blackfin/interiors-home
 * Categories: featured
 */
$review = get_option( 'blackfin_design_review', array() );
?>
<?php if ( ! empty( $review['interiors'] ) && (int) $review['interiors'] === get_queried_object_id() ) : ?>
<!-- wp:shortcode -->[blackfin_original_home]<!-- /wp:shortcode -->
<?php else : ?>
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<?php endif; ?>
<!-- wp:html -->
<dialog class="in-viewer" aria-labelledby="in-viewer-title">
		<button class="in-close" type="button" aria-label="Close project photo"><?php echo blackfin_icon( 'close', 22 ); ?></button>
		<img class="in-viewer-photo" alt="">
		<div class="in-viewer-copy"><div><h3 id="in-viewer-title"></h3><p></p><a class="in-text-link" href="<?php echo esc_url( blackfin_review_url( home_url( '/residential/' ) ) ); ?>">Residential projects <?php echo blackfin_icon( 'diagonal', 14 ); ?></a></div>
		<div class="in-viewer-controls"><button type="button" data-step="-1" aria-label="Previous photo"><?php echo blackfin_icon( 'left', 18 ); ?></button><button type="button" data-step="1" aria-label="Next photo"><?php echo blackfin_icon( 'right', 18 ); ?></button></div></div>
	</dialog>
<!-- /wp:html -->
