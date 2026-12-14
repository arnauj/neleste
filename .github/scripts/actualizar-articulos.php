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

$todo = json_decode(file_get_contents(__DIR__ . '/__DATOS__'), true);
if (!is_array($todo)) {
    http_response_code(500);
    exit("ERROR: no se pudo leer el JSON\n");
}
$datos = isset($todo['existentes']) ? $todo['existentes'] : $todo;
$nuevos = isset($todo['nuevos']) ? $todo['nuevos'] : [];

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

// --- Artículos nuevos (contenido/noticias) --------------------------------
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function neleste_term_ids($nombres, $tax) {
    $ids = [];
    foreach ($nombres as $n) {
        $t = get_term_by('name', $n, $tax);
        if (!$t) {
            $r = wp_insert_term($n, $tax);
            if (is_wp_error($r)) {
                $t = isset($r->error_data['term_exists']) ? get_term((int) $r->error_data['term_exists'], $tax) : null;
                if (!$t) continue;
                $ids[] = (int) $t->term_id;
                continue;
            }
            $ids[] = (int) $r['term_id'];
        } else {
            $ids[] = (int) $t->term_id;
        }
    }
    return $ids;
}

function neleste_portada($post_id, $ruta, $titulo) {
    $origen = ABSPATH . $ruta;
    if (!is_readable($origen)) return 'sin imagen';
    $actual = get_post_thumbnail_id($post_id);
    $nombre = basename($ruta);
    if ($actual && get_post_meta($actual, '_neleste_md5', true) === md5_file($origen)) return 'imagen sin cambios';
    $subida = wp_upload_bits($nombre, null, file_get_contents($origen), get_the_date('Y/m', $post_id));
    if (!empty($subida['error'])) return 'error imagen: ' . $subida['error'];
    $adj = wp_insert_attachment([
        'post_mime_type' => 'image/jpeg',
        'post_title'     => $titulo,
        'post_status'    => 'inherit',
    ], $subida['file'], $post_id);
    if (is_wp_error($adj)) return 'error imagen';
    wp_update_attachment_metadata($adj, wp_generate_attachment_metadata($adj, $subida['file']));
    update_post_meta($adj, '_wp_attachment_image_alt', $titulo);
    update_post_meta($adj, '_neleste_md5', md5_file($origen));
    set_post_thumbnail($post_id, $adj);
    if ($actual) wp_delete_attachment($actual, true);
    return 'imagen ok';
}

foreach ($nuevos as $art) {
    $existe = get_posts(['name' => $art['slug'], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1]);
    $datos_post = [
        'post_title'     => wp_slash($art['titulo']),
        'post_name'      => $art['slug'],
        'post_content'   => wp_slash($art['contenido']),
        'post_excerpt'   => wp_slash($art['extracto']),
        'post_status'    => 'publish',
        'post_type'      => 'post',
        'post_date'      => $art['fecha'] . ':00',
        'post_date_gmt'  => get_gmt_from_date($art['fecha'] . ':00'),
        'comment_status' => 'open',
        'post_category'  => neleste_term_ids($art['categorias'], 'category'),
        'tags_input'     => $art['etiquetas'],
    ];
    if ($existe) {
        $p = $existe[0];
        $datos_post['ID'] = $p->ID;
        if ($p->post_title === $art['titulo'] && $p->post_content === $art['contenido'] && $p->post_excerpt === $art['extracto']) {
            $r = $p->ID;
            $accion = 'SIN CAMBIOS';
        } else {
            wp_save_post_revision($p->ID);
            $r = wp_update_post($datos_post, true);
            $accion = 'ACTUALIZADO';
        }
    } else {
        $r = wp_insert_post($datos_post, true);
        $accion = 'CREADO';
    }
    if (is_wp_error($r)) {
        echo "ERROR {$art['slug']}: " . $r->get_error_message() . "\n";
        $errores++;
        continue;
    }
    $img = neleste_portada($r, $art['imagen'], $art['titulo']);
    echo "$accion $r {$art['fecha']} {$art['slug']} ($img)\n";
    $ok++;
}

// Vacía la caché de WP Fastest Cache, si está activo.
do_action('wpfc_clear_all_cache', true);

echo "\nRESUMEN: $ok correctos, $errores con errores\n";
if ($errores) {
    http_response_code(500);
}
