(function () {
	var canvas = document.getElementById('revenueChart');
	var periodSelect = document.getElementById('dashboardPeriod');
	var customPeriod = document.getElementById('customPeriod');

	if (periodSelect && customPeriod) {
		periodSelect.addEventListener('change', function () {
			customPeriod.classList.toggle('d-none', periodSelect.value !== 'custom');
		});
	}

	if (!canvas) return;

	var labels = JSON.parse(canvas.dataset.labels || '[]');
	var values = JSON.parse(canvas.dataset.values || '[]');
	var context = canvas.getContext('2d');
	var width = canvas.parentElement.clientWidth;
	var height = 260;
	canvas.width = width;
	canvas.height = height;

	context.clearRect(0, 0, width, height);
	context.font = '12px sans-serif';
	context.strokeStyle = '#dde3ea';
	context.fillStyle = '#64748b';

	var max = Math.max.apply(null, values.concat([0])) || 1;
	var left = 70;
	var right = 20;
	var top = 20;
	var bottom = 40;
	var chartWidth = width - left - right;
	var chartHeight = height - top - bottom;

	for (var line = 0; line <= 4; line++) {
		var y = top + (chartHeight * line / 4);
		context.beginPath();
		context.moveTo(left, y);
		context.lineTo(width - right, y);
		context.stroke();
		var amount = Math.round(max - (max * line / 4));
		context.fillText(amount.toLocaleString('fr-FR') + ' MGA', 5, y + 4);
	}

	if (labels.length === 0) return;

	var step = labels.length > 1 ? chartWidth / (labels.length - 1) : chartWidth;
	context.beginPath();
	context.strokeStyle = '#c79a45';
	context.lineWidth = 3;

	values.forEach(function (value, index) {
		var x = labels.length > 1 ? left + step * index : left + chartWidth / 2;
		var y = top + chartHeight - ((value / max) * chartHeight);
		if (index === 0) context.moveTo(x, y); else context.lineTo(x, y);
		context.fillStyle = '#c79a45';
		context.beginPath();
		context.arc(x, y, 4, 0, Math.PI * 2);
		context.fill();
		context.fillStyle = '#64748b';
		context.fillText(labels[index].slice(5), x - 14, height - 12);
	});

	context.stroke();
})();
