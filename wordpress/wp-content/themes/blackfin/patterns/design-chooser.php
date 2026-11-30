<?php
/**
 * Title: Homepage design chooser
 * Slug: blackfin/design-chooser
 * Inserter: no
 */
$review = get_option( 'blackfin_design_review', array() );
$designs = array(
	'original' => array( 'template-1', 'Template 1', 'Original Home', 'A full-width slideshow introduces Blackfin’s services.' ),
	'project'  => array( 'template-2', 'Template 2', 'Project Home', 'A finished kitchen opens the page, followed by a gallery of Blackfin’s work.' ),
);
?>
<!-- wp:html -->
<div class="bf-chooser">
	<header class="bf-chooser-brand">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo_blackfin-horizontal.svg' ) ); ?>" width="184" height="50" alt="Blackfin Construction &amp; Painting">
	</header>
	<main id="main" class="bf-chooser-main">
		<h1>Choose a homepage</h1>
		<p class="bf-chooser-intro">Explore either design. Select <strong>Compare designs</strong> to come back here.</p>
		<nav class="bf-chooser-grid" aria-label="Homepage designs">
			<?php foreach ( $designs as $key => list( $slug, $label, $title, $description ) ) : ?>
				<?php $url = ! empty( $review[ $key ] ) ? get_permalink( $review[ $key ] ) : home_url( '/' . $slug . '/home/' ); ?>
				<a class="bf-chooser-card" href="<?php echo esc_url( $url ); ?>">
					<img class="bf-chooser-preview" src="<?php echo esc_url( get_theme_file_uri( 'assets/review/' . $slug . '.webp' ) ); ?>" width="960" height="600" alt="">
					<div class="bf-chooser-details">
						<p class="bf-chooser-label"><?php echo esc_html( $label ); ?></p>
						<h2><?php echo esc_html( $title ); ?></h2>
						<p class="bf-chooser-description"><?php echo esc_html( $description ); ?></p>
						<span class="bf-chooser-open">Open preview <span aria-hidden="true">→</span></span>
					</div>
				</a>
			<?php endforeach; ?>
		</nav>
	</main>
</div>
<!-- /wp:html -->
