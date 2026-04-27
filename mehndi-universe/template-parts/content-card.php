<?php
/**
 * Template part for displaying mehndi design cards
 * Match Mehndi Muse aesthetic perfectly.
 *
 * @package Mehndi_Universe
 */

$difficulty = function_exists('get_field') ? get_field('difficulty_level') : '';
$position   = function_exists('get_field') ? get_field('hand_position') : '';

$terms = get_the_terms( get_the_ID(), 'design_category' );
$cat_name = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'design-card' ); ?>>
	
	<div class="card-image-wrap">
		<a href="<?php the_permalink(); ?>">
			<?php
			$thumb_id = get_post_thumbnail_id();
			if ( $thumb_id ) {
				// Output WebP compatible picture element, lazy loaded
				echo mu_get_picture_element( $thumb_id, 'mehndi_mobile_port', '', false );
			} else {
				// Dummy image fallback matching HTML structure
				echo '<picture>';
				echo '<source srcset="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=500" type="image/webp">';
				echo '<img src="https://images.unsplash.com/photo-1596403063852-c6251b655bb5?auto=format&fit=crop&q=80&w=400&h=500" alt="Dummy Mehndi Design" width="400" height="500" loading="lazy" decoding="async">';
				echo '</picture>';
			}
			?>
		</a>
	</div>
	
	<div class="card-content">
		<h3 class="card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<div class="card-meta">
			<?php if ( $cat_name ) : ?>
				<span class="meta-cat"><?php echo esc_html( $cat_name ); ?></span>
			<?php endif; ?>
			<?php if ( $position ) : ?>
				<span class="meta-pos"><?php echo esc_html( $position ); ?></span>
			<?php endif; ?>
		</div>
		
		<a href="<?php the_permalink(); ?>" class="btn btn-block"><?php esc_html_e( 'VIEW DETAILS', 'mehndi-universe' ); ?></a>
	</div>
	
</article>
