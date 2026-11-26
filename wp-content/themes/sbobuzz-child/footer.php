<?php
/**
 * Premium agency footer — preserves links, copyright, and contact details.
 *
 * @package sbobuzz-child
 */
?>
	<footer id="colophon" class="site-footer sbo-footer" role="contentinfo">
		<div class="section-footer sbo-footer__main">
			<div class="container sbo-footer__grid">
				<div class="sbo-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sbo-footer__logo-link" rel="home">
						<?php if ( has_custom_logo() ) : ?>
							<?php
							$logo_id  = get_theme_mod( 'custom_logo' );
							$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
							?>
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="sbo-footer__logo" width="200" height="61" />
						<?php else : ?>
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="sbo-footer__logo" width="200" height="61" />
						<?php endif; ?>
					</a>
					<p class="sbo-footer__tagline">
						<?php esc_html_e( 'SBO Buzz helps business owners enhance their business\'s online presence across reputation websites and through the use of social media.', 'sbobuzz' ); ?>
					</p>
					<div class="social-icons sbo-footer__social">
						<a href="https://www.facebook.com/SBO-Buzz-468991859969451/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/facebook.png' ); ?>" alt="" width="28" height="28" />
						</a>
						<a href="https://twitter.com/SBOBuzz" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/tweeter.png' ); ?>" alt="" width="28" height="28" />
						</a>
						<a href="https://www.linkedin.com/company/sbo-buzz" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/linked-in.png' ); ?>" alt="" width="28" height="28" />
						</a>
						<a href="https://g.page/r/CSozne2W5gSrEAg/" target="_blank" rel="noopener noreferrer" aria-label="Google Business">
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/google-plus.png' ); ?>" alt="" width="28" height="28" />
						</a>
					</div>
				</div>

				<div class="sbo-footer__col">
					<h3 class="sbo-footer__heading"><?php esc_html_e( 'Explore', 'sbobuzz' ); ?></h3>
					<div class="footer-links sbo-footer__links">
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-menu',
							'menu_id'        => 'footer-menu',
							'menu_class'     => '',
							'container'      => 'div',
							'container_class'=> 'menu-footermenu-container',
							'depth'          => 1,
							'fallback_cb'    => 'sbobuzz_child_footer_fallback',
						) );
						?>
					</div>
				</div>

				<div class="sbo-footer__col">
					<h3 class="sbo-footer__heading"><?php esc_html_e( 'Services', 'sbobuzz' ); ?></h3>
					<ul class="sbo-footer__list">
						<li><a href="<?php echo esc_url( home_url( '/grow-with-digital-marketing/' ) ); ?>"><?php esc_html_e( 'Digital Marketing', 'sbobuzz' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/website-developmeint/' ) ); ?>"><?php esc_html_e( 'Website Development', 'sbobuzz' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/optimize-your-website/' ) ); ?>"><?php esc_html_e( 'Search Engine Optimization', 'sbobuzz' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/content-marketing/' ) ); ?>"><?php esc_html_e( 'Content Marketing', 'sbobuzz' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/ppc-marketing/' ) ); ?>"><?php esc_html_e( 'PPC Marketing', 'sbobuzz' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/social-media-marketing/' ) ); ?>"><?php esc_html_e( 'Social Media Marketing', 'sbobuzz' ); ?></a></li>
					</ul>
				</div>

				<div class="sbo-footer__col sbo-footer__contact">
					<h3 class="sbo-footer__heading"><?php esc_html_e( 'Contact', 'sbobuzz' ); ?></h3>
					<ul class="sbo-footer__list">
						<li><a href="tel:3127254574">312-725-4574</a></li>
						<li><a href="mailto:info@sbobuzz.com">info@sbobuzz.com</a></li>
						<li>1200 N Ashland Ave, STE 203<br>Chicago, IL 60622</li>
					</ul>
					<a class="sbo-footer__cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">
						<?php esc_html_e( 'Get Started', 'sbobuzz' ); ?>
					</a>
				</div>
			</div>

			<div class="container sbo-footer__bottom">
				<div class="copy-right">
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> SBO Buzz. All rights reserved.
				</div>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php
	$sbo_widgets = get_stylesheet_directory() . '/template-parts/site-widgets.php';
	if ( file_exists( $sbo_widgets ) ) {
		require $sbo_widgets;
	}
?>
<?php wp_footer(); ?>
</body>
</html>
