<?php
$search = htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8');
$statusFilter = htmlspecialchars($statusFilter ?? '', ENT_QUOTES, 'UTF-8');
$page = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$total = (int) ($total ?? 0);
$perPage = (int) ($perPage ?? 10);
$orders = $orders ?? [];
$isManager = in_array($authUser['role'] ?? '', ['Gestionnaire', 'Administrateur'], true);
$currentUserId = (int) ($authUser['id'] ?? 0);
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$statusLabels = [
	'draft' => 'Brouillon',
	'validated' => 'Validée',
	'delivered' => 'Livrée',
	'cancelled' => 'Annulée',
];

$statusBadges = [
	'draft' => 'bg-secondary-subtle text-secondary-emphasis',
	'validated' => 'bg-primary-subtle text-primary-emphasis',
	'delivered' => 'bg-success-subtle text-success-emphasis',
	'cancelled' => 'bg-danger-subtle text-danger-emphasis',
];

$sort = $sort ?? 'date';
$direction = $direction ?? 'desc';
$sortUrl = static function (string $column) use ($sort, $direction, $search, $statusFilter): string {
	$params = [ 'sort' => $column, 'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc' ];
	if ($search !== '') $params['search'] = html_entity_decode($search, ENT_QUOTES, 'UTF-8');
	if ($statusFilter !== '') $params['status' ] = $statusFilter;
	return '/app/commandes?' . http_build_query($params);
};
$sortArrow = static fn(string $column): string => $sort === $column ? ($direction === 'asc' ? ' ↑' : ' ↓') : '';
?>
<section class="page-view page-view-orders" data-page-view="commandes">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
			<form class="toolbar mb-0 flex-grow-1" method="get" action="/app/commandes">
				<div class="toolbar-search">
					<i class="bi bi-search"></i>
					<input class="form-control" type="search" name="search" value="<?= $search ?>" placeholder="Rechercher un client, téléphone, n° commande…">
				</div>
				<input type="hidden" name="sort" value="<?= $h($sort) ?>">
				<input type="hidden" name="direction" value="<?= $h($direction) ?>">
				<select class="form-select" name="status" aria-label="Filtrer par statut" style="max-width:180px">
					<option value="">Tous les statuts</option>
					<?php foreach ($statusLabels as $code => $label): ?>
						<option value="<?= $h($code) ?>" <?= $statusFilter === $code ? 'selected' : '' ?>><?= $h($label) ?></option>
					<?php endforeach; ?>
				</select>
				<button class="btn btn-outline-primary btn-sm px-3" type="submit">Filtrer</button>
				<a class="btn btn-link btn-sm text-muted text-decoration-none" href="/app/commandes">Réinitialiser</a>
			</form>

			<a class="btn btn-primary btn-sm px-3" href="/app/commandes/nouvelle">
				<i class="bi bi-plus-lg me-1"></i>Nouvelle commande
			</a>
		</div>

		<div class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('id')) ?>">Commande<?= $sortArrow('id') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('client')) ?>">Client<?= $sortArrow('client') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('phone')) ?>">Téléphone<?= $sortArrow('phone') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('lines')) ?>">Articles<?= $sortArrow('lines') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('total')) ?>">Total<?= $sortArrow('total') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('status')) ?>">Statut<?= $sortArrow('status') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('date')) ?>">Date<?= $sortArrow('date') ?></a></th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($orders)): ?>
						<tr><td colspan="8" class="text-center text-muted py-4">Aucune commande trouvée.</td></tr>
					<?php else: ?>
						<?php foreach ($orders as $order): ?>
							<?php
							$status = (string) ($order['status'] ?? 'draft');
							$statusLabel = $statusLabels[$status] ?? $status;
							$badgeClass = $statusBadges[$status] ?? 'bg-secondary-subtle text-secondary-emphasis';
							$isOwner = (int) ($order['user_id'] ?? 0) === $currentUserId;
							$canEdit = $isOwner && $status === 'draft';
							$canCancel = ($isManager || ($isOwner && $status === 'draft')) && !in_array($status, ['delivered', 'cancelled'], true);
							?>
							<tr>
								<td><span class="primary-cell">#<?= (int) $order['id'] ?></span></td>
								<td><span class="primary-cell"><?= $h($order['client_name'] ?? '') ?></span></td>
								<td><?= $h($order['client_phone'] ?? '') ?></td>
								<td>
									<span class="primary-cell"><?= (int) ($order['line_count'] ?? 0) ?> ligne(s)</span>
									<?php if (!empty($order['items_summary'])): ?>
										<span class="secondary-cell"><?= $h($order['items_summary']) ?></span>
									<?php endif; ?>
								</td>
								<td><span class="primary-cell"><?= $h(number_format((float) ($order['total_amount'] ?? 0), 2, ',', ' ')) ?></span></td>
								<td><span class="badge rounded-pill <?= $h($badgeClass) ?>"><?= $h($statusLabel) ?></span></td>
								<td><?= !empty($order['created_at']) ? date('d/m/Y', strtotime((string) $order['created_at'])) : '—' ?></td>
								<td class="text-nowrap">
									<a class="action-button" title="Détail" href="/app/commandes/<?= (int) $order['id'] ?>">
										<i class="bi bi-eye"></i>
									</a>
									<?php if ($canEdit): ?>
						<a class="action-button" title="Modifier" href="/app/commandes/<?= (int) $order['id'] ?>/modifier">
											<i class="bi bi-pencil"></i>
										</a>
									<?php endif; ?>
									<?php if ($canCancel): ?>
										<form class="d-inline" method="post" action="/app/commandes/<?= (int) $order['id'] ?>/modifier-statut" data-confirm="Annuler cette commande ?">
											<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
											<input type="hidden" name="status" value="cancelled">
											<button class="action-button text-danger" title="Annuler la commande" type="submit">
												<i class="bi bi-x-circle"></i>
											</button>
										</form>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>

			<div class="pagination-area">
				<span><?= $total ?> commande(s)</span>
				<nav aria-label="Pagination des commandes">
					<ul class="pagination pagination-sm mb-0">
						<?php for ($i = 1; $i <= $totalPages; $i++): ?>
							<li class="page-item <?= $i === $page ? 'active' : '' ?>">
								<a class="page-link" href="/app/commandes?<?= http_build_query([
									'search' => $search,
									'status' => $statusFilter,
									'page' => $i,
									'sort' => $sort,
									'direction' => $direction,
								]) ?>"><?= $i ?></a>
							</li>
						<?php endfor; ?>
					</ul>
				</nav>
			</div>
		</div>
	</div>
</section>
