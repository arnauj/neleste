<section id="slider" class="hero">
	<div class="container hero-inner">
		<p class="hero-kicker">Blog de desarrollo</p>
		<p class="hero-title"><?php echo esc_html(get_bloginfo('description') ?: 'Información sobre desarrollo web'); ?></p>
		<p class="hero-text">Tutoriales y notas prácticas sobre programación, Linux, Git, bases de datos y desarrollo web y móvil.</p>
		<div class="hero-actions">
			<a class="btn btn-primary" href="#main">Leer artículos</a>
			<a class="btn btn-ghost" href="<?php echo esc_url(get_feed_link()); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.2 21.4a2.2 2.2 0 1 1 0-4.4 2.2 2.2 0 0 1 0 4.4ZM3.8 10.6v3a6.6 6.6 0 0 1 6.6 6.6h3a9.6 9.6 0 0 0-9.6-9.6Zm0-6v3a12.6 12.6 0 0 1 12.6 12.6h3A15.6 15.6 0 0 0 3.8 4.6Z"/></svg>
				Suscríbete (RSS)
			</a>
		</div>
	</div>
</section>
