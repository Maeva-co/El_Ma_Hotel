<?php
$page = htmlspecialchars($page ?? 'accueil', ENT_QUOTES, 'UTF-8');
$view = $view ?? 'introuvable';
$csrfToken = htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8');
$currentUser = $currentUser ?? null;
$flashMessage = $flashMessage ?? null;
$flashType = is_array($flashMessage) && in_array($flashMessage['type'] ?? '', ['success', 'danger', 'info'], true)
	? $flashMessage['type']
	: 'info';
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
<body>
	<header class="public-header">
		<nav class="container public-navbar">
			<a class="brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
			<div class="public-menu">
				<input class="public-menu-toggle" id="publicMenuToggle" type="checkbox" aria-label="Afficher ou masquer la navigation" aria-controls="publicMenuPanel">
				<label class="public-menu-button" for="publicMenuToggle" aria-hidden="true"><i class="bi bi-list"></i></label>
				<div class="public-menu-panel" id="publicMenuPanel">
					<div class="navbar-nav mx-auto">
						<a class="nav-link" href="/" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
						<a class="nav-link" href="/chambres" <?= in_array($page, ['chambres', 'chambres-detail'], true) ? 'aria-current="page"' : '' ?>>Chambres</a>
					</div>
					<div class="public-actions">
						<?php if (is_array($currentUser)): ?>
							<div class="public-account-actions">
								<span class="public-account-name">Bonjour, <?= htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8') ?></span>
								<form method="post" action="/deconnexion">
									<input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
									<button class="btn btn-outline-primary" type="submit">Déconnexion</button>
								</form>
							</div>
						<?php else: ?>
							<a class="btn btn-primary px-4" href="/connexion">Connexion</a>
							<a class="btn btn-primary px-4" href="/inscription">Inscription</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</nav>
	</header>
	<main>
		<?php if (is_array($flashMessage)): ?>
			<div class="container pt-3">
				<div class="alert alert-<?= $flashType ?> mb-0" role="status"><?= htmlspecialchars($flashMessage['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
			</div>
		<?php endif; ?>
		<?php include __DIR__ . '/../pages/' . $view . '.php'; ?>
	</main>
	<footer class="public-footer">
		<div class="container footer-inner">
			<a class="brand brand-light" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
			<p>Une adresse chaleureuse, un séjour qui vous ressemble.</p>
			<div class="footer-contact"><span><i class="bi bi-telephone"></i> +212 5 24 00 00 00</span><span><i class="bi bi-envelope"></i> bonjour@elmahotel.ma</span></div>
			<small>© <?= date('Y') ?> El Ma Hotel · Tous droits réservés</small>
		</div>
	</footer>
</body>
</html>
