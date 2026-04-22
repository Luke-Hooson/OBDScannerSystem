// Runs all jQuery code after the page has fully loaded
$(document).ready(function () {

	// Opens or closes the sidebar when the hamburger button is clicked
	$('#hamburger').click(function () {
		var isExpanded = $(this).attr('aria-expanded') === 'true';
		$(this).attr('aria-expanded', String(!isExpanded));
		$('#sidebar').toggleClass('open');
	});

});
