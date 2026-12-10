<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$canDelete = in_array($authUser['role'] ?? '', [ 'Gestionnaire', 'Administrateur' ], true);
?>
<section class="page-view page-view-client-detail" data-page-view="clients" data-client-view="detail">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<section class="surface-card reservation-form mb-4">
			<div class="section-heading">
				<div><span class="eyebrow">Fiche client</span><h2><?= $h($client['name']) ?></h2></div>
				<div class="d-flex gap-2">
					<a class="btn btn-outline-primary" href="/app/clients/<?= (int) $client['id'] ?>/modifier"><i class="bi bi-pencil me-1"></i>Modifier</a>
					<?php if ($canDelete): ?>
						<form method="post" action="/app/clients/<?= (int) $client['id'] ?>/supprimer" onsubmit="return confirm('Supprimer ce client ? Cette action est définitive.');">
							<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
							<button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash3 me-1"></i>Supprimer</button>
						</form>
					<?php endif; ?>
				</div>
			</div>
			<div class="row g-3">
				<div class="col-md-6"><span class="text-muted small d-block">Téléphone</span><strong><?= $h($client['phone']) ?></strong></div>
				<div class="col-md-6"><span class="text-muted small d-block">Réservations</span><strong><?= (int) $client['reservation_count'] ?></strong></div>
			</div>
		</section>
		<section class="surface-card p-4">
			<div class="section-heading"><h2 class="h5 mb-0">Historique des réservations</h2></div>
			<?php if (empty($reservations)): ?>
				<p class="empty-state mb-0">Ce client n’a pas encore de réservation.</p>
			<?php else: ?>
				<div class="table-wrap">
					<table class="table mb-0">
						<thead><tr><th>Chambre</th><th>Type</th><th>Début</th><th>Fin</th></tr></thead>
						<tbody><?php foreach ($reservations as $reservation): ?>
							<tr>
								<td>Chambre <?= (int) $reservation['room_number'] ?></td>
								<td><?= $h($reservation['room_type']) ?></td>
								<td><?= date('d/m/Y', strtotime($reservation['date_start'])) ?></td>
								<td><?= $reservation['date_end'] ? date('d/m/Y', strtotime($reservation['date_end'])) : '—' ?></td>
							</tr>
						<?php endforeach; ?></tbody>
					</table>
				</div>
			<?php endif; ?>
		</section>
		<a class="btn btn-link px-0 mt-3" href="/app/clients"><i class="bi bi-arrow-left me-2"></i>Retour à la liste des clients</a>
	</div>
</section>
