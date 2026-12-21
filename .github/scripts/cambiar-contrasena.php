<?php
/**
 * Cambia la contraseña de un usuario de WordPress (UPDATE de user_pass con el
 * hash de WordPress, mediante wp_set_password). De un solo uso: el workflow lo
 * sube, solo acepta un POST con el token cuyo SHA-256 es __HASH__ (el token no
 * está en el repositorio), y se borra a sí mismo en cuanto termina bien.
 * El email y la contraseña llegan en el POST por HTTPS; no están en el repo
 * ni en los logs.
 */
$hash = '__HASH__';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['token'])
    || !hash_equals($hash, hash('sha256', (string) $_POST['token']))) {
    http_response_code(404);
    exit;
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

header('Content-Type: text/plain; charset=utf-8');
nocache_headers();

$email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
$clave = isset($_POST['clave']) ? (string) wp_unslash($_POST['clave']) : '';
if ($email === '' || $clave === '') {
    http_response_code(400);
    exit("ERROR: faltan el email o la contraseña\n");
}

$usuario = get_user_by('email', $email);
if (!$usuario) {
    http_response_code(404);
    exit("ERROR: no hay ningún usuario con ese email\n");
}

wp_set_password($clave, $usuario->ID);
clean_user_cache($usuario->ID);

global $wpdb;
$guardado = $wpdb->get_var($wpdb->prepare("SELECT user_pass FROM {$wpdb->users} WHERE ID = %d", $usuario->ID));
if (!wp_check_password($clave, $guardado, $usuario->ID)) {
    http_response_code(500);
    exit("ERROR: la contraseña guardada no valida\n");
}

echo "OK: contraseña cambiada para el usuario {$usuario->user_login} (ID {$usuario->ID}, roles: "
    . implode(', ', $usuario->roles) . ")\n";
@unlink(__FILE__);
