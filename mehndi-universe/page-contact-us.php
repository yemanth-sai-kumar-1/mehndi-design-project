<?php
/**
 * Template Name: Contact Us
 *
 * @package Mehndi_Universe
 */

get_header();

// Get ACF Fields
$email = function_exists('get_field') ? get_field('contact_email') : '';
$phone = function_exists('get_field') ? get_field('contact_phone') : '';
$address = function_exists('get_field') ? get_field('contact_address') : '';
?>

	<main id="primary" class="site-main page-contact-us">

		<?php while ( have_posts() ) : the_post(); ?>
			
			<header class="page-header text-center">
				<div class="container">
					<h1 class="page-title"><?php the_title(); ?></h1>
				</div>
			</header>

			<div class="container page-content-container">
				
				<div class="contact-grid">
					
					<div class="contact-info">
						<h2>Get in Touch</h2>
						<p>We'd love to hear from you. Reach out to us using the details below or fill out the form.</p>
						
						<ul class="contact-details-list">
							<?php if($email): ?>
								<li><strong>Email:</strong> <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
							<?php endif; ?>
							<?php if($phone): ?>
								<li><strong>Phone:</strong> <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></li>
							<?php endif; ?>
							<?php if($address): ?>
								<li><strong>Address:</strong><br> <?php echo wp_kses_post(wpautop($address)); ?></li>
							<?php endif; ?>
						</ul>
					</div>

					<div class="contact-form-area">
						<!-- Typically you'd use Contact Form 7, WPForms, or a custom form processing script here -->
						<!-- This is a placeholder for the form output -->
						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</div>

				</div>

			</div>

		<?php endwhile; ?>

	</main><!-- #main -->

<?php
get_footer();
