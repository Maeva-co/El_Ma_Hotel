<?php
$product = $product ?? null;
$categories = $categories ?? [];
$old = $old ?? [ 'category_id' => '', 'name' => '', 'description' => '', 'price' => '' ];
$errors = $errors ?? [];
$isEdit = is_array($product);
$action = $isEdit ? '/app/produits/' . (int) $product['id'] . '/modifier' : '/app/produits/nouveau';
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="page-view page-view-product-form" data-page-view="produits" data-product-view="<?= $isEdit ? 'edit' : 'create' ?>">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="surface-card reservation-form product-form" method="post" action="<?= $action ?>">
			<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
			<div class="section-heading">
				<h2><?= $isEdit ? 'Informations du produit' : 'Nouveau produit' ?></h2>
				<span class="text-muted small">Le prix est indiqué en MGA.</span>
			</div>
			<?php if (isset($errors['form'])): ?><div class="alert alert-danger" role="alert"><?= $h($errors['form']) ?></div><?php endif; ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label" for="productName">Nom du produit *</label>
					<input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="productName" name="name" required maxlength="255" value="<?= $h($old['name']) ?>">
					<?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $h($errors['name']) ?></div><?php endif; ?>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="productCategory">Catégorie *</label>
					<select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="productCategory" name="category_id" required>
						<option value="">Choisir une catégorie</option>
						<?php foreach ($categories as $category): ?>
							<option value="<?= (int) $category['id'] ?>" <?= (string) $old['category_id'] === (string) $category['id'] ? 'selected' : '' ?>><?= $h($category['label']) ?></option>
						<?php endforeach; ?>
					</select>
					<?php if (isset($errors['category_id'])): ?><div class="invalid-feedback"><?= $h($errors['category_id']) ?></div><?php endif; ?>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="productPrice">Prix (MGA) *</label>
					<input class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" id="productPrice" name="price" type="number" min="0" step="1" required value="<?= $h($old['price']) ?>">
					<?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= $h($errors['price']) ?></div><?php endif; ?>
				</div>
				<div class="col-12">
					<label class="form-label" for="productDescription">Description</label>
					<textarea class="form-control" id="productDescription" name="description" rows="4"><?= $h($old['description']) ?></textarea>
				</div>
			</div>
			<div class="product-image-note mt-3">
				<img src="/assets/images/serviette.jpg" alt="" loading="lazy">
				<span>Cette image temporaire est utilisée pour tous les produits.</span>
			</div>
			<div class="form-divider"></div>
			<div class="d-flex flex-wrap gap-2">
				<button class="btn btn-primary px-4" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le produit' ?></button>
				<a class="btn btn-light border px-4" href="<?= $isEdit ? '/app/produits/' . (int) $product['id'] : '/app/produits' ?>">Annuler</a>
			</div>
		</form>
	</div>
</section>
