<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$clients = $clients ?? [];
$products = $products ?? [];
$lines = $lines ?? [];
$old = $old ?? ['client_id' => '', 'lines' => []];
$errors = $errors ?? [];
$editing = $editing ?? false;
$orderId = (int) ($order['id'] ?? 0);
?>
<section class="page-view page-view-order-form">
	<?php if (isset($errors['form'])): ?><div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-2"></i><?= $h($errors['form']) ?></div><?php endif; ?>
	<form class="surface-card reservation-form order-form" method="post" action="<?= $editing ? '/app/commandes/' . $orderId . '/modifier' : '/app/commandes/nouvelle' ?>">
		<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
		<div class="section-heading"><h2>Informations de la commande</h2><span class="text-muted small">Les lignes sans produit sont ignorées.</span></div>
		<div class="mb-4">
			<label class="form-label" for="orderClient">Client *</label>
			<select class="form-select <?= isset($errors['client_id']) ? 'is-invalid' : '' ?>" id="orderClient" name="client_id" required>
				<option value="">Choisir un client</option>
				<?php foreach ($clients as $client): ?>
					<option value="<?= (int) $client['id'] ?>" <?= (string) ($old['client_id'] ?? '') === (string) $client['id'] ? 'selected' : '' ?>><?= $h($client['name']) ?> · <?= $h($client['phone']) ?></option>
				<?php endforeach; ?>
			</select>
			<?php if (isset($errors['client_id'])): ?><div class="invalid-feedback d-block"><?= $h($errors['client_id']) ?></div><?php elseif ($clients === []): ?><div class="form-text">Aucun client n’est enregistré. <a href="/app/clients/nouveau">Créer un client</a>.</div><?php endif; ?>
		</div>
		<div class="section-heading"><h2>Produits commandés</h2><button class="btn btn-outline-primary" type="button" data-order-add-line><i class="bi bi-plus-lg me-2"></i>Ajouter une ligne</button></div>
		<?php if (isset($errors['lines'])): ?><div class="alert alert-warning py-2" role="alert"><?= $h($errors['lines']) ?></div><?php endif; ?>
		<div class="table-wrap order-lines-wrap" data-order-line-list data-max-lines="8">
			<table class="table order-lines-table">
				<thead><tr><th scope="col">Ligne</th><th scope="col">Produit</th><th scope="col">Prix unitaire</th><th scope="col">Quantité</th><th scope="col"><span class="visually-hidden">Supprimer</span></th></tr></thead>
				<tbody>
				<?php foreach ($lines as $index => $line): ?>
					<?php
					$productError = $errors['lines.' . $index . '.product_id'] ?? null;
					$quantityError = $errors['lines.' . $index . '.quantity'] ?? null;
					$selectedPrice = null;
					foreach ($products as $p) {
						if ((string) ($line['product_id'] ?? '') === (string) $p['id']) { $selectedPrice = (float) $p['price']; break; }
					}
					?>
					<tr data-order-line>
						<td class="text-muted" data-line-number><?= $index + 1 ?></td>
						<td>
							<input type="hidden" name="lines[<?= $index ?>][line_id]" value="<?= (int) ($line['line_id'] ?? 0) ?: '' ?>">
							<select class="form-select <?= $productError ? 'is-invalid' : '' ?>" name="lines[<?= $index ?>][product_id]" data-order-product aria-label="Produit de la ligne <?= $index + 1 ?>">
								<option value="" data-price="">Choisir un produit</option>
								<?php foreach ($products as $product): ?>
									<option value="<?= (int) $product['id'] ?>" data-price="<?= (float) $product['price'] ?>" <?= (string) ($line['product_id'] ?? '') === (string) $product['id'] ? 'selected' : '' ?>><?= $h($product['name']) ?></option>
								<?php endforeach; ?>
							</select>
							<?php if ($productError): ?><div class="invalid-feedback d-block"><?= $h($productError) ?></div><?php endif; ?>
						</td>
						<td class="text-nowrap text-muted" data-line-price><?= $selectedPrice !== null ? number_format($selectedPrice, 0, ',', ' ') . ' MGA' : '—' ?></td>
						<td><input class="form-control order-quantity <?= $quantityError ? 'is-invalid' : '' ?>" type="number" min="1" max="9999" name="lines[<?= $index ?>][quantity]" value="<?= $h($line['quantity'] ?? '') ?>" aria-label="Quantité de la ligne <?= $index + 1 ?>" placeholder="1"><?php if ($quantityError): ?><div class="invalid-feedback"><?= $h($quantityError) ?></div><?php endif; ?></td>
						<td><button class="action-button text-danger" type="button" data-order-remove-line aria-label="Supprimer la ligne <?= $index + 1 ?>" title="Supprimer la ligne"><i class="bi bi-dash-circle"></i></button></td>
					</tr>
				<?php endforeach; ?>
				<?php if ($products === []): ?><tr><td colspan="5" class="text-center text-muted py-4">Aucun produit n’est disponible dans le catalogue.</td></tr><?php endif; ?>
				</tbody>
			</table>
		</div>
		<template id="orderLineTemplate">
			<tr data-order-line>
				<td class="text-muted" data-line-number></td>
				<td><select class="form-select" name="lines[__INDEX__][product_id]" data-order-product aria-label="Produit de la ligne __INDEX__"><option value="" data-price="">Choisir un produit</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>" data-price="<?= (float) $product['price'] ?>"><?= $h($product['name']) ?></option><?php endforeach; ?></select></td>
				<td class="text-nowrap text-muted" data-line-price>—</td>
				<td><input class="form-control order-quantity" type="number" min="1" max="9999" name="lines[__INDEX__][quantity]" aria-label="Quantité de la ligne __INDEX__" placeholder="1"></td>
				<td><button class="action-button text-danger" type="button" data-order-remove-line aria-label="Supprimer cette ligne" title="Supprimer la ligne"><i class="bi bi-dash-circle"></i></button></td>
			</tr>
		</template>
		<p class="form-text mt-2">Le total est calculé côté serveur à partir des prix du catalogue au moment de l’enregistrement.</p>
		<div class="form-divider"></div>
		<div class="d-flex flex-wrap gap-2"><button class="btn btn-primary px-4" type="submit" <?= $clients === [] || $products === [] ? 'disabled' : '' ?>><i class="bi bi-check2 me-2"></i><?= $editing ? 'Enregistrer les modifications' : 'Créer la commande' ?></button><a class="btn btn-light border px-4" href="<?= $editing ? '/app/commandes/' . $orderId : '/app/commandes' ?>">Annuler</a></div>
	</form>
</section>
