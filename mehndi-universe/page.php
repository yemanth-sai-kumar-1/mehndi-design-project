<?php
/**
 * The template for displaying all pages
 * Default for Privacy Policy, Terms, About Us (if no specific template)
 *
 * @package Mehndi_Universe
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="page-header text-center">
					<div class="container">
						<h1 class="page-title"><?php the_title(); ?></h1>
					</div>
				</header>

				<div class="container page-content-container">
					<div class="entry-content">
						<?php
						the_content();
						?>
					</div>
				</div>
			</article>
			<?php
		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
get_footer();
