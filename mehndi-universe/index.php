<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @package Mehndi_Universe
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header text-center" style="background: var(--mu-primary); color: #fff; padding: var(--mu-spacing-lg) 0; margin-bottom: var(--mu-spacing-md);">
				<div class="container">
					<h1 class="page-title">
						<?php
						if ( is_home() && ! is_front_page() ) {
							single_post_title();
						} else {
							esc_html_e( 'Latest Updates', 'mehndi-universe' );
						}
						?>
					</h1>
				</div>
			</header>

			<div class="container">
				<div class="design-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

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

			<div class="container text-center" style="padding: var(--mu-spacing-xl) 0;">
				<h2><?php esc_html_e( 'Nothing Found', 'mehndi-universe' ); ?></h2>
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'mehndi-universe' ); ?></p>
				<?php get_search_form(); ?>
			</div>

		<?php endif; ?>

	</main><!-- #main -->

<?php
get_footer();
