<?php
$page = (string) ($page ?? 'tableau-de-bord');
$view = (string) ($view ?? 'tableau-de-bord');
$authUser = $authUser ?? [];
$role = (string) ($authUser['role'] ?? 'Utilisateur');
$nonce = htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8');
$titles = [
	'tableau-de-bord' => ['Tableau de bord', 'Vue d’ensemble de votre espace de travail.'],
	'clients' => ['Clients', 'Consultez et gérez les fiches clients.'],
	'produits' => ['Produits', 'Consultez le catalogue des produits.'],
	'stocks' => ['Stocks', 'Consultez les produits en stock.'],
	'reservations' => ['Réservations', 'Consultez et gérez les séjours.'],
	'nouvelle-reservation' => ['Nouvelle réservation', 'Renseignez les informations du séjour.'],
	'chambres' => ['Chambres', 'Consultez les chambres de l’hôtel.'],
	'commandes' => ['Commandes', 'Consultez le suivi des commandes.'],
	'nouvelle-commande' => ['Nouvelle commande', 'Choisissez un client et ajoutez les produits commandés.'],
	'types-de-chambre' => ['Types de chambre', 'Gérez les catégories de chambres.'],
	'etages' => ['Étages', 'Gérez les étages de l’hôtel.'],
	'statuts' => ['Statuts', 'Gérez les statuts des chambres.'],
	'mobilier' => ['Mobilier', 'Gérez les équipements des chambres.'],
	'utilisateurs' => ['Utilisateurs', 'Gérez les comptes et les rôles de l’équipe.'],
	'roles-et-droits' => ['Rôles et droits', 'Consultez les accès associés à chaque rôle.'],
	'mon-profil' => ['Mon profil', 'Consultez les informations de votre compte.']
];
[$title, $subtitle] = $titles[$page] ?? ['Espace de travail', 'Bienvenue dans votre espace El Ma Hotel.'];
$common = [
	['clients', 'Clients', 'bi-people'],
	['produits', 'Produits', 'bi-bag']
];
$menus = [
	'Utilisateur' => array_merge($common, [
		['reservations', 'Réservations', 'bi-calendar2-check'], ['nouvelle-reservation', 'Nouvelle réservation', 'bi-plus-circle'],
		['chambres', 'Chambres', 'bi-door-open'], ['commandes', 'Commandes', 'bi-receipt']
	]),
	'Gestionnaire' => array_merge($common, [
		['stocks', 'Stocks', 'bi-bag'],
		['reservations', 'Réservations', 'bi-calendar2-check'], ['nouvelle-reservation', 'Nouvelle réservation', 'bi-plus-circle'],
		['chambres', 'Chambres', 'bi-door-open'], ['commandes', 'Commandes', 'bi-receipt'],
		['types-de-chambre', 'Types de chambre', 'bi-tags'], ['etages', 'Étages', 'bi-layers'], ['statuts', 'Statuts', 'bi-clipboard2-check'], ['mobilier', 'Mobilier', 'bi-lamp']
	]),
	'Administrateur' => array_merge([['tableau-de-bord', 'Tableau de bord', 'bi-grid-1x2']], $common, [
		['stocks', 'Stocks', 'bi-bag'],
		['commandes', 'Commandes', 'bi-receipt'],
		['utilisateurs', 'Utilisateurs', 'bi-person-gear'], ['roles-et-droits', 'Rôles et droits', 'bi-shield-lock']
	])
];
$menu = $menus[$role] ?? $common;
$username = (string) ($authUser['username'] ?? 'Équipe El Ma');
$initials = implode('', array_map(static function ($part) {
	preg_match('/^./us', $part, $firstCharacter);
	return $firstCharacter[0] ?? '';
}, array_slice(preg_split('/\s+/', trim($username)) ?: [], 0, 2)));
$flashMessage = $flashMessage ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#33231e">
	<title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> — El Ma Hotel</title>
	<link href="/assets/css/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="/assets/css/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet">
	<link href="/assets/css/hotel.css" rel="stylesheet">
</head>
<body>
	<input class="sidebar-state" type="checkbox" id="sidebarState" aria-label="Afficher ou masquer le menu latéral">
	<header class="topbar">
		<label class="icon-button sidebar-toggle" for="sidebarState" aria-label="Ouvrir ou fermer le menu"><i class="bi bi-list"></i></label>
		<a class="brand brand-light" href="/app/tableau-de-bord"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
		<div class="topbar-user">
			<div class="user-avatar"><?= htmlspecialchars($initials ?: 'EM', ENT_QUOTES, 'UTF-8') ?></div>
			<div class="user-identity"><strong><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></strong><span class="role-badge"><?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?></span></div>
			<form method="post" action="/deconnexion"><input type="hidden" name="csrf_token" value="<?= $csrfToken ?>"><button class="btn btn-logout" type="submit"><i class="bi bi-box-arrow-right"></i><span>Déconnexion</span></button></form>
		</div>
	</header>
	<div class="app-frame">
		<label class="sidebar-scrim" for="sidebarState" aria-label="Fermer le menu"></label>
		<aside class="sidebar">
			<div class="sidebar-label">ESPACE DE TRAVAIL</div>
			<nav aria-label="Navigation principale">
				<?php foreach ($menu as [$key, $label, $icon]): $href = $key === 'nouvelle-reservation' ? '/app/reservations/nouvelle' : '/app/' . $key; ?>
					<a class="sidebar-link <?= $page === $key || ($key === 'commandes' && $page === 'nouvelle-commande') ? 'active' : '' ?>" href="<?= $href ?>"><span class="nav-icon"><i class="bi <?= $icon ?>"></i></span><span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span></a>
				<?php endforeach; ?>
			</nav>
			<a class="sidebar-profile <?= $page === 'mon-profil' ? 'active' : '' ?>" href="/app/mon-profil"><span class="nav-icon"><i class="bi bi-person-circle"></i></span><span>Mon profil</span><i class="bi bi-chevron-right profile-chevron"></i></a>
			<div class="sidebar-footnote"><i class="bi bi-stars"></i> L'hospitalité, tout simplement.</div>
		</aside>
		<main class="main-content">
			<div class="page-heading d-flex align-items-start justify-content-between gap-3">
				<div>
					<div class="breadcrumb-line"><a href="/app/tableau-de-bord">Espace de travail</a><i class="bi bi-chevron-right"></i><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></div>
					<h1 class="page-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
					<p class="page-subtitle"><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
				</div>
				<?php if ($page === 'produits' && in_array($role, ['Gestionnaire', 'Administrateur'], true)): ?>
					<a class="btn btn-primary btn-sm px-3 mt-2" href="/app/produits/nouveau"><i class="bi bi-plus-lg me-1"></i>Nouveau produit</a>
				<?php endif; ?>
			</div>
			<?php if (is_array($flashMessage)): ?><div class="alert alert-<?= htmlspecialchars($flashMessage['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> mb-3" role="status"><?= htmlspecialchars($flashMessage['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
			<?php include $viewPath; ?>
		</main>
	</div>
	<script nonce="<?= $nonce ?>" src="/assets/js/search-debounce.js" defer></script>
	<script nonce="<?= $nonce ?>" src="/assets/js/prevent-double-submit.js" defer></script>
	<?php if ($page === 'nouvelle-commande'): ?><script nonce="<?= $nonce ?>" src="/assets/js/order-form.js" defer></script><?php endif; ?>
	<?php if ($page === 'tableau-de-bord'): ?><script nonce="<?= $nonce ?>" src="/assets/js/dashboard-chart.js" defer></script><?php endif; ?>
</body>
</html>
