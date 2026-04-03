(function() {
	'use strict';

	var fieldName  = hfeConfig.fieldName;
	var fieldValue = hfeConfig.fieldValue;

	var trapHTML =
		'<div class="hfe-trap-wrap">' +
			'<label for="hfe_alt">Website</label>' +
			'<input type="text" id="hfe_alt" name="hfe_alt" tabindex="-1" autocomplete="off" />' +
		'</div>' +
		'<span class="hfe-hp" style="display:none;width:0;height:0;overflow:hidden;">' +
			'<input type="text" name="' + fieldName + '" value="' + fieldValue + '" tabindex="-1" autocomplete="off" />' +
		'</span>';

	function injectHoneypot() {
		var forms = document.querySelectorAll('form.elementor-form');

		forms.forEach(function(form) {
			if (form.querySelector('.hfe-hp')) {
				return;
			}
			form.insertAdjacentHTML('beforeend', trapHTML);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', injectHoneypot);
	} else {
		injectHoneypot();
	}

	var observer = new MutationObserver(function() {
		injectHoneypot();
	});

	observer.observe(document.body || document.documentElement, {
		childList: true,
		subtree: true
	});
})();
