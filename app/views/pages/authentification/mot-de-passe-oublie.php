<section class="auth-section">
	<div class="auth-card">
		<a class="brand auth-brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
		<h1>Mot de passe oublié ?</h1>
		<p class="auth-lead">La réinitialisation par e-mail n’est pas encore activée pour cette version.</p>
		<form id="forgotForm" method="post" action="/mot-de-passe-oublie">
			<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
			<div class="mb-3"><label class="form-label" for="forgotEmail">Adresse e-mail</label><input class="form-control" id="forgotEmail" type="email" name="email" required placeholder="vous@exemple.com"></div>
			<button class="btn btn-primary w-100 py-2 mt-2" type="submit">Envoyer le lien</button>
		</form>
		<div class="auth-foot"><a class="auth-links" href="/connexion">Retour à la connexion</a></div>
	</div>
</section>
