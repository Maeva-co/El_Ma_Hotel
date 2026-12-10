<?php
$client = $client ?? null;
$errors = $errors ?? [];
$old = $old ?? [ 'name' => '', 'phone' => '' ];
$isEdit = is_array($client);
$action = $isEdit ? '/app/clients/' . (int) $client['id'] . '/modifier' : '/app/clients/nouveau';
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="page-view page-view-client-form" data-page-view="clients" data-client-view="<?= $isEdit ? 'edit' : 'create' ?>">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="surface-card reservation-form" method="post" action="<?= $action ?>">
			<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
			<div class="section-heading"><h2><?= $isEdit ? 'Informations du client' : 'Nouveau client' ?></h2><span class="text-muted small">Les champs marqués d’un astérisque sont obligatoires.</span></div>
			<?php if (isset($errors['form'])): ?><div class="alert alert-danger" role="alert"><?= $h($errors['form']) ?></div><?php endif; ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label" for="clientName">Nom complet *</label>
					<input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="clientName" name="name" required maxlength="255" value="<?= $h($old['name']) ?>" autocomplete="name">
					<?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $h($errors['name']) ?></div><?php endif; ?>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="clientPhone">Téléphone *</label>
					<input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="clientPhone" name="phone" type="tel" required maxlength="20" value="<?= $h($old['phone']) ?>" autocomplete="tel" placeholder="+212 6 00 00 00 00">
					<?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= $h($errors['phone']) ?></div><?php endif; ?>
				</div>
			</div>
			<div class="form-divider"></div>
			<div class="d-flex flex-wrap gap-2">
				<button class="btn btn-primary px-4" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
				<a class="btn btn-light border px-4" href="/app/clients">Annuler</a>
			</div>
		</form>
	</div>
</section>
