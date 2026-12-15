<?php
// Diagnóstico de un solo uso: carga una URL de WordPress y muestra el error fatal real.
// Se sube con nombre aleatorio, exige token y el workflow lo borra al terminar.
if (!isset($_POST['token']) || !hash_equals('__TOKEN__', (string) $_POST['token'])) { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', '0');
define('WP_SANDBOX_SCRAPING', true); // desactiva el modo de recuperación para ver el error
register_shutdown_function(function () {
	$e = error_get_last();
	while (ob_get_level()) ob_end_clean();
	if ($e && in_array($e['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR), true)) {
		$msg = preg_replace('/\s+/', ' ', $e['message']);
		echo "FATAL: {$msg} @ {$e['file']}:{$e['line']}\n";
	} else {
		echo "SIN_ERROR_FATAL\n";
	}
	echo 'PHP ' . PHP_VERSION . ' | WP ' . (isset($GLOBALS['wp_version']) ? $GLOBALS['wp_version'] : '?') . "\n";
});
$_SERVER['REQUEST_URI'] = isset($_POST['u']) ? (string) $_POST['u'] : '/';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
define('WP_USE_THEMES', true);
ob_start();
require __DIR__ . '/wp-blog-header.php';
