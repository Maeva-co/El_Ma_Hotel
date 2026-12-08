(function () {
	"use strict";

	const STORAGE_KEY = "elMaHotel.auth";
	const serverUser = document.body.getAttribute("data-auth-user");
	if (serverUser) localStorage.setItem(STORAGE_KEY, serverUser);

	function current() {
		const saved = localStorage.getItem(STORAGE_KEY);
		return saved ? JSON.parse(saved) : null;
	}

	function login(role, identity) {
		const details = identity || {};
		const name = details.username || (role === "Administrateur" ? "Nadia El Amrani" : role === "Gestionnaire" ? "Youssef Benali" : "Salma Idrissi");
		const email = details.email || (role === "Administrateur" ? "nadia@elmahotel.ma" : role === "Gestionnaire" ? "youssef@elmahotel.ma" : "salma@elmahotel.ma");
		localStorage.setItem(STORAGE_KEY, JSON.stringify({ role: role, username: name, email: email }));
		window.location.href = "/app/tableau-de-bord";
	}

	function logout() {
		localStorage.removeItem(STORAGE_KEY);
		window.location.href = "/connexion";
	}

	function updateProfile(identity) {
		const auth = current();
		if (!auth) throw new Error("Aucun utilisateur connecté.");
		auth.username = identity.username;
		auth.email = identity.email;
		localStorage.setItem(STORAGE_KEY, JSON.stringify(auth));
		return auth;
	}

	function canAccess(role, allowedRoles) {
		return Array.isArray(allowedRoles) && allowedRoles.indexOf(role) !== -1;
	}

	window.HotelAuth = {
		current: current,
		login: login,
		logout: logout,
		updateProfile: updateProfile,
		canAccess: canAccess
	};

	document.addEventListener("click", function (event) {
		const demo = event.target.closest("[data-demo-role]");
		if (demo) {
			login(demo.getAttribute("data-demo-role"));
			return;
		}
		if (event.target.closest("#logoutButton")) {
			logout();
		}
	});

	document.addEventListener("submit", function (event) {
		if (event.target.id === "loginForm") {
			event.preventDefault();
			const form = event.target;
			login("Utilisateur", {
				username: form.elements.email.value.split("@")[0] || "Salma Idrissi",
				email: form.elements.email.value
			});
		}
		if (event.target.id === "registerForm") {
			event.preventDefault();
			if (event.target.elements.password.value !== event.target.elements.password_confirm.value) {
				let message = event.target.querySelector("[data-auth-error]");
				if (!message) {
					message = document.createElement("div");
					message.className = "alert alert-danger small py-2";
					message.setAttribute("role", "alert");
					message.setAttribute("data-auth-error", "");
					event.target.prepend(message);
				}
				message.textContent = "Les mots de passe ne correspondent pas.";
				event.target.elements.password_confirm.focus();
				return;
			}
			window.location.href = "/verification-email";
		}
	});
})();
