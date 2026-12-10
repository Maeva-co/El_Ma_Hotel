<section class="page-view page-view-profile" data-page-view="mon-profil">
	<?php $h = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
	<div class="surface-card p-4"><div class="row g-3"><div class="col-md-6"><div class="text-muted small mb-1">Nom</div><strong><?= $h($authUser['username'] ?? '') ?></strong></div><div class="col-md-6"><div class="text-muted small mb-1">Adresse e-mail</div><strong><?= $h($authUser['email'] ?? '') ?></strong></div><div class="col-md-6"><div class="text-muted small mb-1">Rôle</div><strong><?= $h($authUser['role'] ?? '') ?></strong></div></div></div>
</section>
