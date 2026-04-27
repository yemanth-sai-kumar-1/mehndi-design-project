<?php
/**
 * The template for displaying all single mehndi designs
 * Matches the requested aesthetic: Hero Image -> Title -> Description -> Extra Images -> Details Grid
 *
 * @package Mehndi_Universe
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Fetch ACF fields
	$style              = function_exists('get_field') ? get_field('design_style') : '';
	$position           = function_exists('get_field') ? get_field('hand_position') : 'Full Arm and Hand';
	$difficulty         = function_exists('get_field') ? get_field('difficulty_level') : 'Intricate / Professional';
	$app_time           = function_exists('get_field') ? get_field('application_time') : '2 - 3 Hours';
	$desc               = function_exists('get_field') ? get_field('design_description') : 'The mommont design designes intricate floral patterns, geometric elements, and flowing vines. It highlights the elegance of your hand and arm.';
	
	// Get primary category name
	$terms = get_the_terms( get_the_ID(), 'design_category' );
	$cat_name = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : 'Bridal';

	// Extra mobile images
	$mobile_img_1 = function_exists('get_field') ? get_field('mobile_image_one') : false;
	$mobile_img_2 = function_exists('get_field') ? get_field('mobile_image_two') : false;
	?>

	<main id="primary" class="site-main">
		<div class="container single-container">
			
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-design-article' ); ?>>
				
				<!-- Mobile view: 1 Column, Desktop: 2 Columns -->
				<div class="single-layout">
					
					<!-- Left Side (Hero Image) -->
					<div class="single-hero-image">
						<?php 
						$hero_id = get_post_thumbnail_id();
						if ( $hero_id ) {
							// Eager load the LCP image
							echo mu_get_picture_element( $hero_id, 'mehndi_mobile_port', '', true );
						} else {
							// Dummy image fallback matching HTML structure
							echo '<picture>';
							echo '<source srcset="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=800&h=1200" type="image/webp">';
							echo '<img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=800&h=1200" alt="Dummy Hero Mehndi Design" class="main-hero-img" width="800" height="1200" loading="eager" fetchpriority="high">';
							echo '</picture>';
						}
						?>
					</div>

					<!-- Right Side (Content) -->
					<div class="single-content-wrapper">
						<h1 class="single-title"><?php the_title(); ?></h1>
						
						<div class="single-description">
							<p><?php echo wp_kses_post( $desc ); ?></p>
						</div>

						<!-- Extra Images (Inserted BEFORE design details as requested) -->
						<div class="single-extra-images">
							<?php if ( $mobile_img_1 ) : ?>
								<div class="extra-img-box">
									<?php echo mu_get_picture_element( $mobile_img_1, 'mehndi_mobile_port', '', false ); ?>
									<div class="extra-img-caption">Matching Foot Design Detail</div>
								</div>
							<?php else: ?>
								<!-- Dummy fallback -->
								<div class="extra-img-box">
									<picture>
										<source srcset="https://images.unsplash.com/photo-1601666699665-27a1a47df128?auto=format&fit=crop&q=80&w=400&h=600" type="image/webp">
										<img src="https://images.unsplash.com/photo-1601666699665-27a1a47df128?auto=format&fit=crop&q=80&w=400&h=600" alt="Dummy Extra" width="400" height="600" loading="lazy" decoding="async">
									</picture>
									<div class="extra-img-caption">Matching Foot Design Detail</div>
								</div>
							<?php endif; ?>

							<?php if ( $mobile_img_2 ) : ?>
								<div class="extra-img-box">
									<?php echo mu_get_picture_element( $mobile_img_2, 'mehndi_mobile_port', '', false ); ?>
									<div class="extra-img-caption">Closer Wrist Detail</div>
								</div>
							<?php else: ?>
								<!-- Dummy fallback -->
								<div class="extra-img-box">
									<picture>
										<source srcset="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=600" type="image/webp">
										<img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=600" alt="Dummy Extra 2" width="400" height="600" loading="lazy" decoding="async">
									</picture>
									<div class="extra-img-caption">Closer Wrist Detail</div>
								</div>
							<?php endif; ?>
						</div>

						<!-- Details Grid -->
						<div class="details-grid">
							<div class="detail-box">
								<div class="detail-icon">🏵️</div>
								<h4 class="detail-label">Style</h4>
								<span class="detail-val"><?php echo esc_html($cat_name); ?></span>
							</div>
							<div class="detail-box">
								<div class="detail-icon">🖐️</div>
								<h4 class="detail-label">Hand Position</h4>
								<span class="detail-val"><?php echo esc_html($position); ?></span>
							</div>
							<div class="detail-box">
								<div class="detail-icon">💠</div>
								<h4 class="detail-label">Style (Variant)</h4>
								<span class="detail-val">Geometric Elements</span>
							</div>
							<div class="detail-box">
								<div class="detail-icon">💍</div>
								<h4 class="detail-label">Difficulty Level</h4>
								<span class="detail-val"><?php echo esc_html($difficulty); ?></span>
							</div>
							<div class="detail-box">
								<div class="detail-icon">🖌️</div>
								<h4 class="detail-label">Difficulty Level (Variant)</h4>
								<span class="detail-val">Professional Application</span>
							</div>
							<div class="detail-box">
								<div class="detail-icon">⏳</div>
								<h4 class="detail-label">Application Time</h4>
								<span class="detail-val"><?php echo esc_html($app_time); ?></span>
							</div>
						</div>

						<!-- Back Button -->
						<div class="single-action">
							<?php
							if ( !empty($terms) && ! is_wp_error( $terms ) ) {
								$back_link = get_term_link($terms[0]);
							} else {
								$back_link = get_post_type_archive_link( 'mehndi-designs' );
							}
							?>
							<a href="<?php echo esc_url( $back_link ); ?>" class="btn">Back to <?php echo esc_html($cat_name); ?> Designs</a>
						</div>

					</div>
				</div>

			</article>

		</div>
	</main>

<?php
endwhile; // End of the loop.

get_footer();
