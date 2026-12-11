(function () {
	"use strict";

	const lineList = document.querySelector("[data-order-line-list]");
	const addButton = document.querySelector("[data-order-add-line]");
	const template = document.getElementById("orderLineTemplate");
	if (!lineList || !addButton || !template) return;

	const lineBody = lineList.querySelector("tbody");
	const maximumLines = Number(lineList.dataset.maxLines) || 8;

	function updateLinePrice(select) {
		const priceCell = select.closest("[data-order-line]").querySelector("[data-line-price]");
		const selectedOption = select.options[select.selectedIndex];
		const price = selectedOption ? Number(selectedOption.dataset.price) : NaN;
		priceCell.textContent = Number.isFinite(price)
			? new Intl.NumberFormat("fr-FR", { maximumFractionDigits: 0 }).format(price) + " MGA"
			: "—";
	}

	function refreshOrderLines() {
		const rows = Array.from(lineBody.querySelectorAll("[data-order-line]"));
		rows.forEach(function (row, index) {
			row.querySelector("[data-line-number]").textContent = String(index + 1);
			const productSelect = row.querySelector("[data-order-product]");
			if (productSelect) updateLinePrice(productSelect);
			row.querySelectorAll("[name]").forEach(function (field) {
				field.name = field.name.replace(/lines\[\d+\]/, "lines[" + index + "]");
				field.setAttribute("aria-label", field.getAttribute("aria-label").replace(/ligne (\d+)/i, "ligne " + (index + 1)));
			});
			const removeButton = row.querySelector("[data-order-remove-line]");
			removeButton.disabled = rows.length === 1;
			removeButton.setAttribute("aria-label", "Supprimer la ligne " + (index + 1));
		});

		addButton.disabled = rows.length >= maximumLines;
		addButton.setAttribute("aria-label", rows.length >= maximumLines
			? "Nombre maximal de lignes atteint"
			: "Ajouter une ligne de produit");
	}

	function addOrderLine() {
		const currentRows = lineBody.querySelectorAll("[data-order-line]");
		if (currentRows.length >= maximumLines) return;

		const index = currentRows.length;
		const fragment = template.content.cloneNode(true);
		fragment.querySelectorAll("[name], [aria-label]").forEach(function (element) {
			if (element.hasAttribute("name")) {
				element.name = element.name.replace(/__INDEX__/g, String(index));
			}
			if (element.hasAttribute("aria-label")) {
				element.setAttribute("aria-label", element.getAttribute("aria-label").replace(/__INDEX__/g, String(index + 1)));
			}
		});
		lineBody.appendChild(fragment);
		refreshOrderLines();
		lineBody.querySelectorAll("[data-order-line]")[index].querySelector("select").focus();
	}

	function removeOrderLine(button) {
		const row = button.closest("[data-order-line]");
		if (!row || lineBody.querySelectorAll("[data-order-line]").length <= 1) return;
		row.remove();
		refreshOrderLines();
	}

	addButton.addEventListener("click", addOrderLine);
	lineBody.addEventListener("change", function (event) {
		const productSelect = event.target.closest("[data-order-product]");
		if (productSelect) updateLinePrice(productSelect);
	});
	lineList.addEventListener("click", function (event) {
		const removeButton = event.target.closest("[data-order-remove-line]");
		if (removeButton) removeOrderLine(removeButton);
	});

	refreshOrderLines();
})();
