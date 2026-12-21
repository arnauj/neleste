(function( $ ) {
	let form = $( 'form' ).find( '.gglcptch-block' ).parents( 'form' );
	for (var i = 0, iLen = form.length; i < iLen; i++) {
		form[i].addEventListener('submit', function(event) {
			event.preventDefault(); 
			event.stopPropagation();
			grecaptcha.enterprise.ready(async () => {
				const token = await grecaptcha.enterprise.execute( gglcptch.options.sitekey );
				event.target.elements['g-recaptcha-response'].value = token;
				event.target.submit(); 
			});
			return false;
		});
	}
})(jQuery);