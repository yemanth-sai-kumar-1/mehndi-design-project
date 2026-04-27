<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Mehndi_Universe
 */

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found text-center">
			<div class="container">
				<header class="page-header">
					<h1 class="page-title error-title">404</h1>
					<h2><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'mehndi-universe' ); ?></h2>
				</header><!-- .page-header -->

				<div class="page-content error-content">
					<p><?php esc_html_e( 'It looks like nothing was found at this location. Perhaps return to the home page or try a search?', 'mehndi-universe' ); ?></p>
					
					<div class="error-actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn"><?php esc_html_e( 'Go to Home', 'mehndi-universe' ); ?></a>
					</div>
					
					<div class="error-search">
						<?php get_search_form(); ?>
					</div>
				</div><!-- .page-content -->
			</div>
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
