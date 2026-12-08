<?php
$page = htmlspecialchars($page ?? 'tableau-de-bord', ENT_QUOTES, 'UTF-8');
$view = $view ?? 'tableau-de-bord';
$nonce = htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8');
$routeAccess = htmlspecialchars(json_encode($routeAccess ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
$authUser = $authUser ?? [];
$authUserData = htmlspecialchars(json_encode($authUser, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#33231e">
	<title>El Ma Hotel — Votre séjour, notre attention</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<link href="/assets/css/hotel.css" rel="stylesheet">
</head>
<body data-page="<?= $page ?>" data-app="true" data-route-access="<?= $routeAccess ?>" data-auth-user="<?= $authUserData ?>">
	<header class="topbar">
		<button class="icon-button sidebar-toggle" id="sidebarToggle" type="button" aria-label="Ouvrir le menu">
			<i class="bi bi-list"></i>
		</button>
		<a class="brand brand-light" href="/app/tableau-de-bord">
			<span class="brand-mark"><i class="bi bi-buildings"></i></span>
			<span>El Ma <strong>Hotel</strong></span>
		</a>
		<div class="topbar-user">
			<div class="user-avatar" id="userAvatar">EM</div>
			<div class="user-identity">
				<strong id="userName">Équipe El Ma</strong>
				<span class="role-badge" id="userRole">Utilisateur</span>
			</div>
			<form method="post" action="/deconnexion">
				<input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
				<button class="btn btn-logout" type="submit"><i class="bi bi-box-arrow-right"></i><span>Déconnexion</span></button>
			</form>
		</div>
	</header>
	<div class="app-frame">
		<div class="sidebar-scrim" id="sidebarScrim"></div>
		<aside class="sidebar" id="sidebar">
			<div class="sidebar-label">ESPACE DE TRAVAIL</div>
			<nav id="sidebarNavigation" aria-label="Navigation principale"></nav>
			<a class="sidebar-profile" href="/app/mon-profil" data-page-link="mon-profil">
				<span class="nav-icon"><i class="bi bi-person-circle"></i></span>
				<span>Mon profil</span><i class="bi bi-chevron-right profile-chevron"></i>
			</a>
			<div class="sidebar-footnote"><i class="bi bi-stars"></i> L'hospitalité, tout simplement.</div>
		</aside>
		<main class="main-content">
			<div class="page-heading" id="pageHeading"></div>
			<?php if (!empty($flashMessage)): ?>
				<div class="alert alert-<?= htmlspecialchars($flashMessage['type'], ENT_QUOTES, 'UTF-8') ?> mb-3" role="status"><?= htmlspecialchars($flashMessage['message'], ENT_QUOTES, 'UTF-8') ?></div>
			<?php endif; ?>
			<?php include __DIR__ . '/../pages/' . $view . '.php'; ?>
		</main>
	</div>
	<div class="modal fade" id="appModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered"><div class="modal-content" id="modalContent"></div></div>
	</div>
	<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer"></div>
	<script nonce="<?= $nonce ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script nonce="<?= $nonce ?>" src="/assets/js/auth.js"></script>
	<script nonce="<?= $nonce ?>" src="/assets/js/app.js"></script>
</body>
</html>
