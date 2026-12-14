<?php
/**
 * Actualiza título y contenido de los artículos a partir de articulos.json.
 * Lo sube el workflow "Actualizar artículos" con un nombre aleatorio, lo llama
 * una vez con un token de un solo uso y lo borra. WordPress guarda una revisión
 * de cada artículo antes de cambiarlo, así que todo se puede deshacer desde el
 * editor (Revisiones).
 */
$token = '__TOKEN__';
if (!isset($_POST['token']) || !hash_equals($token, (string) $_POST['token'])) {
    http_response_code(404);
    exit;
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

header('Content-Type: text/plain; charset=utf-8');

// El contenido incluye <figure>, <svg>, iframes… que el filtro KSES quitaría.
kses_remove_filters();

$datos = json_decode(file_get_contents(__DIR__ . '/__DATOS__'), true);
if (!is_array($datos)) {
    http_response_code(500);
    exit("ERROR: no se pudo leer el JSON\n");
}

$ok = 0;
$errores = 0;
foreach ($datos as $id => $art) {
    $post = get_post((int) $id);
    if (!$post || $post->post_type !== 'post') {
        echo "OMITIDO $id: no existe\n";
        $errores++;
        continue;
    }
    if ($post->post_title === $art['titulo'] && $post->post_content === $art['contenido']) {
        echo "SIN CAMBIOS $id\n";
        $ok++;
        continue;
    }
    // Garantiza que quede una revisión con el estado anterior.
    wp_save_post_revision($post->ID);
    $r = wp_update_post([
        'ID'           => $post->ID,
        'post_title'   => wp_slash($art['titulo']),
        'post_content' => wp_slash($art['contenido']),
    ], true);
    if (is_wp_error($r)) {
        echo "ERROR $id: " . $r->get_error_message() . "\n";
        $errores++;
    } else {
        echo "OK $id: {$art['titulo']}\n";
        $ok++;
    }
}

// Vacía la caché de WP Fastest Cache, si está activo.
do_action('wpfc_clear_all_cache', true);

echo "\nRESUMEN: $ok correctos, $errores con errores\n";
if ($errores) {
    http_response_code(500);
}
