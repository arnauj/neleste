<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<?php wp_head(); ?>
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4404040639011595" crossorigin="anonymous"></script>
	<meta name="DCE67F94" content="a9d34fb66d81367590fdd5337324233a" />
	<script type="text/javascript" src="http://de.anunciospatrocinados.com/a9d34fb66d81367590fdd5337324233a/5F4E0764/anunciospatrocinados.js"></script>
	<script type="text/javascript">if(typeof ANUNCIOS_EXP__==='function'){ANUNCIOS_EXP__(250, 800, 1, '');}</script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Saltar al contenido</a>
<div class="outer" id="top">
	<?php do_action('cpotheme_before_wrapper'); ?>
	<div class="wrapper">
		<header id="header" class="site-header">
			<div class="container site-header-inner">
				<?php cpotheme_logo(); ?>
				<?php
				$nl_menu = has_nav_menu('top_menu') ? 'top_menu' : (has_nav_menu('main_menu') ? 'main_menu' : '');
				if($nl_menu): ?>
				<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
					<span class="nav-toggle-bars" aria-hidden="true"></span>
					<span class="screen-reader-text">Menú</span>
				</button>
				<nav id="site-nav" class="site-nav" aria-label="Menú principal">
					<?php wp_nav_menu(array(
						'theme_location' => $nl_menu,
						'container'      => false,
						'menu_class'     => 'site-nav-list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)); ?>
				</nav>
				<?php endif; ?>
			</div>
		</header>
		<?php do_action('cpotheme_before_main'); ?>
