jQuery(document).ready(function($) {
	function submit() {
		var failed = false;
		var msg = '';
		var val;

		val = $('[name=start_date]').val();
		if(!val) {
			failed = true;
			msg += 'Start date is required.';
			msg += '\n';
		}

		if(failed) {
			alert(msg);
			$('.spinner').removeClass('is-active');
			$('input[name=save]').removeClass('disabled');
			return false;
		}
	}

	function init() {
		$(document).on('submit', '#post', submit);
	}

	init();
});
