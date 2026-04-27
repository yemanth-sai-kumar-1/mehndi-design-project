<?php
/**
 * Custom template tags for this theme
 *
 * @package Mehndi_Universe
 */

/**
 * Outputs a <picture> element for responsive images with WebP support.
 * 
 * @param int    $attachment_id The attachment ID.
 * @param string $size          The image size.
 * @param string $alt           Custom alt text.
 * @param bool   $eager_load    Whether to eager load the image (for LCP).
 */
function mu_get_picture_element( $attachment_id, $size = 'full', $alt = '', $eager_load = false ) {
	if ( ! $attachment_id ) {
		return '';
	}

	$img_src = wp_get_attachment_image_url( $attachment_id, $size );
	if ( ! $img_src ) {
		return '';
	}

	$meta = wp_get_attachment_metadata( $attachment_id );
	$width = isset( $meta['width'] ) ? $meta['width'] : '';
	$height = isset( $meta['height'] ) ? $meta['height'] : '';

	// If a specific size is requested, try to get its dimensions
	if ( is_string( $size ) && isset( $meta['sizes'][ $size ] ) ) {
		$width = $meta['sizes'][ $size ]['width'];
		$height = $meta['sizes'][ $size ]['height'];
	}

	// Fallback Alt Text
	if ( empty( $alt ) ) {
		$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	}
	
	// If still empty, use the title
	if ( empty( $alt ) ) {
		$alt = get_the_title( $attachment_id );
	}

	$loading_attr = $eager_load ? 'loading="eager" fetchpriority="high"' : 'loading="lazy" decoding="async"';

	// Assuming WebP generation is handled by a plugin (like WebP Express) or server rule.
	// If the server auto-serves webp, we might not strictly need the <source> tag, 
	// but the requirements ask for it specifically.
	
	// A simple way to construct the webp URL assuming a standard extension replacement.
	// In a real production environment, ensure the webp file actually exists.
	$webp_src = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $img_src);
	
	// Output
	$output = '<picture>';
	
	// Only add webp source if it looks like a jpg/png to avoid replacing .webp to .webp.webp
	if ( $webp_src !== $img_src ) {
		$output .= sprintf( '<source srcset="%s" type="image/webp">', esc_url( $webp_src ) );
	}
	
	$output .= sprintf(
		'<img src="%s" alt="%s" width="%s" height="%s" %s>',
		esc_url( $img_src ),
		esc_attr( $alt ),
		esc_attr( $width ),
		esc_attr( $height ),
		$loading_attr
	);
	
	$output .= '</picture>';

	return $output;
}

/**
 * Output JSON-LD Structured Data
 */
function mu_output_json_ld() {
	if ( ! is_singular( 'mehndi-designs' ) ) {
		return;
	}

	$post_id = get_the_ID();
	$thumbnail_id = get_post_thumbnail_id( $post_id );
	
	if ( ! $thumbnail_id ) {
		return; // We need an image for ImageObject schema
	}

	// Get ACF Fields
	$description = function_exists('get_field') ? get_field( 'design_description', $post_id ) : get_the_excerpt();
	$keywords    = function_exists('get_field') ? get_field( 'schema_keywords', $post_id ) : '';

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'ImageObject',
		'name'        => get_the_title(),
		'description' => $description,
		'contentUrl'  => wp_get_attachment_url( $thumbnail_id ),
		'keywords'    => $keywords,
		'author'      => array(
			'@type' => 'Organization',
			'name'  => 'Mehndi Universe',
			'url'   => home_url(),
		),
	);

	echo '<script type="application/ld+json">';
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES );
	echo '</script>' . "\n";
}
add_action( 'wp_head', 'mu_output_json_ld' );

/**
 * Output Canonical Tag Override and Meta Description
 */
function mu_seo_overrides() {
	if ( is_singular( 'mehndi-designs' ) && function_exists('get_field') ) {
		// Canonical URL Override
		$canonical_url = get_field( 'canonical_url_override', get_the_ID() );
		if ( ! empty( $canonical_url ) ) {
			remove_action( 'wp_head', 'rel_canonical' );
			echo '<link rel="canonical" href="' . esc_url( $canonical_url ) . '" />' . "\n";
		}
		
		// Meta Description Override
		$meta_desc = get_field( 'meta_description', get_the_ID() );
		if ( ! empty( $meta_desc ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $meta_desc ) ) . '" />' . "\n";
		}
	}
}
add_action( 'wp_head', 'mu_seo_overrides', 1 );

/**
 * Filter Document Title for SEO Title Override
 */
function mu_seo_title_override( $title ) {
	if ( is_singular( 'mehndi-designs' ) && function_exists('get_field') ) {
		$seo_title = get_field( 'seo_title', get_the_ID() );
		if ( ! empty( $seo_title ) ) {
			return wp_strip_all_tags( $seo_title );
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'mu_seo_title_override', 10 );
