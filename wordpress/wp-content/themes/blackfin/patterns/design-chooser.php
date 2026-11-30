<?php
/**
 * Title: Homepage design chooser
 * Slug: blackfin/design-chooser
 * Inserter: no
 */
$review = get_option( 'blackfin_design_review', array() );
?>
<!-- wp:html -->
<div class="bf-chooser">
	<header class="bf-chooser-brand">
		<?php echo blackfin_horizontal_logo(); ?>
	</header>
	<main id="main" class="bf-chooser-main">
		<h1>Explore the website designs</h1>
		<p class="bf-chooser-intro">Open a design and browse its pages. Select <strong>Compare designs</strong> to return and try another.</p>
		<nav class="bf-chooser-grid" aria-label="Website designs">
			<?php foreach ( blackfin_review_designs() as $number => $design ) : ?>
				<?php
				if ( empty( $review[ $design['role'] ] ) ) {
					continue;
				}
				$url = get_permalink( $review[ $design['role'] ] );
				$slug = 'template-' . $number;
				$thumbnail = 'assets/review/' . $slug . '.webp';
				?>
				<a class="bf-chooser-card" href="<?php echo esc_url( $url ); ?>">
					<img class="bf-chooser-preview" src="<?php echo esc_url( add_query_arg( 'ver', filemtime( get_theme_file_path( $thumbnail ) ), get_theme_file_uri( $thumbnail ) ) ); ?>" width="960" height="600" alt="">
					<div class="bf-chooser-details">
						<p class="bf-chooser-label">Template <?php echo (int) $number; ?></p>
						<h2><?php echo esc_html( $design['title'] ); ?></h2>
						<p class="bf-chooser-description"><?php echo esc_html( $design['description'] ); ?></p>
						<span class="bf-chooser-open">Open preview <span aria-hidden="true">→</span></span>
					</div>
				</a>
			<?php endforeach; ?>
		</nav>
	</main>
</div>
<!-- /wp:html -->
