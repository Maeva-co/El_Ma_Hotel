document.querySelectorAll('input[type="search"][name="search"]').forEach(function (input) {
	var form = input.closest('form');
	if (!form) return;

	var timer = null;
	input.addEventListener('input', function () {
		window.clearTimeout(timer);
		timer = window.setTimeout(function () {
			if (typeof form.requestSubmit === 'function') {
				form.requestSubmit();
			} else {
				form.submit();
			}
		}, 400);
	});
});
