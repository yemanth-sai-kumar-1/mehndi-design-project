<?php
/**
 * The template for displaying the footer
 *
 * @package Mehndi_Universe
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="footer-inner">
				
				<div class="footer-brand">
					<h3><?php bloginfo( 'name' ); ?></h3>
					<p><?php esc_html_e('Your Definitive Guide to Every Henna Design in One Beautiful Place, All-curated.', 'mehndi-universe'); ?></p>
				</div>

				<div class="footer-links">
					<h4>Quick Links</h4>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-menu-list',
							'depth'          => 1,
						) );
					} else {
						// Fallback dummy links to match screenshot
						echo '<ul>';
						echo '<li><a href="#">Home</a></li>';
						echo '<li><a href="#">Categories</a></li>';
						echo '<li><a href="#">Browse</a></li>';
						echo '<li><a href="#">Contact Us</a></li>';
						echo '<li><a href="#">Pricing</a></li>';
						echo '</ul>';
					}
					?>
				</div>

				<div class="footer-links">
					<h4>Our Hub</h4>
					<ul>
						<li><a href="#">About</a></li>
						<li><a href="#">Features</a></li>
						<li><a href="#">Press</a></li>
						<li><a href="#">Careers</a></li>
					</ul>
				</div>

				<div class="footer-links">
					<h4>Site Info</h4>
					<ul>
						<li><a href="#">Contact Us</a></li>
						<li><a href="#">Refund Policy</a></li>
						<li><a href="#">Privacy Policy</a></li>
					</ul>
				</div>

			</div>
			
			<div class="footer-bottom">
				<div class="copyright">
					&copy; <?php echo date_i18n( 'Y' ); ?> <?php bloginfo( 'name' ); ?>.
				</div>
				<div class="designer">
					Theme by Antigravity
				</div>
			</div>
		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
