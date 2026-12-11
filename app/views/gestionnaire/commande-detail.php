<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$order = $order ?? [];
$lines = $lines ?? [];
$canEdit = $canEdit ?? false;
$statusChanges = $statusChanges ?? [];
$statusLabels = ['draft' => 'Brouillon', 'validated' => 'Validée', 'delivered' => 'Livrée', 'cancelled' => 'Annulée'];
?>
<section class="page-view page-view-order-detail">
	<div class="d-flex justify-content-between align-items-center gap-3 mb-3"><div><span class="text-muted">Commande</span><h2 class="h4 mb-0">#<?= (int) ($order['id'] ?? 0) ?></h2></div><div class="d-flex gap-2"><?php if ($canEdit): ?><a class="btn btn-primary" href="/app/commandes/<?= (int) $order['id'] ?>/modifier"><i class="bi bi-pencil me-2"></i>Modifier les lignes</a><?php endif; ?><a class="btn btn-light border" href="/app/commandes"><i class="bi bi-arrow-left me-2"></i>Retour aux commandes</a></div></div>
	<div class="surface-card p-4 mb-3"><div class="row g-3"><div class="col-md-6"><div class="text-muted small">Client</div><strong><?= $h($order['client_name'] ?? '') ?></strong><div><?= $h($order['client_phone'] ?? '') ?></div></div><div class="col-md-3"><div class="text-muted small">Statut</div><strong><?= $h($statusLabels[$order['status'] ?? ''] ?? 'Inconnu') ?></strong></div><div class="col-md-3"><div class="text-muted small">Créée le</div><strong><?= !empty($order['created_at']) ? date('d/m/Y à H:i', strtotime($order['created_at'])) : '—' ?></strong></div></div></div>
	<?php if ($statusChanges !== []): ?><div class="d-flex flex-wrap align-items-center gap-2 mb-3"><span class="text-muted me-1">Changer le statut :</span><?php foreach ($statusChanges as $nextStatus): ?><?php $actionLabels = ['validated' => 'Valider', 'delivered' => 'Marquer comme livrée', 'cancelled' => 'Annuler']; ?><form method="post" action="/app/commandes/<?= (int) $order['id'] ?>/modifier-statut" <?= $nextStatus === 'cancelled' ? 'data-confirm="Annuler cette commande ?"' : '' ?>><input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>"><input type="hidden" name="status" value="<?= $h($nextStatus) ?>"><button class="btn <?= $nextStatus === 'cancelled' ? 'btn-outline-danger' : 'btn-outline-primary' ?>" type="submit"><?= $h($actionLabels[$nextStatus] ?? $nextStatus) ?></button></form><?php endforeach; ?></div><?php endif; ?>
	<div class="table-wrap"><table class="table"><thead><tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th class="text-end">Sous-total</th></tr></thead><tbody>
		<?php foreach ($lines as $line): ?><tr><td><span class="primary-cell"><?= $h($line['product_name']) ?></span></td><td><?= number_format((float) $line['unit_price'], 0, ',', ' ') ?> MGA</td><td><?= (int) $line['quantity'] ?></td><td class="text-end"><?= number_format((float) $line['line_total'], 0, ',', ' ') ?> MGA</td></tr><?php endforeach; ?>
		<?php if ($lines === []): ?><tr><td colspan="4" class="text-center text-muted py-4">Cette commande ne contient aucune ligne.</td></tr><?php endif; ?>
	</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= number_format((float) ($order['total_amount'] ?? 0), 0, ',', ' ') ?> MGA</th></tr></tfoot></table></div>
</section>
