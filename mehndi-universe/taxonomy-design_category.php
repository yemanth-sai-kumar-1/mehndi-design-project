<?php
/**
 * The template for displaying design category archives
 *
 * @package Mehndi_Universe
 */

get_header();

$term = get_queried_object();
?>

	<main id="primary" class="site-main">

		<!-- Archive Banner -->
		<header class="archive-header">
			<div class="container text-center">
				<h1 class="archive-title"><?php echo esc_html( $term->name ); ?> <?php esc_html_e('Designs', 'mehndi-universe'); ?></h1>
				<?php if ( $term->description ) : ?>
					<div class="archive-description">
						<?php echo wp_kses_post( wpautop( $term->description ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</header>

		<!-- Archive Search / Filter UI -->
		<section class="section-search archive-search" style="border-bottom: 1px solid var(--mu-border);">
			<div class="container">
				<div class="search-wrap">
					<!-- Passes current term ID to JS via data attribute for filtering -->
					<input type="text" id="mu-live-search" class="search-input" data-term="<?php echo esc_attr($term->term_id); ?>" placeholder="<?php echo esc_attr( sprintf( __('Search %s designs...', 'mehndi-universe'), $term->name ) ); ?>" autocomplete="off">
					<button class="search-submit">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</button>
				</div>
				<!-- Clear Search button (hidden by default) -->
				<div class="text-center">
					<button id="mu-clear-search" class="btn btn-outline hidden" style="margin-top:1rem; padding:0.5rem 1rem; font-size:0.8rem;">&larr; Clear Search</button>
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
