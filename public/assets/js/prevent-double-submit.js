(() => {
	const resetLockedForms = () => {
		document.querySelectorAll('form[data-submission-locked="true"]').forEach((form) => {
			form.removeAttribute('data-submission-locked');
			form.removeAttribute('aria-busy');
			form.querySelectorAll('button[data-submit-disabled="true"], input[data-submit-disabled="true"]').forEach((button) => {
				button.disabled = false;
				button.removeAttribute('data-submit-disabled');
			});
		});
	};

	document.addEventListener('submit', (event) => {
		const form = event.target;
		if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post') return;

		if (form.dataset.submissionLocked === 'true') {
			event.preventDefault();
			return;
		}

		form.dataset.submissionLocked = 'true';
		form.setAttribute('aria-busy', 'true');
		form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
			if (!button.disabled) {
				button.dataset.submitDisabled = 'true';
				button.disabled = true;
			}
		});
	}, true);

	window.addEventListener('pageshow', resetLockedForms);
})();
