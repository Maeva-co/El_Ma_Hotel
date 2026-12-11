<?php
$products = $products ?? [];
$old = $old ?? [ 'product_id' => '', 'quantity' => '' ];
$errors = $errors ?? [];
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="page-view page-view-stock-form" data-page-view="stocks">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="surface-card reservation-form" method="post" action="/app/stocks/nouveau">
			<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
			<div class="section-heading">
				<h2>Informations du nouvel arrivage</h2>
				<span class="text-muted small">La date d’arrivée est enregistrée automatiquement.</span>
			</div>
			<?php if (isset($errors['form'])): ?>
				<div class="alert alert-danger" role="alert"><?= $h($errors['form']) ?></div>
			<?php endif; ?>
			<div class="row g-3">
				<div class="col-md-8">
					<label class="form-label" for="stockProduct">Produit *</label>
					<select class="form-select <?= isset($errors['product_id']) ? 'is-invalid' : '' ?>" id="stockProduct" name="product_id" required>
						<option value="">Choisir un produit</option>
						<?php foreach ($products as $product): ?>
							<option value="<?= (int) $product['id'] ?>" <?= (string) $old['product_id'] === (string) $product['id'] ? 'selected' : '' ?>>
								<?= $h($product['name']) ?> · <?= $h($product['category_label']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if (isset($errors['product_id'])): ?>
						<div class="invalid-feedback"><?= $h($errors['product_id']) ?></div>
					<?php endif; ?>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="stockQuantity">Quantité *</label>
					<input class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>" id="stockQuantity" name="quantity" type="number" min="1" step="1" required value="<?= $h($old['quantity']) ?>">
					<?php if (isset($errors['quantity'])): ?>
						<div class="invalid-feedback"><?= $h($errors['quantity']) ?></div>
					<?php endif; ?>
				</div>
			</div>
			<div class="form-divider"></div>
			<div class="d-flex flex-wrap gap-2">
				<button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2 me-2"></i>Enregistrer l’arrivage</button>
				<a class="btn btn-light border px-4" href="/app/stocks">Annuler</a>
			</div>
		</form>
	</div>
</section>
