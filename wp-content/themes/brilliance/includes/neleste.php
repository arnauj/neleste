<?php
/**
 * Personalización de Neleste sobre el tema Brilliance.
 *
 * Se carga ANTES del core del tema: las funciones del core están envueltas en
 * `if(!function_exists())`, así que las definidas aquí las sustituyen.
 */

defined('ABSPATH') || exit;

define('NELESTE_THEME_VERSION', '2.0.0');

/* -------------------------------------------------------------------------
 * Viewport: permitir zoom (accesibilidad en móvil).
 * ---------------------------------------------------------------------- */
function cpotheme_viewport(){
	echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">' . "\n";
	echo '<meta name="theme-color" content="#0f172a">' . "\n";
}
add_action('wp_head', 'cpotheme_viewport', 1);

/* -------------------------------------------------------------------------
 * Logo
 * ---------------------------------------------------------------------- */
function neleste_logo_mark($size = 40){
	$size = (int) $size;
	return '<svg class="brand-mark" width="' . $size . '" height="' . $size . '" viewBox="0 0 64 64" aria-hidden="true" focusable="false">'
		. '<defs><linearGradient id="nl-grad" x1="0" y1="0" x2="1" y2="1">'
		. '<stop offset="0" stop-color="#6366f1"/><stop offset="1" stop-color="#06b6d4"/></linearGradient></defs>'
		. '<rect width="64" height="64" rx="16" fill="url(#nl-grad)"/>'
		. '<path d="M19 45V19l26 26V19" fill="none" stroke="#fff" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path d="M51 6.5l1.9 4.6 4.6 1.9-4.6 1.9L51 19.5l-1.9-4.6-4.6-1.9 4.6-1.9z" fill="#fff"/>'
		. '</svg>';
}

function cpotheme_logo($width = 0, $height = 0){
	$tag  = (is_front_page() && is_home()) ? 'h1' : 'div';
	$name = esc_html(get_bloginfo('name'));
	echo '<' . $tag . ' class="brand">'
		. '<a class="brand-link" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr($name) . ', inicio">'
		. neleste_logo_mark(40)
		. '<span class="brand-name">' . esc_html(strtolower($name)) . '<span class="brand-dot">.</span></span>'
		. '</a></' . $tag . '>';
}

/* Favicons */
function neleste_favicons(){
	if(has_site_icon()) return;
	$uri = get_template_directory_uri() . '/images';
	echo '<link rel="icon" href="' . esc_url($uri . '/favicon.svg') . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url($uri . '/favicon-32.png') . '" sizes="32x32" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url($uri . '/apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'neleste_favicons', 2);

/* -------------------------------------------------------------------------
 * Pie de página
 * ---------------------------------------------------------------------- */
function cpotheme_footer(){
	echo '<div class="footer-content">&copy; ' . esc_html(get_bloginfo('name')) . ' ' . esc_html(date('Y')) . '</div>';
}

/* -------------------------------------------------------------------------
 * Estilos y scripts
 * ---------------------------------------------------------------------- */
function neleste_assets(){
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style('neleste', $uri . '/assets/css/neleste.css', array('cpotheme-base', 'cpotheme-main'), filemtime($dir . '/assets/css/neleste.css'));
	wp_enqueue_script('neleste', $uri . '/assets/js/neleste.js', array(), filemtime($dir . '/assets/js/neleste.js'), array('strategy' => 'defer', 'in_footer' => true));
}
add_action('wp_enqueue_scripts', 'neleste_assets', 20);

/* Usamos la pila de fuentes del sistema: sin peticiones a Google Fonts
 * (más rápido en móvil y sin enviar datos de visitantes a terceros). */
add_filter('style_loader_tag', function($tag, $handle){
	return (strpos($handle, 'cpotheme-font-') === 0) ? '' : $tag;
}, 10, 2);

/* Fuera los emojis heredados (script + estilos innecesarios). */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');

/* -------------------------------------------------------------------------
 * Seguridad
 * ---------------------------------------------------------------------- */
remove_action('wp_head', 'wp_generator');      // No anunciar la versión de WP
add_filter('the_generator', '__return_empty_string');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
add_filter('xmlrpc_enabled', '__return_false'); // XML-RPC desactivado (fuerza bruta / pingback DDoS)
add_filter('wp_headers', function($headers){
	unset($headers['X-Pingback']);
	return $headers;
});

/* Evitar enumeración de usuarios vía ?author=N y REST /wp/v2/users para anónimos */
add_action('template_redirect', function(){
	if(!is_admin() && isset($_GET['author']) && !current_user_can('list_users')){
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}
});
add_filter('rest_endpoints', function($endpoints){
	if(!is_user_logged_in()){
		unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)']);
	}
	return $endpoints;
});

/* Mensaje de error de login genérico */
add_filter('login_errors', function(){ return 'Usuario o contraseña incorrectos.'; });

/* -------------------------------------------------------------------------
 * Monetización (eXponsor + BackLinks). Mismo comportamiento que antes, pero
 * con tiempo de espera corto para que un servicio lento no bloquee la web.
 * ---------------------------------------------------------------------- */
function neleste_backlinks($key, $new_window = '1'){
	$scheme = is_ssl() ? 'https://' : 'http://';
	$host   = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : parse_url(home_url(), PHP_URL_HOST);
	$uri    = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$query  = 'LinkUrl=' . urlencode($scheme . $host . $uri)
		. '&Key=' . urlencode($key)
		. '&OpenInNewWindow=' . urlencode($new_window);

	$response = wp_remote_get('http://www.backlinks.com/engine.php?' . $query, array('timeout' => 4, 'redirection' => 2));
	if(is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) return '';
	return wp_remote_retrieve_body($response);
}

function neleste_exponsor_links(){
	$file = ABSPATH . 'a9d933C203F/eXponsor.class.inc.php';
	if(!is_readable($file)) return '';

	$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : parse_url(home_url(), PHP_URL_HOST);
	$uri  = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$path = strtok($uri, '?');
	if($path === false) $path = '/';
	$cache_key = 'nl_exp_' . md5($host . $path);

	$ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
	$bypass = isset($_GET['exponsor_nocache']) || (stripos($ua, 'exponsor') !== false);

	if(!$bypass){
		$cached = get_transient($cache_key);
		if($cached !== false) return (string) $cached;
	}

	require_once $file;
	if(!class_exists('eXponsor')) return '';
	$exponsor = new eXponsor();
	$html = (string) $exponsor->pinta_enlaces();

	if(!$bypass){
		set_transient($cache_key, $html, $html !== '' ? HOUR_IN_SECONDS : 15 * MINUTE_IN_SECONDS);
	}
	return $html;
}

/* -------------------------------------------------------------------------
 * El tema está personalizado: no consultar actualizaciones en wordpress.org
 * (una actualización sobrescribiría el diseño y la monetización).
 * ---------------------------------------------------------------------- */
add_filter('http_request_args', function($args, $url){
	if(strpos($url, 'api.wordpress.org/themes/update-check') !== false && !empty($args['body']['themes'])){
		$themes = json_decode($args['body']['themes'], true);
		if(is_array($themes)){
			unset($themes['themes'][get_template()]);
			$args['body']['themes'] = wp_json_encode($themes);
		}
	}
	return $args;
}, 10, 2);

// Traducción al castellano del tema: se carga explícitamente desde
// wp-content/languages/themes/ para que no dependa de la ruta interna del tema.
add_action('after_setup_theme', function(){
	$mo = WP_LANG_DIR . '/themes/brilliance-' . determine_locale() . '.mo';
	if (is_readable($mo)) {
		unload_textdomain('brilliance');
		load_textdomain('brilliance', $mo);
	}
}, 20);

/* -------------------------------------------------------------------------
 * Enlazado interno SEO: artículos relacionados por etiquetas o categorías
 * ---------------------------------------------------------------------- */
function neleste_articulos_relacionados($limit = 4){
	$post_id = get_the_ID();
	if(!$post_id) return;

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $limit,
		'post__not_in'        => array($post_id),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$tags = wp_get_post_tags($post_id, array('fields' => 'ids'));
	$cats = wp_get_post_categories($post_id);

	$q = null;
	if(!empty($tags)){
		$q = new WP_Query(array_merge($args, array('tag__in' => $tags)));
	}
	if((!$q || !$q->have_posts()) && !empty($cats)){
		$q = new WP_Query(array_merge($args, array('category__in' => $cats)));
	}
	if(!$q || !$q->have_posts()) return;

	echo '<nav class="nl-related" aria-label="Artículos relacionados">';
	echo '<header class="nl-related__head"><h2 class="nl-related__title">Artículos relacionados</h2></header>';
	echo '<ul class="nl-related__list">';
	while($q->have_posts()){
		$q->the_post();
		$cat = get_the_category();
		$cat_name = !empty($cat) ? $cat[0]->name : '';
		$fecha = get_the_date('j \d\e M, Y');
		echo '<li class="nl-related__item">';
		echo '<a class="nl-related__link" href="' . esc_url(get_permalink()) . '">';
		echo '<span class="nl-related__top">';
		if($cat_name) echo '<span class="nl-related__cat">' . esc_html($cat_name) . '</span>';
		echo '<svg class="nl-related__arrow" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>';
		echo '</span>';
		echo '<span class="nl-related__name">' . esc_html(get_the_title()) . '</span>';
		echo '<span class="nl-related__meta">' . esc_html($fecha) . '</span>';
		echo '</a></li>';
	}
	echo '</ul></nav>';
	wp_reset_postdata();
}

require_once __DIR__ . '/comentarios.php';

/* Imagen destacada: en los artículos con portada animada dentro del contenido no
 * se repite la versión estática (sí se usa en los listados). */
function cpotheme_postpage_image(){
	if(!has_post_thumbnail()) return;
	if(!is_singular('post')){
		echo '<a href="' . esc_url(get_permalink()) . '" title="' . esc_attr(sprintf('Ir a %s', the_title_attribute('echo=0'))) . '" rel="bookmark">';
		the_post_thumbnail('large', array('loading' => 'lazy'));
		echo '</a>';
	}elseif(strpos(get_post_field('post_content'), 'nl-news-hero') === false){
		the_post_thumbnail();
	}
}
