<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$searchValue = is_string($search ?? null) ? $search : '';
$search = $h($searchValue);
$products = $products ?? [];
$sort = $sort ?? 'name';
$direction = $direction ?? 'asc';
$dateFilter = is_string($dateFilter ?? null) ? $dateFilter : '';
$sortUrl = static function (string $column) use ($searchValue, $dateFilter, $sort, $direction): string {
	$params = [ 'sort' => $column, 'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc' ];
	if ($searchValue !== '') $params['search'] = $searchValue;
	if ($dateFilter !== '') $params['date'] = $dateFilter;
	return '/app/stocks?' . http_build_query($params);
};
$sortArrow = static fn(string $column): string => $sort === $column ? ($direction === 'asc' ? ' ↑' : ' ↓') : '';
?>
<section class="page-view page-view-stocks" data-page-view="stocks">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<div class="d-flex justify-content-end mb-3">
			<a class="btn btn-primary btn-sm px-3" href="/app/stocks/nouveau">
				<i class="bi bi-plus-lg me-1"></i>Nouvel arrivage
			</a>
		</div>
		<form class="toolbar mb-3" method="get" action="/app/stocks">
			<div class="toolbar-search">
				<i class="bi bi-search"></i>
				<input class="form-control" type="search" name="search" value="<?= $search ?>" placeholder="Rechercher un produit ou une catégorie">
			</div>
			<input type="date" class="form-control" name="date" value="<?= $h($dateFilter) ?>" aria-label="Filtrer par date du dernier arrivage" style="max-width:180px">
			<input type="hidden" name="sort" value="<?= $h($sort) ?>">
			<input type="hidden" name="direction" value="<?= $h($direction) ?>">
			<button class="btn btn-outline-primary btn-sm px-3" type="submit">Rechercher</button>
			<?php if ($searchValue !== '' || $dateFilter !== ''): ?>
				<a class="btn btn-link btn-sm text-muted text-decoration-none" href="/app/stocks">Réinitialiser</a>
			<?php endif; ?>
		</form>
		<div class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('name')) ?>">Produit<?= $sortArrow('name') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('category')) ?>">Catégorie<?= $sortArrow('category') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('quantity')) ?>">Quantité en stock<?= $sortArrow('quantity') ?></a></th>
						<th><a class="text-decoration-none text-reset" href="<?= $h($sortUrl('date')) ?>">Dernier arrivage<?= $sortArrow('date') ?></a></th>
					</tr>
				</thead>
				<tbody>
					<?php if ($products === []): ?>
						<tr><td colspan="4" class="text-center text-muted py-4"><?= $searchValue === '' && $dateFilter === '' ? 'Aucun produit en stock.' : 'Aucun produit ne correspond à la recherche ou au filtre sélectionné.' ?></td></tr>
					<?php else: ?>
						<?php foreach ($products as $product): ?>
							<tr>
								<td><span class="primary-cell"><?= $h($product['name']) ?></span></td>
								<td><?= $h($product['category']) ?></td>
								<td><?= (int) $product['quantity'] ?></td>
								<td><?= $h($product['last_entry']) ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<?php if ($products !== []): ?>
				<div class="pagination-area">
					<span><?= count($products) ?> produit(s) en stock</span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
