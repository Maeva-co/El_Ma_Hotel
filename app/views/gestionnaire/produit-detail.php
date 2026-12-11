<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$imageName = basename((string) ($product['image'] ?? ''));
if ($imageName === '' || $imageName === '.') $imageName = 'serviette.jpg';
?>
<section class="page-view page-view-product-detail" data-page-view="produits" data-product-view="detail">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<article class="surface-card product-detail-card">
			<div class="row g-4 align-items-center">
				<div class="col-lg-5">
					<img class="product-detail-image" src="/assets/images/<?= rawurlencode($imageName) ?>" alt="<?= $h($product['name']) ?>">
				</div>
				<div class="col-lg-7">
					<span class="product-category"><?= $h($product['category_label']) ?></span>
					<h2 class="product-detail-title"><?= $h($product['name']) ?></h2>
					<p class="product-detail-price"><?= number_format((int) $product['price'], 0, ',', ' ') ?> MGA</p>
					<p class="text-muted mb-4"><?= $product['description'] !== null && $product['description'] !== '' ? $h($product['description']) : 'Aucune description pour ce produit.' ?></p>
					<div class="d-flex flex-wrap gap-2">
						<?php if ($canWrite): ?>
							<a class="btn btn-primary px-4" href="/app/produits/<?= (int) $product['id'] ?>/modifier"><i class="bi bi-pencil me-2"></i>Modifier le produit</a>
						<?php endif; ?>
						<a class="btn btn-light border px-4" href="/app/produits"><i class="bi bi-arrow-left me-2"></i>Retour aux produits</a>
					</div>
				</div>
			</div>
			<?php if ($canWrite): ?>
				<form method="post" action="/app/produits/<?= (int) $product['id'] ?>/supprimer" data-confirm="Supprimer ce produit ?">
					<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
					<button class="btn btn-outline-danger px-4" type="submit">Supprimer</button>
				</form>
			<?php endif; ?>
			<?php if (($authUser['role'] ?? '') === 'Administrateur'): ?>
				<form method="post" action="/app/produits/<?= (int) $product['id'] ?>/supprimer-definitivement" data-confirm="Supprimer définitivement ce produit ?">
					<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
					<button class="btn btn-danger px-4" type="submit">Supprimer définitivement</button>
				</form>
			<?php endif; ?>
		</article>
	</div>
</section>
