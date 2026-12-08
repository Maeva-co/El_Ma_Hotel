<?php
$page = htmlspecialchars($page ?? 'accueil', ENT_QUOTES, 'UTF-8');
$view = $view ?? 'introuvable';
$nonce = htmlspecialchars($nonce ?? '', ENT_QUOTES, 'UTF-8');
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
<body data-page="<?= $page ?>" data-app="false">
	<header class="public-header">
		<nav class="navbar navbar-expand-lg container public-navbar">
			<a class="brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicMenu" aria-label="Ouvrir le menu">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="publicMenu">
				<div class="navbar-nav mx-auto">
					<a class="nav-link" href="/">Accueil</a>
					<a class="nav-link" href="/chambres">Chambres</a>
				</div>
				<div class="public-actions">
					<a class="btn btn-link text-decoration-none" href="/connexion">Connexion</a>
					<a class="btn btn-primary px-4" href="/inscription">Inscription</a>
				</div>
			</div>
		</nav>
	</header>
	<main id="publicContent" data-page="<?= $page ?>">
		<?php include __DIR__ . '/../pages/' . $view . '.php'; ?>
	</main>
	<footer class="public-footer">
		<div class="container footer-inner">
			<a class="brand brand-light" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
			<p>Une adresse chaleureuse, un séjour qui vous ressemble.</p>
			<div class="footer-contact"><span><i class="bi bi-telephone"></i> +212 5 24 00 00 00</span><span><i class="bi bi-envelope"></i> bonjour@elmahotel.ma</span></div>
			<small>© 2025 El Ma Hotel · Tous droits réservés</small>
		</div>
	</footer>
	<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer"></div>
	<script nonce="<?= $nonce ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script nonce="<?= $nonce ?>" src="/assets/js/auth.js"></script>
	<script nonce="<?= $nonce ?>" src="/assets/js/app.js"></script>
</body>
</html>
