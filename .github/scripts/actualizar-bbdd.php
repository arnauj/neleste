<?php
/**
 * Ejecuta la actualización de la base de datos de WordPress (lo mismo que el
 * botón «Actualizar la base de datos de WordPress» de wp-admin/upgrade.php).
 * Lo sube el workflow de despliegue con un nombre aleatorio, lo llama una vez
 * con un token de un solo uso y lo borra. Si la base de datos ya está al día,
 * no cambia nada.
 */
$token = '__TOKEN__';
if (!isset($_POST['token']) || !hash_equals($token, (string) $_POST['token'])) {
    http_response_code(404);
    exit;
}

define('WP_INSTALLING', true);
require __DIR__ . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';

header('Content-Type: text/plain; charset=utf-8');
nocache_headers();
@set_time_limit(0);
@ignore_user_abort(true);

global $wpdb, $wp_db_version, $wp_version;

$leer = function () use ($wpdb) {
    return (int) $wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name = 'db_version'");
};

if (!is_blog_installed()) {
    http_response_code(500);
    exit("ERROR: WordPress no está instalado en esta base de datos\n");
}

$antes = $leer();
echo "WordPress {$wp_version} | PHP " . PHP_VERSION . "\n";
echo "db_version antes: {$antes} | requerida: {$wp_db_version}\n";

if ($antes > (int) $wp_db_version) {
    // La base de datos es más nueva que el código: no se toca.
    http_response_code(500);
    exit("ERROR: la base de datos es más nueva que el código desplegado\n");
}

if ($antes === (int) $wp_db_version) {
    echo "OK: la base de datos ya estaba al día\n";
    exit;
}

wp_upgrade();
wp_cache_flush();

$despues = $leer();
echo "db_version después: {$despues}\n";
if ($despues !== (int) $wp_db_version) {
    http_response_code(500);
    exit("ERROR: la actualización no dejó la base de datos en la versión requerida\n");
}
if ($wpdb->last_error) {
    echo "Aviso de MySQL: {$wpdb->last_error}\n";
}
echo "OK: base de datos actualizada\n";
