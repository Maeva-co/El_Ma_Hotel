<section class="auth-section">
	<div class="auth-card">
		<a class="brand auth-brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
		<h1>Créer un compte</h1>
		<p class="auth-lead">Rejoignez El Ma Hotel en quelques instants.</p>
		<form id="registerForm" method="post" action="/inscription">
			<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
			<div class="mb-3"><label class="form-label" for="registerName">Nom d’utilisateur</label><input class="form-control" id="registerName" name="username" value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>" required maxlength="255" placeholder="Votre nom"></div>
			<div class="mb-3"><label class="form-label" for="registerEmail">Adresse e-mail</label><input class="form-control" id="registerEmail" type="email" name="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" required placeholder="vous@exemple.com"></div>
			<div class="mb-3"><label class="form-label" for="registerPassword">Mot de passe</label><input class="form-control" id="registerPassword" type="password" name="password" required minlength="8" placeholder="8 caractères minimum"></div>
			<div class="mb-3"><label class="form-label" for="registerConfirm">Confirmer le mot de passe</label><input class="form-control" id="registerConfirm" type="password" name="password_confirm" required minlength="8" placeholder="Confirmez votre mot de passe"></div>
			<button class="btn btn-primary w-100 py-2 mt-2" type="submit">Créer mon compte</button>
		</form>
		<div class="auth-foot">Déjà inscrit ? <a class="auth-links" href="/connexion">Se connecter</a></div>
	</div>
</section>
