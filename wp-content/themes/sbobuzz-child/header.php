<?php
/**
 * Premium dense agency header — single compact bar.
 * Preserves logo, menus, phone, partner badge, social links.
 *
 * @package sbobuzz-child
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'sbobuzz' ); ?></a>

	<header id="masthead" class="header sbo-header sbo-header--dense clearfix" role="banner">
		<div class="container sbo-header__bar">
			<div class="site-branding logo sbo-header__brand">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/logo.png' ); ?>" class="custom-logo" alt="<?php bloginfo( 'name' ); ?>" width="285" height="87" />
					</a>
					<?php
				}
				?>
			</div>

			<nav id="site-navigation" class="main-navigation sbo-nav" aria-label="<?php esc_attr_e( 'Primary', 'sbobuzz' ); ?>">
				<button class="menu-toggle sbo-nav__toggle" aria-controls="primary-menu" aria-expanded="false" type="button">
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sbobuzz' ); ?></span>
					<span></span>
					<span></span>
					<span></span>
				</button>
				<?php
				wp_nav_menu( array(
					'theme_location'  => 'menu-1',
					'menu_id'         => 'primary-menu',
					'menu_class'      => 'menu sbo-nav__menu',
					'container'       => 'div',
					'container_class' => 'menu-primary-container',
					'fallback_cb'     => false,
				) );
				?>
			</nav>

			<div class="sbo-header__actions">
				<div id="partner-badge" class="sbo-header__badge">
					<a href="https://www.google.com/partners/agency?id=9059236998" target="_blank" rel="noopener noreferrer">
						<img src="https://www.gstatic.com/partners/badge/images/2021/PartnerBadgeClickable.svg" alt="Google Partner" width="80" height="80" />
					</a>
				</div>

				<span class="formatted-no sbo-header__phone">
					<a href="tel:18001234567" id="number_link">312-725-4574</a>
				</span>

				<div class="social-icons clearfix sbo-header__social">
					<a href="https://www.facebook.com/SBO-Buzz-468991859969451/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/facebook.png' ); ?>" alt="Facebook" width="32" height="32" />
					</a>
					<a href="https://twitter.com/SBOBuzz" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/tweeter.png' ); ?>" alt="Twitter" width="32" height="32" />
					</a>
					<a href="https://www.linkedin.com/company/sbo-buzz" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/linked-in.png' ); ?>" alt="LinkedIn" width="32" height="32" />
					</a>
					<a href="https://g.page/r/CSozne2W5gSrEAg/" target="_blank" rel="noopener noreferrer" aria-label="Google Business">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/images/google-plus.png' ); ?>" alt="Google Business" width="32" height="32" />
					</a>
				</div>

				<a class="sbo-header__cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">
					<?php esc_html_e( 'Contact Us', 'sbobuzz' ); ?>
				</a>
			</div>
		</div>
	</header>
