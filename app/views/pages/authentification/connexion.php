<section class="auth-section">
	<div class="auth-card">
		<a class="brand auth-brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
		<h1>Ravi de vous revoir</h1>
		<p class="auth-lead">Connectez-vous à votre compte El Ma Hotel.</p>
		<form id="loginForm" method="post" action="/connexion">
			<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
			<div class="mb-3">
				<label class="form-label" for="loginEmail">Adresse e-mail</label>
				<input class="form-control" id="loginEmail" type="email" name="email" required placeholder="nom@elmahotel.ma">
			</div>
			<div class="mb-3">
				<div class="d-flex justify-content-between">
					<label class="form-label" for="loginPassword">Mot de passe</label>
					<a class="auth-links" href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
				</div>
				<input class="form-control" id="loginPassword" type="password" name="password" required placeholder="Votre mot de passe">
			</div>
			<button class="btn btn-primary w-100 py-2 mt-2" type="submit">Se connecter <i class="bi bi-arrow-right ms-2"></i></button>
		</form>
		<div class="demo-divider">Accès de démonstration de l’équipe</div>
		<div class="demo-buttons">
			<form method="post" action="/connexion-demo">
				<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
				<button class="btn btn-outline-primary" type="submit" name="role" value="Utilisateur"><i class="bi bi-person me-2"></i>Entrer comme Utilisateur</button>
			</form>
			<form method="post" action="/connexion-demo">
				<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
				<button class="btn btn-outline-primary" type="submit" name="role" value="Gestionnaire"><i class="bi bi-briefcase me-2"></i>Entrer comme Gestionnaire</button>
			</form>
			<form method="post" action="/connexion-demo">
				<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
				<button class="btn btn-outline-primary" type="submit" name="role" value="Administrateur"><i class="bi bi-shield-lock me-2"></i>Entrer comme Administrateur</button>
			</form>
		</div>
		<div class="auth-foot">Pas encore de compte ? <a class="auth-links" href="/inscription">Créer un compte</a></div>
	</div>
</section>
