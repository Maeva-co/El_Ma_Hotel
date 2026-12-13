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
</section>
