<?php
/**
 * Global header.
 *
 * @package incharge
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#1f2833">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'incharge' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<ul class="topbar__list">
			<li><a href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></li>
			<li><a href="mailto:<?php echo antispambot( esc_attr( ics_opt( 'email' ) ) ); ?>"><?php ics_the_icon( 'mail' ); ?><?php echo antispambot( esc_html( ics_opt( 'email' ) ) ); ?></a></li>
			<li class="topbar__addr"><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( ics_opt( 'map_query' ) ); ?>" target="_blank" rel="noopener"><?php ics_the_icon( 'pin' ); ?><?php echo esc_html( ics_opt( 'address' ) ); ?></a></li>
		</ul>
		<div class="topbar__right">
			<span class="topbar__hours"><?php ics_the_icon( 'clock' ); ?><?php echo esc_html( ics_opt( 'hours_short' ) ); ?></span>
			<span class="topbar__social">
				<?php if ( ics_opt( 'facebook' ) ) : ?>
					<a href="<?php echo esc_url( ics_opt( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php ics_the_icon( 'facebook' ); ?></a>
				<?php endif; ?>
				<?php if ( ics_opt( 'instagram' ) ) : ?>
					<a href="<?php echo esc_url( ics_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php ics_the_icon( 'instagram' ); ?></a>
				<?php endif; ?>
			</span>
		</div>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="scroll-progress" aria-hidden="true"><span></span></div>
	<div class="container site-header__inner">
		<?php ics_logo( 'header' ); ?>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'incharge' ); ?>">
			<div class="primary-nav__head">
				<?php ics_logo( 'header' ); ?>
				<button class="nav-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'incharge' ); ?>" data-nav-close><?php ics_the_icon( 'close' ); ?></button>
			</div>
			<?php ics_primary_menu(); ?>
			<div class="primary-nav__foot">
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span><?php esc_html_e( 'Contact Us', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--white btn--block" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
				<p class="primary-nav__meta"><?php ics_the_icon( 'clock' ); ?><?php echo esc_html( ics_opt( 'hours' ) ); ?></p>
			</div>
		</nav>

		<div class="header-actions">
			<a class="phone-circle" href="<?php echo esc_attr( ics_tel() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call us on %s', 'incharge' ), ics_opt( 'phone' ) ) ); ?>">
				<?php ics_the_icon( 'phone' ); ?>
			</a>
			<a class="btn btn--primary header-cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span><?php esc_html_e( 'Contact Us', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
			<button class="hamburger" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'incharge' ); ?>" data-nav-toggle>
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>
<div class="nav-overlay" data-nav-close hidden></div>

<main id="main" class="site-main h3<?php echo is_front_page() ? '' : ' h3--inner'; ?>">
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
	<symbol id="h3-heart" viewBox="0 0 24 22"><path d="M12 21s-8.5-5.2-10.6-10.4C-.2 6.4 2.5 1.5 7 1.5c2.3 0 3.9 1.3 5 3 1.1-1.7 2.7-3 5-3 4.5 0 7.2 4.9 5.6 9.1C20.5 15.8 12 21 12 21z" fill="currentColor"/></symbol>
</svg>
