<?php
if(post_password_required()){
	cpotheme_comments_protected();
	return;
}
if(!comments_open() && !get_comments_number()) return;
$total = (int) get_comments_number();
?>
<section id="comments" class="nl-comments">
	<header class="nl-comments__head">
		<h2 class="nl-comments__title">Comentarios <span class="nl-comments__count" data-nl-total><?php echo $total; ?></span></h2>
	</header>

	<p class="nl-comments__empty"<?php if($total) echo ' hidden'; ?>>Todavía no hay comentarios. ¡Anímate a escribir el primero!</p>

	<ol class="nl-comment-list" id="nl-comment-list">
		<?php wp_list_comments(array(
			'callback'   => 'neleste_comentario',
			'style'      => 'ol',
			'max_depth'  => NELESTE_HILOS_PROFUNDIDAD,
			'avatar_size'=> 48,
		)); ?>
	</ol>

	<?php if(comments_open()): ?>
		<div id="nl-respond-home"><?php comment_form(neleste_comment_form_args()); ?></div>
	<?php else: ?>
		<p class="nl-comments__closed">Los comentarios de este artículo están cerrados.</p>
	<?php endif; ?>
</section>
