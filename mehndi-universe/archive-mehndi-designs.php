<?php
/**
 * The template for displaying mehndi designs archive
 *
 * @package Mehndi_Universe
 */

get_header();
?>

	<main id="primary" class="site-main">

		<!-- Archive Banner -->
		<header class="archive-header">
			<div class="container text-center">
				<h1 class="archive-title"><?php post_type_archive_title(); ?></h1>
				<div class="archive-description">
					<p><?php esc_html_e('Explore our complete collection of beautiful mehndi designs.', 'mehndi-universe'); ?></p>
				</div>
			</div>
		</header>

		<!-- Archive Search / Filter UI -->
		<section class="section-search archive-search">
			<div class="container">
				<div class="search-wrap">
					<input type="text" id="mu-live-search" class="search-input" placeholder="<?php esc_attr_e( 'Search thousands of designs...', 'mehndi-universe' ); ?>" autocomplete="off">
					<button class="search-submit">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</button>
				</div>
				<!-- Clear Search button (hidden by default) -->
				<div class="text-center">
					<button id="mu-clear-search" class="btn btn-outline btn-clear-search hidden">&larr; <?php esc_html_e('Clear Search', 'mehndi-universe'); ?></button>
				</div>
			</div>
		</section>

		<!-- Archive Grid -->
		<div class="container archive-grid-container">
			<?php if ( have_posts() ) : ?>
				
				<div class="section-title text-left hidden">
					<h2 id="mu-latest-title">Archive</h2>
				</div>

				<div class="design-grid" id="mu-search-results-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<div id="mu-pagination-wrapper" class="pagination">
					<?php
					the_posts_pagination(
						array(
							'prev_text' => '&larr; ' . esc_html__( 'Previous', 'mehndi-universe' ),
							'next_text' => esc_html__( 'Next', 'mehndi-universe' ) . ' &rarr;',
						)
					);
					?>
				</div>

			<?php else : ?>

				<div class="no-results not-found text-center">
					<h2><?php esc_html_e( 'Nothing Found', 'mehndi-universe' ); ?></h2>
					<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'mehndi-universe' ); ?></p>
				</div>

			<?php endif; ?>
		</div>

	</main><!-- #main -->

<?php
get_footer();
