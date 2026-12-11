<?php
$searchValue = $search ?? '';
$search = htmlspecialchars($searchValue, ENT_QUOTES, 'UTF-8');
$page = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$total = (int) ($total ?? 0);
$perPage = (int) ($perPage ?? 10);
$start = $total === 0 ? 0 : (($page - 1) * $perPage) + 1;
$end = min($page * $perPage, $total);
$canDelete = in_array($authUser['role'] ?? '', [ 'Gestionnaire', 'Administrateur' ], true);
$sort = $sort ?? 'name';
$direction = $direction ?? 'asc';
$sortUrl = static function (string $column) use ($searchValue, $sort, $direction): string {
	$params = [ 'sort' => $column, 'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc' ];
	if ($searchValue !== '') $params['search'] = $searchValue;
	return '/app/clients?' . http_build_query($params);
};
$sortArrow = static fn(string $column): string => $sort === $column ? ($direction === 'asc' ? ' ↑' : ' ↓') : '';
?>
<section class="page-view page-view-clients" data-page-view="clients" data-client-view="list">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<div class="d-flex justify-content-end mb-3">
			<a class="btn btn-primary btn-sm px-3" href="/app/clients/nouveau">
				<i class="bi bi-plus-lg me-1"></i>Nouveau client
			</a>
		</div>
		<form class="toolbar" method="get" action="/app/clients">
			<div class="toolbar-search"><i class="bi bi-search"></i><input class="form-control" type="search" name="search" value="<?= $search ?>" placeholder="Rechercher un nom ou un téléphone"></div>
			<input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
			<input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
			<button class="btn btn-outline-primary btn-sm px-3" type="submit">Rechercher</button>
			<?php if ($search !== ''): ?><a class="btn btn-link btn-sm text-muted text-decoration-none" href="/app/clients">Réinitialiser</a><?php endif; ?>
		</form>
		<div class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th><a class="text-decoration-none text-reset" href="<?= htmlspecialchars($sortUrl('name'), ENT_QUOTES, 'UTF-8') ?>">Nom du client<?= $sortArrow('name') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= htmlspecialchars($sortUrl('phone'), ENT_QUOTES, 'UTF-8') ?>">Téléphone<?= $sortArrow('phone') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= htmlspecialchars($sortUrl('reservations'), ENT_QUOTES, 'UTF-8') ?>">Réservations<?= $sortArrow('reservations') ?></a></th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($clients)): ?>
						<tr><td colspan="4" class="text-center text-muted py-4"><?= $search === '' ? 'Aucun client enregistré.' : 'Aucun client trouvé pour cette recherche.' ?></td></tr>
					<?php else: ?>
						<?php foreach ($clients as $client): ?>
							<tr>
								<td><span class="primary-cell"><?= htmlspecialchars($client['name'], ENT_QUOTES, 'UTF-8') ?></span></td>
								<td><?= htmlspecialchars($client['phone'], ENT_QUOTES, 'UTF-8') ?></td>
								<td><?= (int) $client['reservation_count'] ?></td>
								<td class="text-end text-nowrap">
									<a class="action-button" title="Voir le client" href="/app/clients/<?= (int) $client['id'] ?>"><i class="bi bi-eye"></i></a>
									<a class="action-button" title="Modifier le client" href="/app/clients/<?= (int) $client['id'] ?>/modifier"><i class="bi bi-pencil"></i></a>
									<?php if ($canDelete): ?>
										<form class="d-inline" method="post" action="/app/clients/<?= (int) $client['id'] ?>/supprimer" data-confirm="Supprimer ce client ? Cette action est définitive.">
											<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
											<button class="action-button text-danger" title="Supprimer le client" type="submit"><i class="bi bi-trash3"></i></button>
										</form>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<?php if ($total > 0): ?>
				<div class="pagination-area">
					<span><?= $total ?> client(s)</span>
					<nav aria-label="Pagination des clients"><ul class="pagination pagination-sm mb-0">
						<?php for ($i = 1; $i <= $totalPages; $i++): ?>
							<?php $queryString = http_build_query([ 'search' => $searchValue, 'sort' => $sort, 'direction' => $direction, 'page' => $i ]); ?>
							<li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="/app/clients?<?= htmlspecialchars($queryString, ENT_QUOTES, 'UTF-8') ?>"><?= $i ?></a></li>
						<?php endfor; ?>
					</ul></nav>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
