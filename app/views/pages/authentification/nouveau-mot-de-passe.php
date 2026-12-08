<section class="auth-section">
	<div class="auth-card">
		<a class="brand auth-brand" href="/"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>El Ma <strong>Hotel</strong></span></a>
		<h1>Nouveau mot de passe</h1>
		<p class="auth-lead">Un lien de réinitialisation valide est nécessaire. L’envoi de ces liens n’est pas encore configuré.</p>
		<form id="newPasswordForm" method="post" action="/nouveau-mot-de-passe">
			<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
			<div class="mb-3"><label class="form-label" for="newPassword">Mot de passe</label><input class="form-control" id="newPassword" type="password" name="password" required minlength="8"></div>
			<div class="mb-3"><label class="form-label" for="newPasswordConfirm">Confirmation du mot de passe</label><input class="form-control" id="newPasswordConfirm" type="password" name="password_confirm" required minlength="8"></div>
			<button class="btn btn-primary w-100 py-2 mt-2" type="submit">Enregistrer le mot de passe</button>
		</form>
	</div>
</section>
