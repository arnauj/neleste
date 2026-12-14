<?php
/**
 * Neleste: comentarios en hilos, enviados por AJAX sin recargar la página.
 *
 * - Fuerza los hilos (4 niveles) y deja abiertos los comentarios de las
 *   entradas antiguas.
 * - neleste_comentario() pinta cada comentario (lo usa comments.php y la
 *   respuesta AJAX, así el HTML es idéntico).
 * - El envío pasa por wp_handle_comment_submission(): se respetan la
 *   moderación, Akismet, las listas negras y los límites de WordPress.
 * - Antispam ligero: campo trampa invisible y comprobación de JavaScript.
 */

if(!defined('ABSPATH')) exit;

define('NELESTE_HILOS_PROFUNDIDAD', 4);

/* --- Ajustes de comentarios ---------------------------------------------- */
add_filter('pre_option_thread_comments', function(){ return '1'; });
add_filter('pre_option_thread_comments_depth', function(){ return (string) NELESTE_HILOS_PROFUNDIDAD; });
add_filter('pre_option_close_comments_for_old_posts', function(){ return '0'; });
add_filter('pre_option_page_comments', function(){ return '0'; });
add_filter('pre_option_comment_order', function(){ return 'asc'; });

/* El script de respuesta de WordPress no hace falta: usamos el nuestro. */
add_action('wp_enqueue_scripts', function(){
	wp_dequeue_script('comment-reply');
	if(!is_singular() || !comments_open() && !get_comments_number()) return;
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_script('neleste-comentarios', $uri . '/assets/js/comentarios.js', array(), filemtime($dir . '/assets/js/comentarios.js'), array('strategy' => 'defer', 'in_footer' => true));
	wp_add_inline_script('neleste-comentarios', 'window.nelesteComentarios=' . wp_json_encode(array(
		'ajax' => admin_url('admin-ajax.php'),
		'textos' => array(
			'enviando'   => 'Publicando…',
			'publicar'   => 'Publicar comentario',
			'responder'  => 'Responder a %s',
			'titulo'     => 'Deja un comentario',
			'vacio'      => 'Escribe tu comentario antes de enviarlo.',
			'error'      => 'No se ha podido enviar el comentario. Inténtalo de nuevo en unos segundos.',
			'publicado'  => '¡Gracias! Tu comentario ya está publicado.',
			'pendiente'  => '¡Gracias! Tu comentario se publicará en cuanto se revise.',
		),
	)) . ';', 'before');
}, 30);

/* --- Utilidades ----------------------------------------------------------- */
function neleste_comentario_profundidad($comment){
	$depth = 1;
	$parent = (int) $comment->comment_parent;
	while($parent && $depth < 50){
		$p = get_comment($parent);
		if(!$p) break;
		$depth++;
		$parent = (int) $p->comment_parent;
	}
	return $depth;
}

function neleste_hace($comment){
	$t = get_comment_time('U', true, true, $comment);
	$diff = time() - $t;
	if($diff < 60) return 'ahora mismo';
	return 'hace ' . human_time_diff($t, time());
}

/* --- Pintar un comentario (sin cerrar el <li>: lo cierra WordPress) ------- */
function neleste_comentario($comment, $args, $depth){
	$GLOBALS['comment'] = $comment;
	$id = (int) $comment->comment_ID;

	if(in_array($comment->comment_type, array('pingback', 'trackback'), true)){
		echo '<li id="comment-' . $id . '" class="nl-c nl-c--ping">';
		echo '<div class="nl-c__ping"><span class="nl-c__ping-tag">Mención</span> ';
		comment_author_link($comment);
		echo '</div>';
		return;
	}

	$autor_post = ($comment->user_id && ($post = get_post($comment->comment_post_ID)) && (int) $post->post_author === (int) $comment->user_id);
	$max = isset($args['max_depth']) ? (int) $args['max_depth'] : NELESTE_HILOS_PROFUNDIDAD;
	$clases = array('nl-c', 'nl-c--depth-' . (int) $depth);
	if($autor_post) $clases[] = 'nl-c--autor';
	if($comment->comment_approved === '0') $clases[] = 'nl-c--pendiente';
	?>
	<li id="comment-<?php echo $id; ?>" <?php comment_class($clases, $comment); ?>>
		<article class="nl-c__card" id="div-comment-<?php echo $id; ?>">
			<header class="nl-c__head">
				<div class="nl-c__avatar"><?php echo get_avatar($comment, 48, '', '', array('loading' => 'lazy')); ?></div>
				<div class="nl-c__meta">
					<span class="nl-c__author"><?php echo get_comment_author_link($comment); ?></span>
					<?php if($autor_post): ?><span class="nl-c__badge">Autor</span><?php endif; ?>
					<a class="nl-c__date" href="<?php echo esc_url(get_comment_link($comment)); ?>">
						<time datetime="<?php echo esc_attr(get_comment_date('c', $comment)); ?>" title="<?php echo esc_attr(get_comment_date('j \d\e F \d\e Y, H:i', $comment)); ?>"><?php echo esc_html(neleste_hace($comment)); ?></time>
					</a>
				</div>
			</header>
			<div class="nl-c__body">
				<?php if($comment->comment_approved === '0'): ?>
					<p class="nl-c__pending">Pendiente de moderación: solo tú lo ves por ahora.</p>
				<?php endif; ?>
				<?php comment_text($comment); ?>
			</div>
			<footer class="nl-c__actions">
				<?php if($depth < $max && comments_open($comment->comment_post_ID) && $comment->comment_approved === '1'): ?>
					<button type="button" class="nl-c__reply" data-reply="<?php echo $id; ?>" data-author="<?php echo esc_attr(get_comment_author($comment)); ?>">
						<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M10 9V5l-7 7 7 7v-4.1c5 0 8.5 1.6 11 5.1-1-5-4-10-11-11z"/></svg>
						Responder
					</button>
				<?php endif; ?>
				<?php edit_comment_link('Editar', '<span class="nl-c__edit">', '</span>', $comment); ?>
			</footer>
		</article>
	<?php
}

/* --- Formulario ------------------------------------------------------------ */
function neleste_comment_form_args(){
	$commenter = wp_get_current_commenter();
	$req = get_option('require_name_email');
	$r = $req ? ' required' : '';
	$ast = $req ? ' <span class="required">*</span>' : '';
	return array(
		'title_reply'          => 'Deja un comentario',
		'title_reply_to'       => 'Responder a %s',
		'title_reply_before'   => '<h3 id="reply-title" class="nl-form__title">',
		'title_reply_after'    => '</h3>',
		'cancel_reply_link'    => 'Cancelar',
		'cancel_reply_before'  => ' <small class="nl-form__cancel">',
		'cancel_reply_after'   => '</small>',
		'label_submit'         => 'Publicar comentario',
		'class_form'           => 'nl-form',
		'class_submit'         => 'nl-form__submit',
		'submit_field'         => '<p class="nl-form__submit-row">%1$s %2$s<span class="nl-form__hint">Ctrl + Intro para enviar</span></p>',
		'comment_notes_before' => '<p class="nl-form__notes">Tu correo no se publicará.' . ($req ? ' Los campos con * son obligatorios.' : '') . '</p>',
		'logged_in_as'         => '<p class="nl-form__notes">Comentas como <strong>' . esc_html(wp_get_current_user()->display_name) . '</strong>. <a href="' . esc_url(wp_logout_url(get_permalink())) . '">Cerrar sesión</a></p>',
		'comment_field'        => '<p class="nl-form__field nl-form__field--full"><label for="comment">Comentario <span class="required">*</span></label><textarea id="comment" name="comment" rows="5" maxlength="65525" required placeholder="¿Qué opinas? Puedes usar código entre &lt;code&gt;…&lt;/code&gt;"></textarea></p>',
		'fields'               => array(
			'author'  => '<p class="nl-form__field"><label for="author">Nombre' . $ast . '</label><input id="author" name="author" type="text" autocomplete="name" value="' . esc_attr($commenter['comment_author']) . '" maxlength="245"' . $r . '></p>',
			'email'   => '<p class="nl-form__field"><label for="email">Correo' . $ast . '</label><input id="email" name="email" type="email" autocomplete="email" value="' . esc_attr($commenter['comment_author_email']) . '" maxlength="100"' . $r . '></p>',
			'url'     => '<p class="nl-form__field nl-form__field--full"><label for="url">Web <span class="nl-form__opt">(opcional)</span></label><input id="url" name="url" type="url" autocomplete="url" value="' . esc_attr($commenter['comment_author_url']) . '" maxlength="200"></p>',
			'cookies' => '<p class="nl-form__field nl-form__field--full nl-form__check"><label><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . (empty($commenter['comment_author_email']) ? '' : ' checked') . '> Recordar mis datos en este navegador para la próxima vez.</label></p>',
		),
	);
}

/* Campos antispam: trampa (debe quedar vacía) y marca que pone el JavaScript. */
add_action('comment_form', function(){
	echo '<p class="nl-hp" aria-hidden="true"><label>Deja este campo vacío<input type="text" name="nl_web2" value="" tabindex="-1" autocomplete="off"></label></p>';
	echo '<input type="hidden" name="nl_js" value="">';
});

add_filter('preprocess_comment', function($data){
	if(is_admin()) return $data;
	if(!empty($_POST['nl_web2'])){
		wp_die('Comentario rechazado.', 'Comentario rechazado', array('response' => 403, 'back_link' => true));
	}
	return $data;
});

add_filter('pre_comment_approved', function($approved, $data){
	if(is_user_logged_in() || is_wp_error($approved)) return $approved;
	if(isset($_POST['comment_post_ID']) && (!isset($_POST['nl_js']) || $_POST['nl_js'] !== 'ok')){
		return 'spam'; // Sin JavaScript: casi siempre es un robot. Queda en Spam para revisarlo.
	}
	return $approved;
}, 20, 2);

/* --- Envío por AJAX ----------------------------------------------------------- */
function neleste_ajax_comentar(){
	nocache_headers();
	if(!empty($_POST['nl_web2'])){
		wp_send_json_error(array('mensaje' => 'Comentario rechazado.'), 403);
	}

	$comment = wp_handle_comment_submission(wp_unslash($_POST));
	if(is_wp_error($comment)){
		$msg = wp_strip_all_tags($comment->get_error_message());
		$code = (int) $comment->get_error_data();
		wp_send_json_error(array('mensaje' => $msg ? $msg : 'No se ha podido publicar el comentario.'), $code >= 400 ? $code : 400);
	}

	$user = wp_get_current_user();
	do_action('set_comment_cookies', $comment, $user, !empty($_POST['wp-comment-cookies-consent']));

	if($comment->comment_approved === 'spam' || $comment->comment_approved === 'trash'){
		wp_send_json_success(array('estado' => 'revision', 'html' => '', 'id' => 0, 'parent' => (int) $comment->comment_parent));
	}

	$depth = neleste_comentario_profundidad($comment);
	ob_start();
	neleste_comentario($comment, array('max_depth' => NELESTE_HILOS_PROFUNDIDAD), $depth);
	echo '</li>';
	$html = ob_get_clean();

	wp_send_json_success(array(
		'estado' => $comment->comment_approved === '1' ? 'publicado' : 'pendiente',
		'html'   => $html,
		'id'     => (int) $comment->comment_ID,
		'parent' => (int) $comment->comment_parent,
		'total'  => (int) get_comments_number($comment->comment_post_ID),
	));
}
add_action('wp_ajax_neleste_comentar', 'neleste_ajax_comentar');
add_action('wp_ajax_nopriv_neleste_comentar', 'neleste_ajax_comentar');

/* --- Barra lateral: categorías y etiquetas ----------------------------------- */
add_filter('widget_categories_args', function($args){
	$args['show_count'] = 1;
	$args['orderby'] = 'name';
	return $args;
});
add_filter('wp_list_categories', function($html){
	return preg_replace('#</a>\s*\((\d+)\)#', '<span class="nl-count">$1</span></a>', $html);
});
add_filter('widget_tag_cloud_args', function($args){
	$args['smallest'] = 0.78;
	$args['largest'] = 1.65;
	$args['unit'] = 'rem';
	$args['number'] = 35;
	$args['orderby'] = 'name';
	$args['order'] = 'ASC';
	$args['show_count'] = 0;
	return $args;
});
add_filter('wp_generate_tag_cloud', function($html){
	$i = 0;
	return preg_replace_callback('#<a\b([^>]*?)class="([^"]*)"([^>]*?)style="font-size:\s*([0-9.]+)rem;?"([^>]*)>#i', function($m) use (&$i){
		$size = (float) $m[4];
		if($size >= 1.38) $tier = 'nl-tag--xl';
		elseif($size >= 1.12) $tier = 'nl-tag--lg';
		elseif($size >= 0.92) $tier = 'nl-tag--md';
		else $tier = 'nl-tag--sm';
		$delay = ($i++ % 7) * 0.35;
		return '<a' . $m[1] . 'class="' . $m[2] . ' ' . $tier . '"' . $m[3] . 'style="font-size:' . $m[4] . 'rem;--nl-d:' . $delay . 's"' . $m[5] . '>';
	}, $html);
});
