<?php
/**
 * Title: Blackfin project homepage
 * Slug: blackfin/project-home
 * Categories: featured
 * Description: A project-led homepage for Blackfin's residential and commercial work.
 */

$projects = array(
	'gallery-9.jpg'            => array( 'White kitchen cabinets and a wide central island', 'Open kitchen remodel' ),
	'residential-project.jpg'  => array( 'Blue-gray vanity beside a glass-enclosed walk-in shower', 'Bathroom remodeling' ),
	'exterior-project.jpg'     => array( 'Stucco house with an arched entrance and palm trees', 'Stucco exterior and entry trim' ),
	'commercial-gallery-3.jpg' => array( 'Low-rise commercial building with a red awning', 'Commercial frontage' ),
);
$attachments = get_posts( array(
	'post_type'      => 'attachment',
	'post_status'    => 'inherit',
	'posts_per_page' => -1,
	'meta_key'       => '_blackfin_source_filename',
	'meta_value'     => array_keys( $projects ),
	'meta_compare'   => 'IN',
) );
$media = array();
foreach ( $attachments as $attachment ) {
	$media[ get_post_meta( $attachment->ID, '_blackfin_source_filename', true ) ] = $attachment->ID;
}

// Keep the photos editable as Image blocks. Packaged copies also work on an unseeded site.
$photo = static function ( $file, $lead = false ) use ( $projects, $media ) {
	$id      = $media[ $file ] ?? 0;
	$size    = $lead ? 'large' : 'medium_large';
	$url     = $id ? wp_get_attachment_image_url( $id, $size ) : false;
	$class   = $lead ? 'bf-project-lead-photo' : 'bf-project-work-photo';
	$attrs   = array( 'sizeSlug' => $size, 'linkDestination' => 'none', 'className' => $class );
	if ( $url ) {
		$attrs['id'] = $id;
	} else {
		$url = get_theme_file_uri( 'assets/projects/' . pathinfo( $file, PATHINFO_FILENAME ) . '.webp' );
	}
	list( $alt, $caption ) = $projects[ $file ];
	?>
	<!-- wp:image <?php echo serialize_block_attributes( $attrs ); ?> -->
	<figure class="wp-block-image size-<?php echo esc_attr( $size . ' ' . $class ); ?>"><img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ); ?>"<?php if ( isset( $attrs['id'] ) ) : ?> class="wp-image-<?php echo (int) $id; ?>"<?php endif; ?>/><figcaption class="wp-element-caption"><?php echo esc_html( $caption ); ?></figcaption></figure>
	<!-- /wp:image -->
	<?php
};

$services = array(
	'new-construction-and-additions' => 'New construction & additions',
	'remodeling'                     => 'Remodeling',
	'interior-painting'              => 'Interior painting',
	'exterior-painting'              => 'Exterior painting',
);
$quote = blackfin_quote_url();
?>
<!-- wp:group {"tagName":"section","className":"bf-project-opening","layout":{"type":"default"}} -->
<section class="wp-block-group bf-project-opening">
	<!-- wp:group {"className":"bf-project-intro","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-project-intro">
		<!-- wp:paragraph {"className":"bf-project-location"} --><p class="bf-project-location">Tampa Bay, Florida</p><!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"bf-project-title"} --><h1 class="wp-block-heading bf-project-title">Construction<br> &amp; painting.</h1><!-- /wp:heading -->
		<!-- wp:paragraph {"className":"bf-project-description"} --><p class="bf-project-description">Remodels, additions and finishes for homes, businesses and community associations across Tampa Bay.</p><!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"bf-project-actions"} -->
		<div class="wp-block-buttons bf-project-actions">
			<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $quote ); ?>">Request a quote</a></div><!-- /wp:button -->
			<!-- wp:button {"className":"bf-project-text-link"} --><div class="wp-block-button bf-project-text-link"><a class="wp-block-button__link wp-element-button" href="#selected-work">View projects</a></div><!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<?php $photo( 'gallery-9.jpg', true ); ?>
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"selected-work","className":"bf-project-work","layout":{"type":"default"}} -->
<section id="selected-work" class="wp-block-group bf-project-work">
	<!-- wp:heading {"className":"bf-project-heading"} --><h2 class="wp-block-heading bf-project-heading">Selected work</h2><!-- /wp:heading -->
	<!-- wp:group {"className":"bf-project-gallery","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-project-gallery">
		<?php $photo( 'residential-project.jpg' ); ?>
		<?php $photo( 'exterior-project.jpg' ); ?>
		<?php $photo( 'commercial-gallery-3.jpg' ); ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"blackfin-services","className":"bf-project-services","layout":{"type":"default"}} -->
<section id="blackfin-services" class="wp-block-group bf-project-services">
	<!-- wp:group {"className":"bf-project-service-intro","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-project-service-intro">
		<!-- wp:heading {"className":"bf-project-heading"} --><h2 class="wp-block-heading bf-project-heading">Our services</h2><!-- /wp:heading -->
		<!-- wp:paragraph --><p>Explore the work we do for <a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>">homeowners</a> and <a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>">commercial properties</a>.</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"bf-project-service-list","layout":{"type":"default"}} -->
	<div class="wp-block-group bf-project-service-list">
		<?php foreach ( $services as $slug => $title ) : ?>
			<?php
			$page = get_page_by_path( $slug );
			$target = $page && 'publish' === $page->post_status ? get_permalink( $page ) : blackfin_quote_url( $title );
			?>
			<!-- wp:paragraph --><p><a href="<?php echo esc_url( $target ); ?>"><?php echo esc_html( $title ); ?></a></p><!-- /wp:paragraph -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:shortcode -->[blackfin_reviews]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[blackfin_home_feed]<!-- /wp:shortcode -->
<!-- wp:group {"tagName":"section","className":"bf-project-contact","layout":{"type":"default"}} -->
<section class="wp-block-group bf-project-contact">
	<!-- wp:heading {"className":"bf-project-heading"} --><h2 class="wp-block-heading bf-project-heading">Tell us about your project.</h2><!-- /wp:heading -->
	<!-- wp:buttons {"className":"bf-project-actions"} -->
	<div class="wp-block-buttons bf-project-actions">
		<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $quote ); ?>">Request a quote</a></div><!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
