jQuery(document).ready(function($) {

	function init() {
		$('.datepicker').datepicker({ dateFormat: 'yy-mm-dd' });

		$('.time-picker').timepicker({
			controlType: 'select',
			timeFormat: 'hh:mm tt'
		});

		console.log("here");
	}

	init();
});
