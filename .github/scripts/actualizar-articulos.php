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
@set_time_limit(0);
@ignore_user_abort(true);

// El contenido incluye <figure>, <svg>, iframes… que el filtro KSES quitaría.
kses_remove_filters();

$todo = json_decode(file_get_contents(__DIR__ . '/__DATOS__'), true);
if (!is_array($todo)) {
    http_response_code(500);
    exit("ERROR: no se pudo leer el JSON\n");
}
$datos = isset($todo['existentes']) ? $todo['existentes'] : $todo;
$nuevos = isset($todo['nuevos']) ? $todo['nuevos'] : [];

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
    if (!$ruta) return 'sin imagen';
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

$ok = 0;
$errores = 0;
foreach ($datos as $id => $art) {
    $post = get_post((int) $id);
    if (!$post || $post->post_type !== 'post') {
        echo "OMITIDO $id: no existe\n";
        $errores++;
        continue;
    }
    $img = !empty($art['imagen']) ? neleste_portada($post->ID, $art['imagen'], $art['titulo']) : 'sin imagen';
    if ($post->post_title === $art['titulo'] && $post->post_content === $art['contenido']) {
        echo "SIN CAMBIOS $id ($img)\n";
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
        echo "OK $id: {$art['titulo']} ($img)\n";
        $ok++;
    }
}

// --- Artículos nuevos (contenido/noticias) --------------------------------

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

// --- Comentarios naturales e hilados para artículos sin comentarios -------
$comentarios = isset($todo['comentarios']) && is_array($todo['comentarios']) ? $todo['comentarios'] : [];
$com_ok = 0;
$com_skip = 0;
foreach ($comentarios as $clave => $lista) {
    $post_obj = null;
    if (strpos($clave, 'id:') === 0) {
        $post_obj = get_post((int) substr($clave, 3));
    } elseif (strpos($clave, 'slug:') === 0) {
        $found = get_posts([
            'name'        => substr($clave, 5),
            'post_type'   => 'post',
            'post_status' => 'any',
            'numberposts' => 1,
        ]);
        $post_obj = $found ? $found[0] : null;
    }
    if (!$post_obj || $post_obj->post_type !== 'post') {
        echo "COMENTARIOS OMITIDOS $clave: post no encontrado\n";
        $errores++;
        continue;
    }
    $pid = (int) $post_obj->ID;

    // Si ya tiene comentarios (reales o previamente sembrados), no tocamos nada.
    $existentes_com = (int) get_comments([
        'post_id' => $pid,
        'status'  => 'approve',
        'count'   => true,
    ]);
    if ($existentes_com > 0) {
        // Cambios explícitos de nombre, solo para comentarios identificados por su semilla.
        foreach ($lista as $c) {
            if (empty($c['seed_id']) || empty($c['previous_seed_author']) || empty($c['author'])) {
                continue;
            }
            $coincidencias = get_comments([
                'post_id' => $pid,
                'status' => 'approve',
                'number' => 2,
                'meta_key' => '_neleste_seed_id',
                'meta_value' => (string) $c['seed_id'],
            ]);
            if (count($coincidencias) !== 1) {
                continue;
            }
            $comentario = $coincidencias[0];
            if ((int) $comentario->user_id !== 0 ||
                $comentario->comment_author !== (string) $c['previous_seed_author']) {
                continue;
            }
            $r = wp_update_comment([
                'comment_ID' => (int) $comentario->comment_ID,
                'comment_author' => wp_slash((string) $c['author']),
            ], true);
            if (is_wp_error($r)) {
                echo "ERROR AUTOR DE COMENTARIO $clave\n";
                $errores++;
            }
        }
        $com_skip++;
        continue;
    }

    $mapa_ids = [];
    $insertados_post = 0;
    foreach ($lista as $idx => $c) {
        $parent_id = 0;
        if (isset($c['reply_to']) && isset($mapa_ids[(int) $c['reply_to']])) {
            $parent_id = $mapa_ids[(int) $c['reply_to']];
        }
        $autor = (string) $c['author'];
        $es_autor = !empty($c['is_author']);
        $user_id = $es_autor ? (int) $post_obj->post_author : 0;
        $base_autor = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $autor) : $autor;
        $slug_autor = strtolower(preg_replace('/[^a-z0-9]+/i', '.', (string) $base_autor));
        $slug_autor = trim($slug_autor, '.') ?: 'lector';
        $email = $es_autor ? get_the_author_meta('user_email', $user_id) : ($slug_autor . '@lectores.neleste.com');

        $fecha = (string) $c['date'];
        $cid = wp_insert_comment([
            'comment_post_ID'      => $pid,
            'comment_author'       => wp_slash($autor),
            'comment_author_email' => $email,
            'comment_author_url'   => '',
            'comment_content'      => wp_slash($c['content']),
            'comment_type'         => 'comment',
            'comment_parent'       => $parent_id,
            'user_id'              => $user_id,
            'comment_date'         => $fecha,
            'comment_date_gmt'     => get_gmt_from_date($fecha),
            'comment_approved'     => 1,
        ]);
        if ($cid && !is_wp_error($cid)) {
            if (!empty($c['seed_id'])) {
                add_comment_meta($cid, '_neleste_seed_id', $c['seed_id'], true);
            }
            $mapa_ids[$idx] = (int) $cid;
            $insertados_post++;
            $com_ok++;
        } else {
            echo "ERROR COMENTARIO $clave #$idx\n";
            $errores++;
        }
    }
    if ($insertados_post > 0) {
        wp_update_comment_count_now($pid);
        echo "COMENTARIOS OK $clave (post $pid): $insertados_post\n";
    }
}
if (!empty($comentarios)) {
    echo "RESUMEN COMENTARIOS: $com_ok insertados, $com_skip posts omitidos por tener ya comentarios\n";
}

// Vacía la caché de WP Fastest Cache, si está activo.
do_action('wpfc_clear_all_cache', true);

echo "\nRESUMEN: $ok correctos, $errores con errores\n";
if ($errores) {
    http_response_code(500);
}
