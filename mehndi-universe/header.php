<?php
/**
 * The header for our theme
 *
 * @package Mehndi_Universe
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'mehndi-universe' ); ?></a>

	<!-- Top Promotional Bar -->
	<div class="top-bar">
		<?php esc_html_e('Free Shipping. Delivery from 1-4 business days.', 'mehndi-universe'); ?> <a href="#"><?php esc_html_e('Know More', 'mehndi-universe'); ?></a>
	</div>

	<header id="masthead" class="site-header">
		<div class="container header-inner">
			
			<div class="site-branding">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-title"><?php bloginfo( 'name' ); ?></a>
			</div>

			<div class="header-nav-wrap">
				<nav id="site-navigation" class="main-nav">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
				
				<button id="menu-toggle" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle-icon"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'mehndi-universe' ); ?></span>
				</button>
			</div>

		</div>
	</header>
