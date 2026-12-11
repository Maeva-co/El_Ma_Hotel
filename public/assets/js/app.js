(function () {
	"use strict";

	const DB_KEY = "elMaHotel.demoData";
	const styleNonce = document.currentScript ? document.currentScript.nonce : "";
	const roles = [
		{ id: 1, label: "Utilisateur" },
		{ id: 2, label: "Gestionnaire" },
		{ id: 3, label: "Administrateur" }
	];
	const today = dateOffset(0);

	function dateOffset(days) {
		const date = new Date();
		date.setDate(date.getDate() + days);
		return [date.getFullYear(), String(date.getMonth() + 1).padStart(2, "0"), String(date.getDate()).padStart(2, "0")].join("-");
	}

	function seedData() {
		return {
			roles: roles,
			users: [
				{ id: 1, role_id: 1, username: "Salma Idrissi", email: "salma@elmahotel.ma" },
				{ id: 2, role_id: 1, username: "Omar Alaoui", email: "omar@elmahotel.ma" },
				{ id: 3, role_id: 1, username: "Lina Berrada", email: "lina@elmahotel.ma" },
				{ id: 4, role_id: 2, username: "Youssef Benali", email: "youssef@elmahotel.ma" },
				{ id: 5, role_id: 2, username: "Meryem Tazi", email: "meryem@elmahotel.ma" },
				{ id: 6, role_id: 3, username: "Nadia El Amrani", email: "nadia@elmahotel.ma" }
			],
			roomTypes: [
				{ id: 1, label: "Chambre Classique" },
				{ id: 2, label: "Chambre Supérieure" },
				{ id: 3, label: "Suite Atlas" }
			],
			floors: [
				{ id: 1, label: "Rez-de-chaussée" },
				{ id: 2, label: "Premier étage" },
				{ id: 3, label: "Deuxième étage" }
			],
			statuses: [
				{ id: 1, label: "Disponible" },
				{ id: 2, label: "Occupée" },
				{ id: 3, label: "Réservée" },
				{ id: 4, label: "Nettoyage" },
				{ id: 5, label: "Maintenance" }
			],
			furniture: [
				{ id: 1, label: "Lit double" },
				{ id: 2, label: "Bureau" },
				{ id: 3, label: "Fauteuil" },
				{ id: 4, label: "Armoire" },
				{ id: 5, label: "Canapé" },
				{ id: 6, label: "Table basse" },
				{ id: 7, label: "Balcon aménagé" },
				{ id: 8, label: "Baignoire" }
			],
			rooms: [
				{ id: 1, number: 101, room_type_id: 1, floor_id: 1, room_status_id: 2 },
				{ id: 2, number: 102, room_type_id: 1, floor_id: 1, room_status_id: 1 },
				{ id: 3, number: 103, room_type_id: 2, floor_id: 1, room_status_id: 3 },
				{ id: 4, number: 104, room_type_id: 1, floor_id: 1, room_status_id: 4 },
				{ id: 5, number: 201, room_type_id: 2, floor_id: 2, room_status_id: 2 },
				{ id: 6, number: 202, room_type_id: 1, floor_id: 2, room_status_id: 1 },
				{ id: 7, number: 203, room_type_id: 3, floor_id: 2, room_status_id: 1 },
				{ id: 8, number: 204, room_type_id: 2, floor_id: 2, room_status_id: 5 },
				{ id: 9, number: 301, room_type_id: 1, floor_id: 3, room_status_id: 2 },
				{ id: 10, number: 302, room_type_id: 2, floor_id: 3, room_status_id: 1 },
				{ id: 11, number: 303, room_type_id: 3, floor_id: 3, room_status_id: 1 },
				{ id: 12, number: 304, room_type_id: 1, floor_id: 3, room_status_id: 3 }
			],
			roomFurniture: [
				{ id: 1, room_id: 1, furniture_id: 1 }, { id: 2, room_id: 1, furniture_id: 2 }, { id: 3, room_id: 1, furniture_id: 4 },
				{ id: 4, room_id: 2, furniture_id: 1 }, { id: 5, room_id: 2, furniture_id: 2 }, { id: 6, room_id: 2, furniture_id: 4 },
				{ id: 7, room_id: 3, furniture_id: 1 }, { id: 8, room_id: 3, furniture_id: 3 }, { id: 9, room_id: 3, furniture_id: 7 },
				{ id: 10, room_id: 5, furniture_id: 1 }, { id: 11, room_id: 5, furniture_id: 2 }, { id: 12, room_id: 5, furniture_id: 8 },
				{ id: 13, room_id: 7, furniture_id: 1 }, { id: 14, room_id: 7, furniture_id: 5 }, { id: 15, room_id: 7, furniture_id: 6 },
				{ id: 16, room_id: 9, furniture_id: 1 }, { id: 17, room_id: 9, furniture_id: 2 }, { id: 18, room_id: 9, furniture_id: 4 },
				{ id: 19, room_id: 11, furniture_id: 1 }, { id: 20, room_id: 11, furniture_id: 5 }, { id: 21, room_id: 11, furniture_id: 7 },
				{ id: 22, room_id: 12, furniture_id: 1 }, { id: 23, room_id: 12, furniture_id: 2 }, { id: 24, room_id: 12, furniture_id: 4 }
			],
			reservations: [
				{ id: 1, room_id: 1, client_name: "Amine El Fassi", client_number: "+212 6 12 34 56 78", user_id: 1, date_start: dateOffset(-2), date_end: dateOffset(1) },
				{ id: 2, room_id: 3, client_name: "Camille Laurent", client_number: "+33 6 45 12 90 31", user_id: 4, date_start: dateOffset(0), date_end: dateOffset(3) },
				{ id: 3, room_id: 5, client_name: "Yasmine Chraïbi", client_number: "+212 6 65 43 21 09", user_id: 2, date_start: dateOffset(-1), dateEnd: dateOffset(0) },
				{ id: 4, room_id: 9, client_name: "Hugo Martin", client_number: "+33 7 11 22 33 44", user_id: 4, date_start: dateOffset(-3), date_end: dateOffset(2) },
				{ id: 5, room_id: 12, client_name: "Sara El Idrissi", client_number: "+212 6 77 88 99 10", user_id: 5, date_start: dateOffset(1), date_end: dateOffset(4) },
				{ id: 6, room_id: 2, client_name: "Nabil Rahmani", client_number: "+212 6 24 68 13 57", user_id: 1, date_start: dateOffset(7), date_end: dateOffset(9) }
			]
		};
	}

	function loadData() {
		const saved = localStorage.getItem(DB_KEY);
		if (!saved) {
			const fresh = seedData();
			localStorage.setItem(DB_KEY, JSON.stringify(fresh));
			return fresh;
		}
		return JSON.parse(saved);
	}

	let data = loadData();
	let currentPage = document.body.getAttribute("data-page") || "accueil";
	let activeRole = null;
	let reservationsPage = 1;
	let reservationSearch = "";
	let reservationDate = "";
	const pageSize = 5;

	function saveData() {
		localStorage.setItem(DB_KEY, JSON.stringify(data));
	}

	function escapeHtml(value) {
		return String(value == null ? "" : value).replace(/[&<>"']/g, function (character) {
			return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[character];
		});
	}

	function formatDate(value) {
		if (!value) return "—";
		return new Intl.DateTimeFormat("fr-FR", { day: "2-digit", month: "short", year: "numeric" }).format(new Date(value + "T12:00:00"));
	}

	function initials(name) {
		return String(name || "El Ma").trim().split(/\s+/).slice(0, 2).map(function (part) { return part.charAt(0); }).join("").toUpperCase();
	}

	function byId(list, id) {
		return list.find(function (item) { return Number(item.id) === Number(id); });
	}

	function room(numberOrId) {
		return data.rooms.find(function (item) { return Number(item.id) === Number(numberOrId) || Number(item.number) === Number(numberOrId); });
	}

	function roomName(id) {
		const item = room(id);
		return item ? String(item.number) : "—";
	}

	function typeName(id) {
		const item = byId(data.roomTypes, id);
		return item ? item.label : "Type supprimé";
	}

	function statusName(id) {
		const item = byId(data.statuses, id);
		return item ? item.label : "Inconnu";
	}

	function statusBadge(label) {
		const safe = escapeHtml(label);
		return '<span class="status-badge status-' + safe.toLowerCase() + '">' + safe + "</span>";
	}

	function userName(id) {
		const item = byId(data.users, id);
		return item ? item.username : "Compte supprimé";
	}

	function pageTitle(page) {
		const titles = {
			"tableau-de-bord": "Tableau de bord",
			"clients": "Clients",
			"produits": "Produits",
			"reservations": "Réservations",
			"nouvelle-reservation": "Nouvelle réservation",
			"chambres": "Chambres",
			"types-de-chambre": "Types de chambre",
			"etages": "Étages",
			"statuts": "Statuts",
			"mobilier": "Mobilier",
			"utilisateurs": "Utilisateurs",
			"roles-et-droits": "Rôles et droits",
			"mon-profil": "Mon profil",
			"non-autorise": "Accès refusé"
		};
		return titles[page] || "Tableau de bord";
	}

	function roleMenu(role) {
		const common = [
			{ page: "tableau-de-bord", label: "Tableau de bord", icon: "bi-grid-1x2" },
			{ page: "clients", label: "Clients", icon: "bi-people" },
			{ page: "produits", label: "Produits", icon: "bi-bag" }
		];
		if (role === "Utilisateur") {
			return common.concat([
				{ page: "reservations", label: "Réservations", icon: "bi-calendar2-check" },
				{ page: "nouvelle-reservation", label: "Nouvelle réservation", icon: "bi-plus-circle" },
				{ page: "chambres", label: "Chambres", icon: "bi-door-open" }
			]);
		}
		if (role === "Gestionnaire") {
			return common.concat([
				{ page: "reservations", label: "Réservations", icon: "bi-calendar2-check" },
				{ page: "chambres", label: "Chambres", icon: "bi-door-open" },
				{ page: "types-de-chambre", label: "Types de chambre", icon: "bi-tags" },
				{ page: "etages", label: "Étages", icon: "bi-layers" },
				{ page: "statuts", label: "Statuts", icon: "bi-clipboard2-check" },
				{ page: "mobilier", label: "Mobilier", icon: "bi-lamp" }
			]);
		}
		return common.concat([
			{ page: "utilisateurs", label: "Utilisateurs", icon: "bi-people" },
			{ page: "roles-et-droits", label: "Rôles et droits", icon: "bi-shield-lock" }
		]);
	}

	function renderNavigation(role) {
		const nav = document.getElementById("sidebarNavigation");
		if (!nav) return;
		nav.innerHTML = roleMenu(role).map(function (item) {
			const href = item.page === "nouvelle-reservation" ? "/app/reservations/nouvelle" : "/app/" + item.page;
			return '<a class="sidebar-link ' + (currentPage === item.page ? "active" : "") + '" href="' + href + '" data-page-link="' + item.page + '"><span class="nav-icon"><i class="bi ' + item.icon + '"></i></span><span>' + item.label + "</span></a>";
		}).join("");
		const profile = document.querySelector(".sidebar-profile");
		if (profile) profile.classList.toggle("active", currentPage === "mon-profil");
	}

	function setHeading(title, subtitle, action) {
		const heading = document.getElementById("pageHeading");
		if (!heading) return;
		heading.innerHTML = '<div><div class="breadcrumb-line"><a href="/app/tableau-de-bord">Espace de travail</a><i class="bi bi-chevron-right"></i>' + escapeHtml(title) + '</div><h1 class="page-title">' + escapeHtml(title) + '</h1><p class="page-subtitle">' + escapeHtml(subtitle || "Bienvenue dans votre espace El Ma Hotel.") + "</p></div>" +
			(action ? '<div class="heading-action">' + action + "</div>" : "");
	}

	function statCard(label, value, note, icon, tone) {
		return '<div class="col-6 col-xl-3"><article class="stat-card"><div><div class="stat-label">' + label + '</div><div class="stat-value">' + value + '</div><div class="stat-note">' + note + '</div></div><div class="stat-icon ' + (tone || "") + '"><i class="bi ' + icon + '"></i></div></article></div>';
	}

	function emptyState(title, message) {
		return '<div class="empty-state"><i class="bi bi-inbox"></i><strong>' + escapeHtml(title) + "</strong><span>" + escapeHtml(message) + "</span></div>";
	}

	function reservationRows(items, canDelete) {
		if (!items.length) return '<tr><td colspan="7">' + emptyState("Aucune réservation", "Essayez une autre recherche ou ajoutez une réservation.") + "</td></tr>";
		return items.map(function (item) {
			return "<tr><td><span class=\"primary-cell\">" + escapeHtml(item.client_name) + '</span><span class="secondary-cell">Réservation #' + item.id + '</span></td><td>' + escapeHtml(item.client_number) + '</td><td><span class="primary-cell">Chambre ' + escapeHtml(roomName(item.room_id)) + '</span><span class="secondary-cell">' + escapeHtml(typeName(room(item.room_id) ? room(item.room_id).room_type_id : 0)) + '</span></td><td>' + formatDate(item.date_start) + '</td><td>' + formatDate(item.date_end) + '</td><td>' + escapeHtml(userName(item.user_id)) + '</td><td class="text-nowrap"><button class="action-button" title="Voir" data-action="view-reservation" data-id="' + item.id + '"><i class="bi bi-eye"></i></button><button class="action-button" title="Modifier" data-action="edit-reservation" data-id="' + item.id + '"><i class="bi bi-pencil"></i></button>' + (canDelete ? '<button class="action-button text-danger" title="Supprimer" data-action="delete-reservation" data-id="' + item.id + '"><i class="bi bi-trash3"></i></button>' : "") + "</td></tr>";
		}).join("");
	}

	function dashboardForEmployee() {
		const available = data.rooms.filter(function (item) { return statusName(item.room_status_id) === "Disponible"; }).length;
		const occupied = data.rooms.filter(function (item) { return statusName(item.room_status_id) === "Occupée"; }).length;
		const arrivals = data.reservations.filter(function (item) { return item.date_start === today; });
		const departures = data.reservations.filter(function (item) { return item.date_end === today; });
		const list = function (items, arrival) {
			if (!items.length) return emptyState(arrival ? "Aucune arrivée aujourd'hui" : "Aucun départ aujourd'hui", "Tout est à jour pour le moment.");
			return '<div class="table-wrap"><table class="table"><thead><tr><th>Client</th><th>Chambre</th><th>' + (arrival ? "Arrivée" : "Départ") + "</th></tr></thead><tbody>" + items.map(function (item) {
				return "<tr><td><span class=\"primary-cell\">" + escapeHtml(item.client_name) + '</span><span class="secondary-cell">' + escapeHtml(item.client_number) + "</span></td><td>Chambre " + escapeHtml(roomName(item.room_id)) + "</td><td>" + formatDate(arrival ? item.date_start : item.date_end) + "</td></tr>";
			}).join("") + "</tbody></table></div>";
		};
		return '<div class="row g-3">' +
			statCard("Chambres disponibles", available, "Prêtes à accueillir", "bi-door-open", "green") +
			statCard("Chambres occupées", occupied, "En cours de séjour", "bi-key", "red") +
			statCard("Arrivées du jour", arrivals.length, "Clients attendus aujourd'hui", "bi-box-arrow-in-down-right", "blue") +
			statCard("Départs du jour", departures.length, "Départs à préparer", "bi-box-arrow-up-right", "gold") +
			'</div><div class="row g-3 content-section"><div class="col-xl-6"><section class="list-card"><div class="section-heading"><h2>Arrivées du jour</h2><a href="/app/reservations">Voir les réservations</a></div>' + list(arrivals, true) + '</section></div><div class="col-xl-6"><section class="list-card"><div class="section-heading"><h2>Départs du jour</h2><a href="/app/reservations">Voir les réservations</a></div>' + list(departures, false) + "</section></div></div>";
	}

	function dashboardForManager() {
		const occupied = data.rooms.filter(function (item) { return statusName(item.room_status_id) === "Occupée"; }).length;
		const occupancy = data.rooms.length ? Math.round((occupied / data.rooms.length) * 100) : 0;
		const monthNames = [];
		const counts = [];
		const chartRules = [];
		for (let offset = 5; offset >= 0; offset--) {
			const date = new Date();
			date.setMonth(date.getMonth() - offset);
			monthNames.push(new Intl.DateTimeFormat("fr-FR", { month: "short" }).format(date));
			const count = data.reservations.filter(function (item) {
				const start = new Date(item.date_start + "T12:00:00");
				return start.getMonth() === date.getMonth() && start.getFullYear() === date.getFullYear();
			}).length;
			counts.push(count);
		}
		const max = Math.max.apply(null, counts.concat([1]));
		const bars = monthNames.map(function (month, index) {
			const height = Math.max(counts[index] ? counts[index] / max * 100 : 7, 7);
			const className = "month-height-" + index;
			chartRules.push("." + className + "{height:" + height + "%}");
			return '<div class="month-chart-item"><div class="month-bar-wrap"><div class="month-bar ' + className + '" title="' + counts[index] + ' réservation(s)"></div></div><span>' + escapeHtml(month) + "</span></div>";
		}).join("");
		const distribution = data.statuses.map(function (status) {
			const count = data.rooms.filter(function (item) { return Number(item.room_status_id) === Number(status.id); }).length;
			const percent = data.rooms.length ? Math.round(count / data.rooms.length * 100) : 0;
			const className = "status-fill-" + Number(status.id);
			chartRules.push("." + className + "{width:" + percent + "%;background:" + statusColor(status.label) + "}");
			return '<div class="distribution-row"><span>' + escapeHtml(status.label) + '</span><div class="distribution-track"><div class="distribution-fill ' + className + '"></div></div><strong>' + count + "</strong></div>";
		}).join("");
		return '<div class="row g-3">' +
			statCard("Taux d’occupation", occupancy + "%", "Chambres occupées actuellement", "bi-pie-chart", "gold") +
			statCard("Réservations", data.reservations.length, "Séjours enregistrés", "bi-calendar2-check", "blue") +
			statCard("Chambres", data.rooms.length, "Réparties sur " + data.floors.length + " étages", "bi-door-open", "green") +
			statCard("Types de chambre", data.roomTypes.length, "Catégories proposées", "bi-tags", "red") +
			'</div><style nonce="' + escapeHtml(styleNonce) + '">' + chartRules.join("") + '</style><div class="row g-3 content-section"><div class="col-xl-7"><section class="chart-card"><div class="section-heading"><h2>Réservations par mois</h2><span class="text-muted small">6 derniers mois</span></div><div class="month-chart">' + bars + '</div></section></div><div class="col-xl-5"><section class="chart-card"><div class="section-heading"><h2>Répartition des chambres</h2></div><div class="distribution-list">' + distribution + "</div></section></div></div>";
	}

	function statusColor(label) {
		const colors = { "Disponible": "#4c9a70", "Occupée": "#c95c51", "Réservée": "#5487c2", "Nettoyage": "#d79543", "Maintenance": "#8a9297" };
		return colors[label] || "#c9973f";
	}

	function dashboardForAdmin() {
		const counts = roles.map(function (role) {
			return { label: role.label, count: data.users.filter(function (user) { return Number(user.role_id) === Number(role.id); }).length };
		});
		const palette = ["green", "gold", "blue"];
		return '<div class="row g-3">' + statCard("Comptes utilisateurs", data.users.length, "Tous les comptes de l’hôtel", "bi-people", "blue") +
			counts.map(function (item, index) { return statCard(item.label + "s", item.count, "Comptes associés à ce rôle", "bi-person-badge", palette[index]); }).join("") +
			'</div><section class="content-section"><div class="section-heading"><h2>Répartition par rôle</h2><a href="/app/utilisateurs">Gérer les utilisateurs</a></div><div class="row g-3">' +
			counts.map(function (item, index) {
				return '<div class="col-md-4"><article class="surface-card access-card"><div class="stat-icon ' + palette[index] + ' mb-3"><i class="bi bi-person-badge"></i></div><h3>' + escapeHtml(item.label) + '</h3><div class="stat-value">' + item.count + '</div><div class="stat-note">compte(s)</div></article></div>';
			}).join("") + "</div></section>";
	}

	function renderReservations() {
		const manager = activeRole === "Gestionnaire";
		const title = "Réservations";
		const action = '<a class="btn btn-primary" href="/app/reservations/nouvelle"><i class="bi bi-plus-lg me-2"></i>Nouvelle réservation</a>';
		setHeading(title, "Retrouvez et suivez les séjours de votre établissement.", action);
		const lowerSearch = reservationSearch.toLocaleLowerCase("fr");
		let items = data.reservations.filter(function (item) {
			const fields = [item.client_name, item.client_number, roomName(item.room_id), userName(item.user_id)].join(" ").toLocaleLowerCase("fr");
			return (!lowerSearch || fields.indexOf(lowerSearch) !== -1) && (!reservationDate || item.date_start === reservationDate || item.date_end === reservationDate);
		});
		const pages = Math.max(1, Math.ceil(items.length / pageSize));
		reservationsPage = Math.min(reservationsPage, pages);
		const visible = items.slice((reservationsPage - 1) * pageSize, reservationsPage * pageSize);
		const content = document.getElementById("mainContent");
		content.innerHTML = '<form class="toolbar" id="reservationFilterForm"><div class="toolbar-search"><i class="bi bi-search"></i><input class="form-control" name="search" placeholder="Rechercher un client, téléphone, chambre…" value="' + escapeHtml(reservationSearch) + '"></div><input class="form-control" type="date" name="date" aria-label="Filtrer par date" value="' + escapeHtml(reservationDate) + '" style="max-width:180px"><button class="btn btn-outline-primary btn-sm px-3" type="submit">Filtrer</button><button class="btn btn-link btn-sm text-muted text-decoration-none" type="button" data-action="reset-reservation-filters">Réinitialiser</button></form><div class="table-wrap"><table class="table"><thead><tr><th>Client</th><th>Téléphone</th><th>Chambre</th><th>Début</th><th>Fin</th><th>Saisi par</th><th>Actions</th></tr></thead><tbody>' + reservationRows(visible, manager) + '</tbody></table><div class="pagination-area"><span>' + (items.length ? "Affichage de " + ((reservationsPage - 1) * pageSize + 1) + " à " + Math.min(reservationsPage * pageSize, items.length) + " sur " + items.length + " réservation(s)" : "0 réservation") + '</span><nav><ul class="pagination pagination-sm mb-0">' + Array.from({ length: pages }, function (_, index) { return '<li class="page-item ' + (index + 1 === reservationsPage ? "active" : "") + '"><button class="page-link" type="button" data-action="reservation-page" data-page="' + (index + 1) + '">' + (index + 1) + "</button></li>"; }).join("") + "</ul></nav></div></div>";
	}

	function renderReservationForm(reservation) {
		const editing = Boolean(reservation);
		setHeading(editing ? "Modifier la réservation" : "Nouvelle réservation", "Les champs marqués d’un astérisque sont obligatoires.");
		const content = document.getElementById("mainContent");
		const available = data.rooms.filter(function (item) {
			return statusName(item.room_status_id) === "Disponible" || (editing && Number(item.id) === Number(reservation.room_id));
		});
		content.innerHTML = '<form class="surface-card reservation-form" id="reservationForm" data-id="' + (editing ? reservation.id : "") + '"><div class="section-heading"><h2>Informations du séjour</h2><span class="text-muted small">Réservation · El Ma Hotel</span></div><div class="row g-3"><div class="col-md-6"><label class="form-label" for="clientName">Nom du client *</label><input class="form-control" id="clientName" name="client_name" required maxlength="255" value="' + escapeHtml(editing ? reservation.client_name : "") + '" placeholder="Ex. Amine El Fassi"></div><div class="col-md-6"><label class="form-label" for="clientPhone">Téléphone *</label><input class="form-control" id="clientPhone" name="client_number" required maxlength="20" value="' + escapeHtml(editing ? reservation.client_number : "") + '" placeholder="+212 6 00 00 00 00"></div><div class="col-md-6"><label class="form-label" for="reservationRoom">Chambre disponible *</label><select class="form-select" id="reservationRoom" name="room_id" required><option value="">Choisir une chambre</option>' + available.map(function (item) { return '<option value="' + item.id + '" ' + (editing && Number(item.id) === Number(reservation.room_id) ? "selected" : "") + ">Chambre " + item.number + " · " + escapeHtml(typeName(item.room_type_id)) + "</option>"; }).join("") + '</select><div class="form-text">Seules les chambres disponibles sont proposées.</div></div><div class="col-md-3"><label class="form-label" for="dateStart">Date de début *</label><input class="form-control" id="dateStart" type="date" name="date_start" required value="' + escapeHtml(editing ? reservation.date_start : today) + '"></div><div class="col-md-3"><label class="form-label" for="dateEnd">Date de fin</label><input class="form-control" id="dateEnd" type="date" name="date_end" value="' + escapeHtml(editing ? reservation.date_end : "") + '"><div class="form-text">Facultative.</div></div></div><div class="form-divider"></div><div class="d-flex flex-wrap gap-2"><button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2 me-2"></i>' + (editing ? "Enregistrer les modifications" : "Créer la réservation") + '</button><a class="btn btn-light border px-4" href="/app/reservations">Annuler</a></div></form>';
	}

	function renderRooms() {
		const manager = activeRole === "Gestionnaire";
		setHeading("Chambres", "Consultez les chambres, leurs équipements et leur état.", manager ? '<button class="btn btn-primary" data-action="add-room"><i class="bi bi-plus-lg me-2"></i>Ajouter une chambre</button>' : "");
		const content = document.getElementById("mainContent");
		const statusOptions = '<option value="">Tous les statuts</option>' + data.statuses.map(function (item) { return '<option value="' + item.id + '">' + escapeHtml(item.label) + "</option>"; }).join("");
		const typeOptions = '<option value="">Tous les types</option>' + data.roomTypes.map(function (item) { return '<option value="' + item.id + '">' + escapeHtml(item.label) + "</option>"; }).join("");
		content.innerHTML = '<div class="toolbar"><select class="form-select" id="roomStatusFilter" aria-label="Filtrer par statut" style="max-width:190px">' + statusOptions + '</select><select class="form-select" id="roomTypeFilter" aria-label="Filtrer par type" style="max-width:200px">' + typeOptions + '</select><span class="text-muted small ms-auto">' + data.rooms.length + " chambres au total</span></div><div id=\"roomGroups\"></div>";
		document.getElementById("roomStatusFilter").addEventListener("change", renderRoomGroups);
		document.getElementById("roomTypeFilter").addEventListener("change", renderRoomGroups);
		renderRoomGroups();
	}

	function renderRoomGroups() {
		const target = document.getElementById("roomGroups");
		if (!target) return;
		const statusFilter = document.getElementById("roomStatusFilter").value;
		const typeFilter = document.getElementById("roomTypeFilter").value;
		const matching = data.rooms.filter(function (item) {
			return (!statusFilter || Number(item.room_status_id) === Number(statusFilter)) && (!typeFilter || Number(item.room_type_id) === Number(typeFilter));
		});
		if (!matching.length) {
			target.innerHTML = '<div class="surface-card">' + emptyState("Aucune chambre trouvée", "Modifiez les filtres pour afficher d’autres chambres.") + "</div>";
			return;
		}
		target.innerHTML = data.floors.map(function (floor) {
			const rooms = matching.filter(function (item) { return Number(item.floor_id) === Number(floor.id); }).sort(function (a, b) { return a.number - b.number; });
			if (!rooms.length) return "";
			return '<section><h2 class="floor-heading"><i class="bi bi-layers"></i>' + escapeHtml(floor.label) + " <span class=\"text-muted fw-normal\">(" + rooms.length + ")</span></h2><div class=\"room-grid\">" + rooms.map(function (item) {
				return '<article class="room-card" role="button" tabindex="0" data-action="view-room" data-id="' + item.id + '"><div class="room-card-top"><span class="room-number">' + item.number + "</span>" + statusBadge(statusName(item.room_status_id)) + '</div><div class="room-card-type">' + escapeHtml(typeName(item.room_type_id)) + '</div><div class="room-card-foot"><span class="floor-small">' + escapeHtml(floor.label) + '</span><i class="bi bi-arrow-up-right text-muted small"></i></div></article>';
			}).join("") + "</div></section>";
		}).join("");
	}

	function renderSimpleTable(group) {
		const manager = activeRole === "Gestionnaire";
		const config = {
			"types-de-chambre": { key: "roomTypes", title: "Types de chambre", singular: "type de chambre", desc: "Définissez les catégories proposées par l’hôtel." },
			"etages": { key: "floors", title: "Étages", singular: "étage", desc: "Organisez les chambres par étage." },
			"statuts": { key: "statuses", title: "Statuts", singular: "statut", desc: "Gérez les états opérationnels des chambres." },
			"mobilier": { key: "furniture", title: "Mobilier", singular: "élément de mobilier", desc: "Gérez les éléments d’ameublement des chambres." }
		}[group];
		if (!config || !manager) return;
		setHeading(config.title, config.desc, '<button class="btn btn-primary" data-action="add-reference" data-group="' + group + '"><i class="bi bi-plus-lg me-2"></i>Ajouter</button>');
		const items = data[config.key];
		const rows = items.length ? items.map(function (item) {
			const usage = group === "types-de-chambre" ? data.rooms.filter(function (roomItem) { return Number(roomItem.room_type_id) === Number(item.id); }).length :
				group === "etages" ? data.rooms.filter(function (roomItem) { return Number(roomItem.floor_id) === Number(item.id); }).length :
					group === "statuts" ? data.rooms.filter(function (roomItem) { return Number(roomItem.room_status_id) === Number(item.id); }).length :
						data.roomFurniture.filter(function (link) { return Number(link.furniture_id) === Number(item.id); }).length;
			return '<tr><td><span class="primary-cell">' + escapeHtml(item.label) + "</span></td><td>" + usage + '</td><td class="text-end"><button class="action-button" title="Modifier" data-action="edit-reference" data-group="' + group + '" data-id="' + item.id + '"><i class="bi bi-pencil"></i></button><button class="action-button text-danger" title="Supprimer" data-action="delete-reference" data-group="' + group + '" data-id="' + item.id + '"><i class="bi bi-trash3"></i></button></td></tr>';
		}).join("") : '<tr><td colspan="3">' + emptyState("Aucun élément", "Ajoutez un premier élément pour commencer.") + "</td></tr>";
		document.getElementById("mainContent").innerHTML = '<div class="table-wrap"><table class="table"><thead><tr><th>Libellé</th><th>Éléments associés</th><th class="text-end">Actions</th></tr></thead><tbody>' + rows + "</tbody></table></div>";
	}

	function renderUsers() {
		setHeading("Utilisateurs", "Gérez les comptes et les rôles d’accès de l’équipe.", '<button class="btn btn-primary" data-action="add-user"><i class="bi bi-person-plus me-2"></i>Créer un utilisateur</button>');
		const users = data.users;
		const rows = users.length ? users.map(function (user) {
			const role = byId(roles, user.role_id);
			return '<tr><td><div class="user-cell"><span class="mini-avatar">' + initials(user.username) + '</span><span class="primary-cell">' + escapeHtml(user.username) + "</span></div></td><td>" + escapeHtml(user.email) + '</td><td><span class="role-badge">' + escapeHtml(role ? role.label : "Sans rôle") + '</span></td><td class="text-end"><button class="action-button" title="Modifier" data-action="edit-user" data-id="' + user.id + '"><i class="bi bi-pencil"></i></button><button class="action-button text-danger" title="Supprimer" data-action="delete-user" data-id="' + user.id + '"><i class="bi bi-trash3"></i></button></td></tr>';
		}).join("") : '<tr><td colspan="4">' + emptyState("Aucun utilisateur", "Créez un compte pour votre équipe.") + "</td></tr>";
		document.getElementById("mainContent").innerHTML = '<div class="toolbar"><div class="toolbar-search"><i class="bi bi-search"></i><input class="form-control" id="userSearch" placeholder="Rechercher par nom ou e-mail"></div><span class="text-muted small ms-auto">' + users.length + " compte(s)</span></div><div class=\"table-wrap\"><table class=\"table\"><thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th class=\"text-end\">Actions</th></tr></thead><tbody id=\"userRows\">" + rows + "</tbody></table></div>";
		document.getElementById("userSearch").addEventListener("input", function (event) {
			const query = event.target.value.toLocaleLowerCase("fr");
			const rows = Array.from(document.querySelectorAll("#userRows tr:not([data-user-empty])"));
			const visibleRows = rows.filter(function (row) {
				const visible = !query || row.textContent.toLocaleLowerCase("fr").includes(query);
				row.hidden = !visible;
				return visible;
			});
			let emptyRow = document.querySelector("#userRows [data-user-empty]");
			if (!visibleRows.length && !emptyRow) {
				document.getElementById("userRows").insertAdjacentHTML("beforeend", '<tr data-user-empty><td colspan="4">' + emptyState("Aucun utilisateur trouvé", "Essayez une autre recherche.") + "</td></tr>");
			} else if (visibleRows.length && emptyRow) {
				emptyRow.remove();
			}
		});
	}

	function renderRoles() {
		setHeading("Rôles et droits", "Les accès sont définis selon les responsabilités de chaque équipe.");
		const routeAccess = JSON.parse(document.body.getAttribute("data-route-access") || "{}");
		const access = roles.map(function (role) {
			return {
				role: role.label,
				pages: Object.keys(routeAccess).filter(function (page) {
					return routeAccess[page].indexOf(role.label) !== -1;
				}).map(pageTitle)
			};
		});
		document.getElementById("mainContent").innerHTML = '<div class="access-grid">' + access.map(function (item, index) {
			return '<article class="surface-card access-card"><div class="stat-icon ' + ["green", "gold", "blue"][index] + ' mb-3"><i class="bi ' + ["bi-person", "bi-briefcase", "bi-shield-lock"][index] + '"></i></div><h3>' + item.role + '</h3><p class="text-muted small">Accès autorisés</p><ul>' + item.pages.map(function (page) { return "<li>" + page + "</li>"; }).join("") + "</ul></article>";
		}).join("") + "</div>";
	}

	function renderProfile() {
		const user = HotelAuth.current();
		setHeading("Mon profil", "Consultez et mettez à jour les informations de votre compte.");
		document.getElementById("mainContent").innerHTML = '<form class="surface-card reservation-form" id="profileForm"><div class="d-flex align-items-center gap-3 mb-4"><span class="user-avatar" id="profileAvatar">' + initials(user.username) + '</span><div><strong>' + escapeHtml(user.role) + '</strong><div class="text-muted small">Compte de démonstration</div></div></div><div class="row g-3"><div class="col-md-6"><label class="form-label" for="profileName">Nom d’utilisateur</label><input class="form-control" id="profileName" name="username" maxlength="255" required value="' + escapeHtml(user.username) + '"></div><div class="col-md-6"><label class="form-label" for="profileEmail">Adresse e-mail</label><input class="form-control" id="profileEmail" type="email" name="email" required value="' + escapeHtml(user.email) + '"></div><div class="col-12"><div class="form-divider"></div><h2 class="h6 mb-3">Modifier le mot de passe</h2></div><div class="col-md-6"><label class="form-label" for="profilePassword">Nouveau mot de passe</label><input class="form-control" id="profilePassword" type="password" name="password" minlength="8" placeholder="Laisser vide pour ne pas le modifier"></div><div class="col-md-6"><label class="form-label" for="profileConfirm">Confirmer le mot de passe</label><input class="form-control" id="profileConfirm" type="password" name="password_confirm" minlength="8" placeholder="Confirmer le nouveau mot de passe"></div><div class="col-12"><button class="btn btn-primary px-4" type="submit">Enregistrer le profil</button></div></div></form>';
	}

	function renderApp() {
		const auth = HotelAuth.current();
		if (!auth) {
			window.location.replace("/connexion");
			return;
		}
		activeRole = auth.role;
		const routeAccess = JSON.parse(document.body.getAttribute("data-route-access") || "{}");
		if (!HotelAuth.canAccess(activeRole, routeAccess[currentPage] || [])) {
			currentPage = "non-autorise";
		}
		const name = document.getElementById("userName");
		const role = document.getElementById("userRole");
		const avatar = document.getElementById("userAvatar");
		if (name) name.textContent = auth.username;
		if (role) role.textContent = auth.role;
		if (avatar) avatar.textContent = initials(auth.username);
		renderNavigation(auth.role);
		const content = document.getElementById("mainContent");
		if (currentPage === "non-autorise") {
			setHeading("Accès refusé", "Cette page n’est pas accessible avec votre rôle.");
			content.innerHTML = '<section class="surface-card p-5 text-center"><div class="stat-icon red mx-auto mb-3"><i class="bi bi-shield-lock"></i></div><h2 class="h4">Accès refusé</h2><p class="text-muted">Votre rôle actuel ne permet pas de consulter cette page.</p><a class="btn btn-primary mt-2" href="/app/tableau-de-bord">Retour au tableau de bord</a></section>';
			return;
		}
		if (currentPage === "tableau-de-bord") {
			setHeading("Tableau de bord", "Bonjour " + auth.username + ", voici les informations de votre établissement.");
			content.innerHTML = auth.role === "Utilisateur" ? dashboardForEmployee() : auth.role === "Gestionnaire" ? dashboardForManager() : dashboardForAdmin();
		} else if (currentPage === "reservations") {
			setHeading("Réservations", "Retrouvez et suivez les séjours de votre établissement.", '<a class="btn btn-primary" href="/app/reservations/nouvelle"><i class="bi bi-plus-lg me-2"></i>Nouvelle réservation</a>');
			return;
		} else if (currentPage === "nouvelle-reservation") {
			setHeading("Nouvelle réservation", "Les champs marqués d’un astérisque sont obligatoires.");
			return;
		} else if (currentPage === "clients") {
			const clientPage = document.querySelector("[data-client-view]");
			const clientView = clientPage ? clientPage.getAttribute("data-client-view") : "not-found";
			const headings = {
				list: ["Clients", "Consultez et gérez les clients de votre établissement."],
				create: ["Nouveau client", "Ajoutez les coordonnées d’un client à votre répertoire."],
				edit: ["Modifier le client", "Mettez à jour les coordonnées du client."],
				detail: ["Détail du client", "Consultez les coordonnées et les réservations associées."],
				"not-found": ["Page introuvable", "Ce client ou cette page n’existe pas."]
			};
			const heading = headings[clientView] || headings["not-found"];
			const action = clientView === "list"
				? '<a class="btn btn-primary" href="/app/clients/nouveau"><i class="bi bi-person-plus me-2"></i>Nouveau client</a>'
				: "";
			setHeading(heading[0], heading[1], action);
		} else if (currentPage === "produits") {
			const productPage = document.querySelector("[data-product-view]");
			const productView = productPage ? productPage.getAttribute("data-product-view") : "list";
			const headings = {
				list: ["Produits", "Consultez les produits proposés par l’hôtel, classés par catégorie."],
				detail: ["Détail du produit", "Consultez les informations de ce produit."],
				create: ["Nouveau produit", "Ajoutez un produit au catalogue de l’hôtel."],
				edit: ["Modifier le produit", "Mettez à jour les informations du produit."],
				"not-found": ["Produit introuvable", "Ce produit n’existe pas ou a été retiré du catalogue."]
			};
			const heading = headings[productView] || headings["not-found"];
			const canWrite = auth.role === "Gestionnaire" || auth.role === "Administrateur";
			const action = productView === "list" && canWrite
				? '<a class="btn btn-primary" href="/app/produits/nouveau"><i class="bi bi-plus-lg me-2"></i>Nouveau produit</a>'
				: "";
			setHeading(heading[0], heading[1], action);
		} else if (currentPage === "chambres") {
			renderRooms();
		} else if (["types-de-chambre", "etages", "statuts", "mobilier"].indexOf(currentPage) !== -1) {
			renderSimpleTable(currentPage);
		} else if (currentPage === "utilisateurs") {
			renderUsers();
		} else if (currentPage === "roles-et-droits") {
			renderRoles();
		} else if (currentPage === "mon-profil") {
			renderProfile();
		}
	}

	function publicRoomCard(type, index) {
		const images = [
			"https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80",
			"https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80",
			"https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=900&q=80"
		];
		const amenities = [
			["Lit double", "Bureau", "Armoire"],
			["Lit double", "Fauteuil", "Balcon aménagé"],
			["Lit double", "Canapé", "Baignoire"]
		][index % 3];
		return '<div class="col-md-6 col-xl-4"><article class="stay-card"><img src="' + images[index % images.length] + '" alt="' + escapeHtml(type.label) + '"><div class="stay-card-body"><span class="eyebrow">El Ma Hotel</span><h3>' + escapeHtml(type.label) + '</h3><p>' + ["Un espace accueillant et fonctionnel, pensé pour un séjour en toute simplicité.", "Un confort supplémentaire et une atmosphère douce pour profiter pleinement du séjour.", "Un écrin généreux et raffiné, idéal pour s’offrir une parenthèse privilégiée."][index % 3] + '</p><div class="stay-amenities">' + amenities.map(function (item) { return "<span>" + item + "</span>"; }).join("") + "</div></div></article></div>";
	}

	function renderHome() {
		const target = document.getElementById("featuredRooms");
		if (target) target.innerHTML = data.roomTypes.map(publicRoomCard).join("");
	}

	function renderPublicRooms() {
		const target = document.getElementById("publicRoomList");
		if (target) target.innerHTML = data.roomTypes.map(publicRoomCard).join("");
	}

	function renderPublic() {
		if (currentPage === "accueil") return renderHome();
		if (currentPage === "chambres") return renderPublicRooms();
	}

	function showToast(message, type) {
		const container = document.getElementById("toastContainer");
		if (!container) return;
		const item = document.createElement("div");
		item.className = "toast align-items-center toast-" + (type === "error" ? "error" : "success");
		item.setAttribute("role", "status");
		item.innerHTML = '<div class="d-flex"><div class="toast-body"><i class="bi ' + (type === "error" ? "bi-exclamation-circle text-danger" : "bi-check-circle text-success") + ' me-2"></i>' + escapeHtml(message) + '</div><button type="button" class="btn-close me-3 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button></div>';
		container.appendChild(item);
		const toast = new bootstrap.Toast(item, { delay: 3500 });
		item.addEventListener("hidden.bs.toast", function () { item.remove(); });
		toast.show();
	}

	function showModal(content, title) {
		const modalContent = document.getElementById("modalContent");
		if (typeof content === "string") {
			modalContent.innerHTML = content;
		} else {
			modalContent.replaceChildren(content);
		}
		const modalElement = document.getElementById("appModal");
		modalElement.querySelector(".modal-dialog").classList.remove("modal-lg");
		if (title === "Chambre" || title === "Réservation") modalElement.querySelector(".modal-dialog").classList.add("modal-lg");
		bootstrap.Modal.getOrCreateInstance(modalElement).show();
	}

	function closeModal() {
		const modalElement = document.getElementById("appModal");
		if (modalElement) bootstrap.Modal.getOrCreateInstance(modalElement).hide();
	}

	function showReservation(reservation, editable) {
		const roomItem = room(reservation.room_id);
		const content = '<div class="modal-header"><div><span class="eyebrow">Réservation #' + reservation.id + '</span><h2 class="modal-title fs-5 mt-1">' + escapeHtml(reservation.client_name) + '</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div><div class="modal-body"><div class="row g-3"><div class="col-md-6"><div class="text-muted small mb-1">Téléphone</div><strong>' + escapeHtml(reservation.client_number) + '</strong></div><div class="col-md-6"><div class="text-muted small mb-1">Chambre</div><strong>' + (roomItem ? roomItem.number + " · " + escapeHtml(typeName(roomItem.room_type_id)) : "—") + '</strong></div><div class="col-md-6"><div class="text-muted small mb-1">Date de début</div><strong>' + formatDate(reservation.date_start) + '</strong></div><div class="col-md-6"><div class="text-muted small mb-1">Date de fin</div><strong>' + formatDate(reservation.date_end) + '</strong></div><div class="col-12"><div class="text-muted small mb-1">Saisi par</div><strong>' + escapeHtml(userName(reservation.user_id)) + '</strong></div></div></div><div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Fermer</button>' + (editable ? '<button class="btn btn-primary" data-action="edit-reservation" data-id="' + reservation.id + '">Modifier</button>' : "") + "</div>";
		showModal(content, "Réservation");
	}

	function showRoom(roomItem) {
		const floor = byId(data.floors, roomItem.floor_id);
		const furnitureRows = data.roomFurniture.filter(function (link) { return Number(link.room_id) === Number(roomItem.id); });
		const furnitureLabels = furnitureRows.map(function (link) { const item = byId(data.furniture, link.furniture_id); return item ? item.label : null; }).filter(Boolean);
		const manager = activeRole === "Gestionnaire";
		const canChangeStatus = activeRole === "Gestionnaire" || activeRole === "Utilisateur";
		const template = document.getElementById("roomDetailTemplate");
		if (!template) return;
		const content = template.content.cloneNode(true);
		content.querySelector("[data-room-floor]").textContent = floor ? floor.label : "Étage";
		content.querySelector("[data-room-number]").textContent = roomItem.number;
		content.querySelector("[data-room-type]").textContent = typeName(roomItem.room_type_id);
		content.querySelector("[data-room-status]").innerHTML = statusBadge(statusName(roomItem.room_status_id));
		content.querySelector("[data-room-furniture-count]").textContent = furnitureRows.length;
		const furnitureList = content.querySelector("[data-room-furniture]");
		const noFurniture = content.querySelector("[data-room-no-furniture]");
		if (furnitureLabels.length) {
			furnitureList.innerHTML = furnitureLabels.map(function (label) {
				return '<span class="furniture-chip"><i class="bi bi-check2 me-1"></i>' + escapeHtml(label) + "</span>";
			}).join("");
			noFurniture.remove();
		} else {
			furnitureList.remove();
			noFurniture.innerHTML = emptyState("Aucun mobilier associé", "Ajoutez des éléments depuis la gestion des chambres.");
		}
		const statusForm = content.querySelector("#roomStatusForm");
		statusForm.dataset.id = roomItem.id;
		statusForm.hidden = !canChangeStatus;
		statusForm.elements.room_status_id.innerHTML = options(data.statuses, roomItem.room_status_id);
		const managerControls = content.querySelector("[data-room-manager-controls]");
		managerControls.hidden = !manager;
		managerControls.querySelector('[data-action="delete-room"]').dataset.id = roomItem.id;
		managerControls.querySelector('[data-action="edit-room"]').dataset.id = roomItem.id;
		showModal(content, "Chambre");
	}

	function options(list, selected, firstLabel) {
		return (firstLabel ? '<option value="">' + firstLabel + "</option>" : "") + list.map(function (item) {
			return '<option value="' + item.id + '" ' + (selected != null && Number(item.id) === Number(selected) ? "selected" : "") + ">" + escapeHtml(item.label) + "</option>";
		}).join("");
	}

	function roomEditor(item) {
		const editing = Boolean(item);
		const furnitureIds = editing ? data.roomFurniture.filter(function (link) { return Number(link.room_id) === Number(item.id); }).map(function (link) { return Number(link.furniture_id); }) : [];
		showModal('<div class="modal-header"><h2 class="modal-title fs-5">' + (editing ? "Modifier la chambre" : "Ajouter une chambre") + '</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div><form id="roomForm" data-id="' + (editing ? item.id : "") + '"><div class="modal-body"><div class="mb-3"><label class="form-label" for="roomNumber">Numéro *</label><input class="form-control" id="roomNumber" name="number" type="number" min="1" required value="' + (editing ? item.number : "") + '"></div><div class="mb-3"><label class="form-label" for="roomType">Type de chambre *</label><select class="form-select" id="roomType" name="room_type_id" required>' + options(data.roomTypes, editing ? item.room_type_id : null, "Choisir un type") + '</select></div><div class="mb-3"><label class="form-label" for="roomFloor">Étage *</label><select class="form-select" id="roomFloor" name="floor_id" required>' + options(data.floors, editing ? item.floor_id : null, "Choisir un étage") + '</select></div><div class="mb-3"><label class="form-label" for="roomStatus">Statut *</label><select class="form-select" id="roomStatus" name="room_status_id" required>' + options(data.statuses, editing ? item.room_status_id : 1) + '</select></div><div class="mb-2"><label class="form-label" for="roomFurniture">Mobilier</label><select class="form-select" id="roomFurniture" name="furniture_ids" multiple size="5">' + data.furniture.map(function (furniture) { return '<option value="' + furniture.id + '" ' + (furnitureIds.indexOf(Number(furniture.id)) !== -1 ? "selected" : "") + ">" + escapeHtml(furniture.label) + "</option>"; }).join("") + '</select><div class="form-text">Chaque sélection ajoute une ligne de mobilier à la chambre.</div></div></div><div class="modal-footer"><button class="btn btn-light border" type="button" data-bs-dismiss="modal">Annuler</button><button class="btn btn-primary" type="submit">Enregistrer</button></div></form>', "Chambre");
	}

	function referenceEditor(group, item) {
		const groupData = { "types-de-chambre": ["roomTypes", "type de chambre"], "etages": ["floors", "étage"], "statuts": ["statuses", "statut"], "mobilier": ["furniture", "élément de mobilier"] }[group];
		const editing = Boolean(item);
		showModal('<div class="modal-header"><h2 class="modal-title fs-5">' + (editing ? "Modifier" : "Ajouter") + " " + groupData[1] + '</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div><form id="referenceForm" data-group="' + group + '" data-id="' + (editing ? item.id : "") + '"><div class="modal-body"><label class="form-label" for="referenceLabel">Libellé *</label><input class="form-control" id="referenceLabel" name="label" required maxlength="255" value="' + escapeHtml(editing ? item.label : "") + '" placeholder="Saisir un libellé"></div><div class="modal-footer"><button class="btn btn-light border" type="button" data-bs-dismiss="modal">Annuler</button><button class="btn btn-primary" type="submit">Enregistrer</button></div></form>', "Élément");
	}

	function userEditor(item) {
		const editing = Boolean(item);
		const roleOptions = roles.map(function (role) { return '<option value="' + role.id + '" ' + (editing && Number(item.role_id) === Number(role.id) ? "selected" : "") + ">" + role.label + "</option>"; }).join("");
		showModal('<div class="modal-header"><h2 class="modal-title fs-5">' + (editing ? "Modifier l’utilisateur" : "Créer un utilisateur") + '</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div><form id="userForm" data-id="' + (editing ? item.id : "") + '"><div class="modal-body"><div class="mb-3"><label class="form-label" for="userNameInput">Nom d’utilisateur *</label><input class="form-control" id="userNameInput" name="username" maxlength="255" required value="' + escapeHtml(editing ? item.username : "") + '"></div><div class="mb-3"><label class="form-label" for="userEmailInput">Adresse e-mail *</label><input class="form-control" id="userEmailInput" type="email" name="email" maxlength="255" required value="' + escapeHtml(editing ? item.email : "") + '"></div><div><label class="form-label" for="userRoleInput">Rôle *</label><select class="form-select" id="userRoleInput" name="role_id" required>' + roleOptions + "</select></div></div><div class=\"modal-footer\"><button class=\"btn btn-light border\" type=\"button\" data-bs-dismiss=\"modal\">Annuler</button><button class=\"btn btn-primary\" type=\"submit\">Enregistrer</button></div></form>", "Utilisateur");
	}

	function deleteReference(group, id) {
		const key = { "types-de-chambre": "roomTypes", "etages": "floors", "statuts": "statuses", "mobilier": "furniture" }[group];
		const item = byId(data[key], id);
		if (!item || !window.confirm('Supprimer « ' + item.label + ' » ? Cette action est définitive.')) return;
		const used = group === "types-de-chambre" ? data.rooms.some(function (entry) { return Number(entry.room_type_id) === Number(id); }) :
			group === "etages" ? data.rooms.some(function (entry) { return Number(entry.floor_id) === Number(id); }) :
				group === "statuts" ? data.rooms.some(function (entry) { return Number(entry.room_status_id) === Number(id); }) :
					data.roomFurniture.some(function (entry) { return Number(entry.furniture_id) === Number(id); });
		if (used) {
			showToast("Impossible de supprimer cet élément : il est utilisé par une chambre.", "error");
			return;
		}
		data[key] = data[key].filter(function (entry) { return Number(entry.id) !== Number(id); });
		saveData();
		showToast("Élément supprimé.");
		renderApp();
	}

	document.addEventListener("click", function (event) {
		const actionElement = event.target.closest("[data-action]");
		if (actionElement) {
			const action = actionElement.getAttribute("data-action");
			const id = actionElement.getAttribute("data-id");
			if (action === "view-reservation") showReservation(byId(data.reservations, id), activeRole === "Gestionnaire");
			if (action === "edit-reservation") {
				const selected = byId(data.reservations, id);
				if (selected) {
					closeModal();
					renderReservationForm(selected);
				}
			}
			if (action === "delete-reservation") {
				const selected = byId(data.reservations, id);
				if (selected && window.confirm("Supprimer la réservation de " + selected.client_name + " ?")) {
					data.reservations = data.reservations.filter(function (entry) { return Number(entry.id) !== Number(id); });
					const selectedRoom = room(selected.room_id);
					if (selectedRoom && statusName(selectedRoom.room_status_id) === "Réservée" && !data.reservations.some(function (entry) { return Number(entry.room_id) === Number(selectedRoom.id); })) {
						selectedRoom.room_status_id = 1;
					}
					saveData();
					showToast("Réservation supprimée.");
					renderReservations();
				}
			}
			if (action === "reservation-page") {
				reservationsPage = Number(actionElement.getAttribute("data-page"));
				renderReservations();
			}
			if (action === "reset-reservation-filters") {
				reservationSearch = "";
				reservationDate = "";
				reservationsPage = 1;
				renderReservations();
			}
			if (action === "view-room") showRoom(byId(data.rooms, id));
			if (action === "add-room") roomEditor(null);
			if (action === "edit-room") {
				const selected = byId(data.rooms, id);
				closeModal();
				if (selected) roomEditor(selected);
			}
			if (action === "delete-room") {
				const selected = byId(data.rooms, id);
				if (selected && data.reservations.some(function (item) { return Number(item.room_id) === Number(selected.id); })) {
					showToast("Cette chambre est associée à des réservations et ne peut pas être supprimée.", "error");
				} else if (selected && window.confirm("Supprimer la chambre " + selected.number + " ?")) {
					data.rooms = data.rooms.filter(function (item) { return Number(item.id) !== Number(selected.id); });
					data.roomFurniture = data.roomFurniture.filter(function (item) { return Number(item.room_id) !== Number(selected.id); });
					saveData();
					closeModal();
					showToast("Chambre supprimée.");
					renderRooms();
				}
			}
			if (action === "add-reference") referenceEditor(actionElement.getAttribute("data-group"), null);
			if (action === "edit-reference") {
				const group = actionElement.getAttribute("data-group");
				const key = { "types-de-chambre": "roomTypes", "etages": "floors", "statuts": "statuses", "mobilier": "furniture" }[group];
				referenceEditor(group, byId(data[key], id));
			}
			if (action === "delete-reference") deleteReference(actionElement.getAttribute("data-group"), id);
			if (action === "add-user") userEditor(null);
			if (action === "edit-user") userEditor(byId(data.users, id));
			if (action === "delete-user") {
				const selected = byId(data.users, id);
				if (selected && activeRole !== "Administrateur") return;
				if (selected && selected.email.toLowerCase() === ((HotelAuth.current() || {}).email || "").toLowerCase()) {
					showToast("Vous ne pouvez pas supprimer votre propre compte.", "error");
				} else if (selected && window.confirm("Supprimer le compte de " + selected.username + " ?")) {
					if (data.reservations.some(function (entry) { return Number(entry.user_id) === Number(selected.id); })) {
						showToast("Ce compte est associé à des réservations et ne peut pas être supprimé.", "error");
					} else {
						data.users = data.users.filter(function (entry) { return Number(entry.id) !== Number(id); });
						saveData();
						showToast("Utilisateur supprimé.");
						renderUsers();
					}
				}
			}
			if (action === "toggle-password") {
				const input = document.getElementById(actionElement.getAttribute("data-target"));
				if (input) {
					input.type = input.type === "password" ? "text" : "password";
					actionElement.innerHTML = '<i class="bi ' + (input.type === "password" ? "bi-eye" : "bi-eye-slash") + '"></i>';
				}
			}
		}
		if (event.target.closest("#sidebarToggle")) document.body.classList.toggle(window.innerWidth < 992 ? "sidebar-open" : "sidebar-collapsed");
		if (event.target.closest("#sidebarScrim")) document.body.classList.remove("sidebar-open");
		if (event.target.closest("#resendVerification")) showToast("E-mail de vérification renvoyé.");
		if (event.target.closest("#verifyAddress")) {
			showToast("Adresse vérifiée.");
			window.setTimeout(function () { window.location.href = "/connexion"; }, 800);
		}
	});

	document.addEventListener("submit", function (event) {
		const form = event.target;
		const confirmation = form.getAttribute("data-confirm");
		if (confirmation && !window.confirm(confirmation)) {
			event.preventDefault();
			return;
		}
		if (form.id === "reservationFilterForm") {
			event.preventDefault();
			reservationSearch = form.elements.search.value.trim();
			reservationDate = form.elements.date.value;
			reservationsPage = 1;
			renderReservations();
		}
		if (form.id === "reservationForm") {
			return;
			const values = new FormData(form);
			const start = values.get("date_start");
			const end = values.get("date_end");
			if (end && end <= start) {
				showToast("La date de fin doit être postérieure à la date de début.", "error");
				form.elements.date_end.focus();
				return;
			}
			const selectedRoom = byId(data.rooms, values.get("room_id"));
			if (!selectedRoom || (statusName(selectedRoom.room_status_id) !== "Disponible" && Number(selectedRoom.id) !== Number(byId(data.reservations, form.dataset.id) ? byId(data.reservations, form.dataset.id).room_id : 0))) {
				showToast("Cette chambre n’est plus disponible. Choisissez-en une autre.", "error");
				return;
			}
			const existing = byId(data.reservations, form.dataset.id);
			const record = {
				id: existing ? existing.id : Math.max(0, ...data.reservations.map(function (item) { return Number(item.id); })) + 1,
				room_id: Number(values.get("room_id")),
				client_name: values.get("client_name").trim(),
				client_number: values.get("client_number").trim(),
				user_id: (function () {
					const auth = HotelAuth.current();
					const matchingUser = auth && data.users.find(function (item) { return item.email.toLowerCase() === auth.email.toLowerCase(); });
					return matchingUser ? Number(matchingUser.id) : (activeRole === "Administrateur" ? 6 : activeRole === "Gestionnaire" ? 4 : 1);
				})(),
				date_start: start,
				date_end: end || null
			};
			if (existing) {
				const previousRoomId = Number(existing.room_id);
				Object.assign(existing, record);
				if (previousRoomId !== Number(selectedRoom.id)) {
					const previousRoom = byId(data.rooms, previousRoomId);
					if (previousRoom && statusName(previousRoom.room_status_id) === "Réservée" && !data.reservations.some(function (item) { return Number(item.room_id) === previousRoomId; })) previousRoom.room_status_id = 1;
				}
			} else {
				data.reservations.push(record);
			}
			selectedRoom.room_status_id = 3;
			saveData();
			showToast(existing ? "Réservation modifiée." : "Réservation créée.");
			window.location.href = "/app/reservations";
		}
		if (form.id === "roomStatusForm") {
			event.preventDefault();
			const item = byId(data.rooms, form.dataset.id);
			if (item) {
				item.room_status_id = Number(form.elements.room_status_id.value);
				saveData();
				showToast("Statut de la chambre mis à jour.");
				closeModal();
				renderRooms();
			}
		}
		if (form.id === "roomForm") {
			event.preventDefault();
			const values = new FormData(form);
			const number = Number(values.get("number"));
			const existing = byId(data.rooms, form.dataset.id);
			if (data.rooms.some(function (item) { return Number(item.number) === number && (!existing || Number(item.id) !== Number(existing.id)); })) {
				showToast("Ce numéro de chambre existe déjà.", "error");
				return;
			}
			const record = {
				id: existing ? existing.id : Math.max(0, ...data.rooms.map(function (item) { return Number(item.id); })) + 1,
				number: number,
				room_type_id: Number(values.get("room_type_id")),
				floor_id: Number(values.get("floor_id")),
				room_status_id: Number(values.get("room_status_id"))
			};
			if (existing) Object.assign(existing, record);
			else data.rooms.push(record);
			data.roomFurniture = data.roomFurniture.filter(function (link) { return Number(link.room_id) !== Number(record.id); });
			Array.from(form.elements.furniture_ids.selectedOptions).forEach(function (option) {
				data.roomFurniture.push({ id: Math.max(0, ...data.roomFurniture.map(function (item) { return Number(item.id); })) + 1, room_id: record.id, furniture_id: Number(option.value) });
			});
			saveData();
			closeModal();
			showToast(existing ? "Chambre modifiée." : "Chambre ajoutée.");
			renderRooms();
		}
		if (form.id === "referenceForm") {
			event.preventDefault();
			const group = form.dataset.group;
			const key = { "types-de-chambre": "roomTypes", "etages": "floors", "statuts": "statuses", "mobilier": "furniture" }[group];
			const existing = byId(data[key], form.dataset.id);
			const label = form.elements.label.value.trim();
			if (data[key].some(function (item) { return item.label.toLocaleLowerCase("fr") === label.toLocaleLowerCase("fr") && (!existing || Number(item.id) !== Number(existing.id)); })) {
				showToast("Ce libellé existe déjà.", "error");
				return;
			}
			if (existing) existing.label = label;
			else data[key].push({ id: Math.max(0, ...data[key].map(function (item) { return Number(item.id); })) + 1, label: label });
			saveData();
			closeModal();
			showToast(existing ? "Modification enregistrée." : "Élément ajouté.");
			renderSimpleTable(group);
		}
		if (form.id === "userForm") {
			event.preventDefault();
			const values = new FormData(form);
			const existing = byId(data.users, form.dataset.id);
			const username = values.get("username").trim();
			const email = values.get("email").trim();
			if (data.users.some(function (item) { return item.username.toLowerCase() === username.toLowerCase() && (!existing || Number(item.id) !== Number(existing.id)); })) {
				showToast("Ce nom d’utilisateur est déjà utilisé.", "error");
				return;
			}
			if (data.users.some(function (item) { return item.email.toLowerCase() === email.toLowerCase() && (!existing || Number(item.id) !== Number(existing.id)); })) {
				showToast("Cette adresse e-mail est déjà utilisée.", "error");
				return;
			}
			const record = {
				id: existing ? existing.id : Math.max(0, ...data.users.map(function (item) { return Number(item.id); })) + 1,
				role_id: Number(values.get("role_id")),
				username: username,
				email: email
			};
			if (existing) Object.assign(existing, record);
			else data.users.push(record);
			saveData();
			closeModal();
			showToast(existing ? "Utilisateur modifié." : "Utilisateur créé.");
			renderUsers();
		}
		if (form.id === "profileForm") {
			event.preventDefault();
			const values = new FormData(form);
			const password = values.get("password");
			if (password && password !== values.get("password_confirm")) {
				showToast("Les mots de passe ne correspondent pas.", "error");
				return;
			}
			HotelAuth.updateProfile({
				username: values.get("username").trim(),
				email: values.get("email").trim()
			});
			showToast("Profil mis à jour.");
			renderApp();
		}
		if (form.id === "forgotForm") {
			event.preventDefault();
			form.outerHTML = '<div class="verify-icon"><i class="bi bi-envelope-check"></i></div><h1>Consultez votre boîte mail</h1><p class="auth-lead">Si un compte correspond à cette adresse, un lien de réinitialisation vient de vous être envoyé.</p><a class="btn btn-primary w-100 py-2" href="/connexion">Retour à la connexion</a>';
		}
		if (form.id === "newPasswordForm") {
			event.preventDefault();
			if (form.elements.password.value !== form.elements.password_confirm.value) {
				showToast("Les mots de passe ne correspondent pas.", "error");
				return;
			}
			showToast("Votre mot de passe a été modifié.");
			window.location.href = "/connexion";
		}
	});

	document.addEventListener("keydown", function (event) {
		if ((event.key === "Enter" || event.key === " ") && event.target.matches(".room-card")) {
			event.preventDefault();
			showRoom(byId(data.rooms, event.target.getAttribute("data-id")));
		}
	});

	if (document.body.getAttribute("data-app") === "true") {
		renderApp();
	} else {
		renderPublic();
	}
})();
