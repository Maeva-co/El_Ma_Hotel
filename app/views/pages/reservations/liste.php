<?php
$search = htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8');
$dateFilter = htmlspecialchars($dateFilter ?? '', ENT_QUOTES, 'UTF-8');
$page = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$total = (int) ($total ?? 0);
$perPage = (int) ($perPage ?? 10);
$start = $total === 0 ? 0 : (($page - 1) * $perPage) + 1;
$end = min($page * $perPage, $total);
$isManager = ($authUser['role'] ?? '') === 'Gestionnaire';
?>
<section class="page-view page-view-reservations" data-page-view="reservations">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="toolbar" method="get" action="/app/reservations">
			<div class="toolbar-search"><i class="bi bi-search"></i><input class="form-control" type="search" name="search" value="<?= $search ?>" placeholder="Rechercher un client, téléphone, chambre…"></div>
			<input class="form-control" type="date" name="date" value="<?= $dateFilter ?>" aria-label="Filtrer par date" style="max-width:180px">
			<button class="btn btn-outline-primary btn-sm px-3" type="submit">Filtrer</button>
			<a class="btn btn-link btn-sm text-muted text-decoration-none" href="/app/reservations">Réinitialiser</a>
		</form>
		<div class="table-wrap">
			<table class="table"><thead><tr><th>Client</th><th>Téléphone</th><th>Chambre</th><th>Début</th><th>Fin</th><th>Saisi par</th><th>Actions</th></tr></thead><tbody>
			<?php if (empty($reservations)): ?>
				<tr><td colspan="7" class="text-center text-muted py-4">Aucune réservation trouvée.</td></tr>
			<?php else: ?>
				<?php foreach ($reservations as $reservation): ?>
					<tr>
						<td><span class="primary-cell"><?= htmlspecialchars($reservation['client_name'], ENT_QUOTES, 'UTF-8') ?></span></td>
						<td><?= htmlspecialchars($reservation['client_number'], ENT_QUOTES, 'UTF-8') ?></td>
						<td><span class="primary-cell">Chambre <?= (int) $reservation['room_number'] ?></span><span class="secondary-cell"><?= htmlspecialchars($reservation['room_type'], ENT_QUOTES, 'UTF-8') ?></span></td>
						<td><?= date('d/m/Y', strtotime($reservation['date_start'])) ?></td>
						<td><?= $reservation['date_end'] ? date('d/m/Y', strtotime($reservation['date_end'])) : '—' ?></td>
						<td><?= htmlspecialchars($reservation['employee_name'], ENT_QUOTES, 'UTF-8') ?></td>
						<td class="text-nowrap">
							<?php if ($isManager): ?>
								<a class="action-button" title="Modifier" href="/app/reservations/<?= (int) $reservation['id'] ?>/modifier"><i class="bi bi-pencil"></i></a>
								<form class="d-inline" method="post" action="/app/reservations/<?= (int) $reservation['id'] ?>/supprimer" onclick="confirmer()">
									<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
									<button class="action-button text-danger" title="Supprimer" type="submit"><i class="bi bi-trash3"></i></button>
								</form>
							<?php else: ?>
								<span class="text-muted small">Consultation</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			</tbody></table>
			<div class="pagination-area"><span>Affichage de <?= $start ?> à <?= $end ?> sur <?= $total ?> réservation(s)</span>
				<nav aria-label="Pagination des réservations"><ul class="pagination pagination-sm mb-0">
					<?php for ($i = 1; $i <= $totalPages; $i++): ?>
						<li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="/app/reservations?<?= http_build_query([ 'search' => $search, 'date' => $dateFilter, 'page' => $i ]) ?>"><?= $i ?></a></li>
					<?php endfor; ?>
				</ul></nav>
			</div>
		</div>
	</div>
</section>

<script>
	function confirmer() {
		if(confirm("Supprimer cette réservation ?")) {
			await fetch('/app/reservations/<?= (int) $reservation['id'] ?>/supprimer', { method: 'POST'})
			redirect('/app/reservations');
		}
	}
</script>
