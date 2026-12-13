<section class="page-view page-view-profile" data-page-view="mon-profil">
	<?php $h = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
	<?php $old = $old ?? [ 'username' => $authUser['username'] ?? '', 'email' => $authUser['email'] ?? '' ]; $errors = $errors ?? []; ?>
	<form class="surface-card reservation-form" method="post" action="/app/mon-profil">
		<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
		<div class="section-heading"><h2>Informations du compte</h2><span class="text-muted small">Modifiez votre nom et votre adresse e-mail.</span></div>
		<?php if (isset($errors['form'])): ?><div class="alert alert-danger" role="alert"><?= $h($errors['form']) ?></div><?php endif; ?>
		<div class="row g-3">
			<div class="col-md-6">
				<label class="form-label" for="profileUsername">Nom *</label>
				<input class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" id="profileUsername" name="username" required maxlength="255" value="<?= $h($old['username']) ?>" autocomplete="username">
				<?php if (isset($errors['username'])): ?><div class="invalid-feedback"><?= $h($errors['username']) ?></div><?php endif; ?>
			</div>
			<div class="col-md-6">
				<label class="form-label" for="profileEmail">Adresse e-mail *</label>
				<input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="profileEmail" name="email" type="email" required maxlength="255" value="<?= $h($old['email']) ?>" autocomplete="email">
				<?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= $h($errors['email']) ?></div><?php endif; ?>
			</div>
		</div>
		<div class="form-divider"></div>
		<div class="d-flex flex-wrap align-items-center gap-3"><button class="btn btn-primary px-4" type="submit">Enregistrer les modifications</button><span class="text-muted small">Rôle : <?= $h($authUser['role'] ?? '') ?></span></div>
	</form>
	<form class="surface-card reservation-form mt-4" method="post" action="/app/mon-profil/mot-de-passe">
		<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
		<div class="section-heading"><h2>Changer le mot de passe</h2><span class="text-muted small">Confirmez votre mot de passe actuel pour le remplacer.</span></div>
		<?php if (isset($errors['password_form'])): ?><div class="alert alert-danger" role="alert"><?= $h($errors['password_form']) ?></div><?php endif; ?>
		<div class="row g-3">
			<div class="col-md-4">
				<label class="form-label" for="currentPassword">Mot de passe actuel *</label>
				<input class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>" id="currentPassword" name="current_password" type="password" required autocomplete="current-password">
				<?php if (isset($errors['current_password'])): ?><div class="invalid-feedback"><?= $h($errors['current_password']) ?></div><?php endif; ?>
			</div>
			<div class="col-md-4">
				<label class="form-label" for="newPassword">Nouveau mot de passe *</label>
				<input class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" id="newPassword" name="new_password" type="password" required minlength="8" autocomplete="new-password">
				<?php if (isset($errors['new_password'])): ?><div class="invalid-feedback"><?= $h($errors['new_password']) ?></div><?php endif; ?>
			</div>
			<div class="col-md-4">
				<label class="form-label" for="passwordConfirm">Confirmer le nouveau mot de passe *</label>
				<input class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" id="passwordConfirm" name="password_confirm" type="password" required minlength="8" autocomplete="new-password">
				<?php if (isset($errors['password_confirm'])): ?><div class="invalid-feedback"><?= $h($errors['password_confirm']) ?></div><?php endif; ?>
			</div>
		</div>
		<div class="form-divider"></div>
		<button class="btn btn-outline-primary px-4" type="submit">Modifier le mot de passe</button>
	</form>
</section>
