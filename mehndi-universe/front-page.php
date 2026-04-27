<?php
/**
 * Template Name: Home Page
 * The front page template file
 *
 * @package Mehndi_Universe
 */

get_header();

// ACF Fields
$hero_title = function_exists('get_field') && get_field('home_hero_title') ? get_field('home_hero_title') : 'THE COMPLETE MEHNDI UNIVERSE';
$hero_intro = function_exists('get_field') && get_field('home_hero_intro') ? get_field('home_hero_intro') : 'Your Definitive Guide to Every Henna Design in One Beautiful Place, All-curated.';

$title_categories = function_exists('get_field') && get_field('home_categories_title') ? get_field('home_categories_title') : '';
$title_featured   = function_exists('get_field') && get_field('home_featured_title') ? get_field('home_featured_title') : ''; 
$title_latest     = function_exists('get_field') && get_field('home_latest_title') ? get_field('home_latest_title') : ''; 
?>

	<main id="primary" class="site-main">

		<!-- 1. Hero Section -->
		<section class="hero-section">
			<div class="container hero-container">
				<div class="hero-text-content">
					<h1 class="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
					<?php if ( $hero_intro ) : ?>
						<p class="hero-intro"><?php echo esc_html( $hero_intro ); ?></p>
					<?php endif; ?>
					<div class="hero-actions">
						<a href="#explore" class="btn btn-hero"><?php esc_html_e( 'DISCOVER NEW DESIGN', 'mehndi-universe' ); ?></a>
					</div>
				</div>
				<div class="hero-image-content">
					<picture>
						<source srcset="https://images.unsplash.com/photo-1601666699665-27a1a47df128?auto=format&fit=crop&q=80&w=1200&h=800" type="image/webp">
						<img src="https://images.unsplash.com/photo-1601666699665-27a1a47df128?auto=format&fit=crop&q=80&w=1200&h=800" alt="Beautiful bridal mehndi design" loading="eager" fetchpriority="high">
					</picture>
				</div>
			</div>
		</section>

		<!-- 2. Categories Section -->
		<section id="explore" class="section-categories">
			<div class="container">
				<?php if($title_categories): ?>
					<div class="section-title text-center">
						<h2><?php echo esc_html( $title_categories ); ?></h2>
					</div>
				<?php endif; ?>
				
				<div class="category-grid">
					<?php
					$categories = get_terms( array(
						'taxonomy'   => 'design_category',
						'hide_empty' => false,
					) );
					
					if ( empty($categories) || is_wp_error($categories) ) {
						$dummy_cats = ['Arabic', 'Bridal', 'Simple', 'Front Hand', 'Back Hand', 'Full Hand'];
						foreach($dummy_cats as $cat) {
							echo '<a href="#" class="cat-box">';
							echo '<div class="cat-icon-svg"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg></div>';
							echo '<span class="cat-name">' . esc_html(strtoupper($cat)) . '</span>';
							echo '</a>';
						}
					} else {
						foreach ( $categories as $cat ) {
							$icon_id = function_exists('get_field') ? get_field('category_icon', $cat) : false;
							
							echo '<a href="' . esc_url( get_term_link( $cat ) ) . '" class="cat-box">';
							if ( $icon_id ) {
								echo wp_get_attachment_image( $icon_id, 'thumbnail', false, array('class' => 'cat-icon-img') );
							} else {
								echo '<div class="cat-icon-svg"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg></div>';
							}
							echo '<span class="cat-name">' . esc_html( strtoupper($cat->name) ) . '</span>';
							echo '</a>';
						}
					}
					?>
				</div>
			</div>
		</section>

		<!-- 3. Global Search Bar -->
		<section class="section-search">
			<div class="container">
				<div class="search-wrap">
					<input type="text" id="mu-live-search" class="search-input" placeholder="<?php esc_attr_e( 'Search thousands of designs...', 'mehndi-universe' ); ?>" autocomplete="off">
					<button class="search-submit">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</button>
				</div>
				<!-- Clear Search button (hidden by default) -->
				<button id="mu-clear-search" class="btn btn-outline btn-clear-search hidden">&larr; <?php esc_html_e( 'Clear Search', 'mehndi-universe' ); ?></button>
			</div>
		</section>

		<!-- We hide the Featured section when searching so it's less confusing -->
		<div id="mu-featured-wrapper">
			<!-- 4. Featured Designs Gallery -->
			<section class="section-featured-designs">
				<div class="container">
					<?php if($title_featured): ?>
					<div class="section-title text-left">
						<h2><?php echo esc_html( $title_featured ); ?></h2>
					</div>
					<?php endif; ?>
					
					<div class="design-grid">
						<?php
						$featured_args = array(
							'post_type'      => 'mehndi-designs',
							'posts_per_page' => 2,
							'meta_query'     => array(
								array(
									'key'     => 'is_featured',
									'value'   => '1',
									'compare' => '=='
								)
							)
						);
						$featured_query = new WP_Query( $featured_args );

						if ( $featured_query->have_posts() ) {
							while ( $featured_query->have_posts() ) {
								$featured_query->the_post();
								get_template_part( 'template-parts/content', 'card' );
							}
							wp_reset_postdata();
						} else {
							// Dummy data if no featured posts found
							for($i=0; $i<2; $i++) {
								echo '<article class="design-card">';
								echo '<div class="card-image-wrap"><img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=500" alt="Dummy"></div>';
								echo '<div class="card-content">';
								echo '<h3 class="card-title">Elegant Floral Back Hand Vine</h3>';
								echo '<div class="card-meta"><span class="meta-cat">Backhand Design</span></div>';
								echo '<a href="#" class="btn btn-block">VIEW DETAILS</a>';
								echo '</div></article>';
							}
						}
						?>
					</div>
				</div>
			</section>
		</div>

		<!-- 5. Latest Designs / Search Results Target -->
		<section class="section-latest-designs">
			<div class="container">
				
				<div class="section-title">
					<h2 id="mu-latest-title"><?php echo $title_latest ? esc_html( $title_latest ) : 'Designs'; ?></h2>
				</div>
				
				<div class="design-grid" id="mu-search-results-grid">
					<?php
					$latest_args = array(
						'post_type'      => 'mehndi-designs',
						'posts_per_page' => 8,
						'orderby'        => 'date',
						'order'          => 'DESC',
					);
					$latest_query = new WP_Query( $latest_args );

					if ( $latest_query->have_posts() ) {
						while ( $latest_query->have_posts() ) {
							$latest_query->the_post();
							get_template_part( 'template-parts/content', 'card' );
						}
						wp_reset_postdata();
					} else {
						// Dummy data if no posts found
						for($i=0; $i<6; $i++) {
							echo '<article class="design-card">';
							echo '<div class="card-image-wrap"><img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=500" alt="Dummy"></div>';
							echo '<div class="card-content">';
							echo '<h3 class="card-title">Modern Geometric Front-Palm Design</h3>';
							echo '<div class="card-meta"><span class="meta-cat">Full palm</span><span class="meta-pos">Geometric Items</span></div>';
							echo '<a href="#" class="btn btn-block">VIEW DETAILS</a>';
							echo '</div></article>';
						}
					}
					?>
				</div>
				
				<div class="text-center view-all-wrap" id="mu-pagination-wrapper">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'mehndi-designs' ) ); ?>" class="btn-more">Show more &rarr;</a>
				</div>
			</div>
		</section>

		<!-- 6. Restored FAQs -->
		<section class="section-faqs">
			<div class="container">
				<div class="section-title text-center">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'mehndi-universe' ); ?></h2>
				</div>
				<div class="faq-container">
					<?php 
					if( function_exists('get_field') ) {
						for( $i = 1; $i <= 4; $i++ ) {
							$q = get_field('faq_' . $i . '_q');
							$a = get_field('faq_' . $i . '_a');
							if( $q && $a ) {
								echo '<details class="faq-item">';
								echo '<summary class="faq-question">' . esc_html( $q ) . '</summary>';
								echo '<div class="faq-answer">' . wp_kses_post( $a ) . '</div>';
								echo '</details>';
							}
						}
					}
					?>
				</div>
			</div>
		</section>

		<!-- 7. Restored Why Choose Us -->
		<section class="section-why-us">
			<div class="container">
				<div class="section-title text-center">
					<h2><?php esc_html_e( 'Why Choose Mehndi Universe', 'mehndi-universe' ); ?></h2>
				</div>
				<div class="why-us-grid">
					<?php 
					if( function_exists('get_field') ) {
						for( $i = 1; $i <= 3; $i++ ) {
							$title = get_field('why_' . $i . '_title');
							$desc = get_field('why_' . $i . '_desc');
							if( $title ) {
								echo '<div class="why-us-card">';
								echo '<h3 class="why-us-title">' . esc_html( $title ) . '</h3>';
								if( $desc ) echo '<p class="why-us-desc">' . wp_kses_post( $desc ) . '</p>';
								echo '</div>';
							}
						}
					}
					?>
				</div>
			</div>
		</section>

	</main><!-- #main -->

<?php
get_footer();
