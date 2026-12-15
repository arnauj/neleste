		<?php do_action('cpotheme_after_main'); ?>

		<?php get_sidebar('footer'); ?>

		<?php do_action('cpotheme_before_footer'); ?>
		<footer id="footer" class="site-footer">
			<div class="container site-footer-inner">
				<a class="footer-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
					<?php echo neleste_logo_mark(28); ?>
				</a>
				<?php do_action('cpotheme_footer'); ?>
				<a class="back-to-top" href="#top">Volver arriba &uarr;</a>
			</div>
			<?php
			// Enlaces patrocinados BackLinks (pie)
			$nl_backlinks = function_exists('neleste_backlinks') ? neleste_backlinks('3866-RPXR-0TXN') : '';
			if($nl_backlinks !== ''): ?>
			<div class="container sponsored-links sponsored-links-footer"><?php echo $nl_backlinks; // HTML del proveedor ?></div>
			<?php endif; ?>
		</footer>
		<?php do_action('cpotheme_after_footer'); ?>
	</div><!-- wrapper -->
	<?php do_action('cpotheme_after_wrapper'); ?>
</div><!-- outer -->

<?php wp_footer(); ?>
</body>
</html>
