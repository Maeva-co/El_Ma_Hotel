<?php
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$period = $period ?? 'month';
$dateStart = $dateStart ?? date('Y-m-01');
$dateEnd = $dateEnd ?? date('Y-m-d');
$todayOrders = (int) ($todayOrders ?? 0);
$revenue = (float) ($revenue ?? 0);
$pendingOrders = (int) ($pendingOrders ?? 0);
$evolution = $revenueEvolution ?? [];
$labels = array_column($evolution, 'period');
$values = array_map(static fn(array $row): float => (float) $row['revenue'], $evolution);
?>
<section class="page-view page-view-dashboard" data-page-view="tableau-de-bord">
	<form class="toolbar mb-4" method="get" action="/app/tableau-de-bord">
		<select class="form-select" name="period" id="dashboardPeriod" style="max-width:180px">
			<option value="day" <?= $period === 'day' ? 'selected' : '' ?>>Jour</option>
			<option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Semaine</option>
			<option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Mois</option>
			<option value="year" <?= $period === 'year' ? 'selected' : '' ?>>Année</option>
			<option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Personnalisée</option>
		</select>
		<div id="customPeriod" class="d-flex gap-2 <?= $period === 'custom' ? '' : 'd-none' ?>">
			<input class="form-control" type="date" name="date_start" value="<?= $h($dateStart) ?>" aria-label="Date de début">
			<input class="form-control" type="date" name="date_end" value="<?= $h($dateEnd) ?>" aria-label="Date de fin">
		</div>
		<button class="btn btn-outline-primary btn-sm px-3" type="submit">Afficher</button>
	</form>

	<div class="row g-3 mb-4">
		<div class="col-md-4">
			<div class="surface-card p-4 h-100">
				<span class="stat-icon"><i class="bi bi-receipt"></i></span>
				<div class="text-muted small mt-3">Commandes du jour</div>
				<strong class="h3 d-block mb-0"><?= $todayOrders ?></strong>
			</div>
		</div>
		<div class="col-md-4">
			<div class="surface-card p-4 h-100">
				<span class="stat-icon gold"><i class="bi bi-currency-exchange"></i></span>
				<div class="text-muted small mt-3">Chiffre d'affaires</div>
				<strong class="h3 d-block mb-0"><?= number_format($revenue, 0, ',', ' ') ?> MGA</strong>
			</div>
		</div>
		<div class="col-md-4">
			<div class="surface-card p-4 h-100">
				<span class="stat-icon blue"><i class="bi bi-hourglass-split"></i></span>
				<div class="text-muted small mt-3">Commandes en attente</div>
				<strong class="h3 d-block mb-0"><?= $pendingOrders ?></strong>
			</div>
		</div>
	</div>

	<div class="surface-card p-4">
		<div class="section-heading mb-3">
			<h2>Évolution du chiffre d'affaires</h2>
			<span class="text-muted small">Du <?= date('d/m/Y', strtotime($dateStart)) ?> au <?= date('d/m/Y', strtotime($dateEnd)) ?></span>
		</div>
		<canvas id="revenueChart" height="260" data-labels='<?= $h(json_encode($labels, JSON_UNESCAPED_UNICODE)) ?>' data-values='<?= $h(json_encode($values)) ?>' aria-label="Graphique du chiffre d'affaires"></canvas>
		<?php if ($evolution === []): ?><p class="text-muted text-center mt-3 mb-0">Aucune commande facturée sur cette période.</p><?php endif; ?>
	</div>
</section>
