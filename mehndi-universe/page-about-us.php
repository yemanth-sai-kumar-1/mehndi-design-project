<?php
/**
 * Template Name: About Us
 *
 * @package Mehndi_Universe
 */

get_header();
?>

	<main id="primary" class="site-main page-about-us">

		<?php while ( have_posts() ) : the_post(); ?>
			
			<header class="page-header text-center">
				<div class="container">
					<h1 class="page-title"><?php the_title(); ?></h1>
				</div>
			</header>

			<div class="container page-content-container">
				<!-- Standard Content (Gutenberg/Classic) -->
				<div class="entry-content about-content">
					<?php the_content(); ?>
				</div>
				
				<!-- Dummy About Specific Section -->
				<div class="about-grid">
					<div class="about-text">
						<h2>Our Mission</h2>
						<p>To provide the most beautiful, high-quality mehndi designs to inspire artists and brides worldwide.</p>
					</div>
					<div class="about-image">
						<img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=800&h=800" alt="Mehndi Artist at Work">
					</div>
				</div>
			</div>

		<?php endwhile; ?>

	</main><!-- #main -->

<?php
get_footer();
