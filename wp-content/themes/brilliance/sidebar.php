<?php $sidebar_config = cpotheme_get_sidebar_position(); ?>
<?php if($sidebar_config != 'none'): ?>
<aside id="sidebar" class="sidebar sidebar-primary">
	<?php
	// Enlaces patrocinados eXponsor
	$exponsorlinks = function_exists('neleste_exponsor_links') ? neleste_exponsor_links() : '';

	// BackLinks (cuenta VV82): se consulta igual que antes; su respuesta no se mostraba.
	if (function_exists('neleste_backlinks')) neleste_backlinks('VV82-9F14-AKN4');

	if(!empty($exponsorlinks)): ?>
	<div id="recent-posts-4" class="widget widget_recent_entries widget-sponsored">
		<div class="widget-title heading">Enlaces</div>
		<?php echo $exponsorlinks; // HTML del proveedor ?>
	</div>
	<?php endif; ?>

	<?php dynamic_sidebar('primary-widgets'); ?>
</aside>
<?php endif; ?>
