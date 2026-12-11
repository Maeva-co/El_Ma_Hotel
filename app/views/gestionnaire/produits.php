<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$categories = $categories ?? [];
$productsByCategory = $productsByCategory ?? [];
$canWrite = $canWrite ?? false;
$productCount = array_sum(array_map('count', $productsByCategory));
$sort = $sort ?? 'name';
$direction = $direction ?? 'asc';
?>
<section class="page-view page-view-products" data-page-view="produits" data-product-view="list">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="toolbar mb-3" method="get" action="/app/produits">
			<div class="toolbar-search"><i class="bi bi-search"></i><input class="form-control" type="search" name="search" value="<?= $h($search ?? '') ?>" placeholder="Rechercher un produit, une catégorie ou un prix"></div>
			<select class="form-select" name="category_id" aria-label="Filtrer par catégorie" style="max-width:220px">
				<option value="">Toutes les catégories</option>
				<?php foreach ($categories as $category): ?>
					<option value="<?= (int) $category['id'] ?>" <?= (int) ($categoryFilter ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= $h($category['label']) ?></option>
				<?php endforeach; ?>
			</select>
			<input type="hidden" name="sort" value="<?= $h($sort) ?>">
			<input type="hidden" name="direction" value="<?= $h($direction) ?>">
			<button class="btn btn-outline-primary btn-sm px-3" type="submit">Rechercher</button>
			<?php if (($search ?? '') !== '' || (int) ($categoryFilter ?? 0) > 0): ?><a class="btn btn-link btn-sm text-muted text-decoration-none" href="/app/produits">Réinitialiser</a><?php endif; ?>
		</form>
		<form class="d-flex flex-wrap justify-content-end gap-2 mb-3" method="get" action="/app/produits">
			<input type="hidden" name="category_id" value="<?= (int) ($categoryFilter ?? 0) ?>">
			<input type="hidden" name="search" value="<?= $h($search ?? '') ?>">
			<label class="visually-hidden" for="productSort">Trier par</label>
			<select class="form-select form-select-sm" id="productSort" name="sort">
				<option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nom</option>
				<option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Prix</option>
				<option value="category" <?= $sort === 'category' ? 'selected' : '' ?>>Catégorie</option>
			</select>
			<label class="visually-hidden" for="productDirection">Sens du tri</label>
			<select class="form-select form-select-sm" id="productDirection" name="direction">
				<option value="asc" <?= $direction === 'asc' ? 'selected' : '' ?>>Croissant</option>
				<option value="desc" <?= $direction === 'desc' ? 'selected' : '' ?>>Décroissant</option>
			</select>
			<button class="btn btn-outline-primary btn-sm px-3" type="submit">Trier</button>
		</form>
		<?php if ($canWrite): ?>
			<div class="d-flex justify-content-end mb-3">
				<a class="btn btn-primary btn-sm px-3" href="/app/produits/nouveau">
					<i class="bi bi-plus-lg me-1"></i>Nouveau produit
				</a>
			</div>
		<?php endif; ?>
		<?php if ($productCount === 0): ?>
			<div class="surface-card empty-state">
				<i class="bi bi-bag"></i>
				<strong>Aucun produit à afficher</strong>
				<span>Les produits apparaîtront ici lorsqu’ils seront ajoutés au catalogue.</span>
			</div>
		<?php else: ?>
			<p class="text-muted small mb-4"><?= $productCount ?> produit(s) dans <?= count($productsByCategory) ?> catégorie(s)</p>
			<?php foreach ($categories as $category): ?>
				<?php $categoryProducts = $productsByCategory[(int) $category['id']] ?? []; ?>
				<?php if ($categoryProducts === []) continue; ?>
				<section class="content-section">
					<div class="section-heading">
						<h2><?= $h($category['label']) ?></h2>
						<span class="text-muted small"><?= count($categoryProducts) ?> produit(s)</span>
					</div>
					<div class="row g-3">
						<?php foreach ($categoryProducts as $product): ?>
							<?php
							$imageName = basename((string) ($product['image'] ?? ''));
							if ($imageName === '' || $imageName === '.') $imageName = 'serviette.jpg';
							?>
							<div class="col-sm-6 col-xl-4">
								<a class="product-card-link" href="/app/produits/<?= (int) $product['id'] ?>">
									<article class="product-card surface-card h-100">
										<img class="product-card-image" src="/assets/images/<?= rawurlencode($imageName) ?>" alt="<?= $h($product['name']) ?>" loading="lazy">
										<div class="p-3">
											<div class="d-flex align-items-center justify-content-between gap-2 mb-2">
												<span class="product-category"><?= $h($product['category_label']) ?></span>
												<strong class="product-price"><?= number_format((int) $product['price'], 0, ',', ' ') ?> MGA</strong>
											</div>
											<h3 class="h6 mb-2"><?= $h($product['name']) ?></h3>
											<?php if (!empty($product['description'])): ?>
												<p class="text-muted small mb-3"><?= $h($product['description']) ?></p>
											<?php endif; ?>
											<span class="product-card-more">Voir le détail <i class="bi bi-arrow-right"></i></span>
										</div>
									</article>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>
