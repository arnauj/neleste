<?php
/**
 * Enlaces patrocinados (eXponsor) y BackLinks.
 */

defined('ABSPATH') || exit;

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
