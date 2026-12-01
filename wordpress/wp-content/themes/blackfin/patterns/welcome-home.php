<?php
/**
 * Title: Welcome Home opening
 * Slug: blackfin/welcome-home
 * Categories: featured
 */
$review = get_option( 'blackfin_design_review', array() );
?>
<!-- wp:group {"tagName":"section","className":"welcome-opening","layout":{"type":"default"}} -->
<section class="wp-block-group welcome-opening">
	<!-- wp:group {"className":"welcome-intro","layout":{"type":"default"}} -->
	<div class="wp-block-group welcome-intro">
		<!-- wp:paragraph {"className":"welcome-place"} --><p class="welcome-place">Tampa Bay, Florida</p><!-- /wp:paragraph -->
		<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Room to feel<br> <em>at home.</em></h1><!-- /wp:heading -->
		<!-- wp:paragraph {"className":"welcome-description"} --><p class="welcome-description">From a kitchen remodel to a fresh exterior, we build, remodel and paint homes and businesses across Tampa Bay.</p><!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"welcome-actions"} -->
		<div class="wp-block-buttons welcome-actions">
			<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#request-a-quote">Request a free quote</a></div><!-- /wp:button -->
			<!-- wp:button {"className":"welcome-secondary"} --><div class="wp-block-button welcome-secondary"><a class="wp-block-button__link wp-element-button" href="#blackfin-services">Explore services</a></div><!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"welcome-portrait"} -->
	<figure class="wp-block-image size-full welcome-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/projects/front-entrance.webp' ) ); ?>" alt="Arched entry and palm trees framing a white Florida home" width="870" height="489" loading="eager" fetchpriority="high"></figure>
	<!-- /wp:image -->
</section>
<!-- /wp:group -->
<?php if ( ! empty( $review['welcome'] ) && (int) $review['welcome'] === get_queried_object_id() ) : ?>
<!-- wp:shortcode -->[blackfin_original_home]<!-- /wp:shortcode -->
<?php else : ?>
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<?php endif; ?>
