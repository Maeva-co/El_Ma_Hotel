<?php
$typeLabel = htmlspecialchars($roomType['label'], ENT_QUOTES, 'UTF-8');
?>
<section class="public-page-title">
	<div class="container">
		<a class="detail-back-link" href="/chambres"><i class="bi bi-arrow-left me-2"></i>Toutes nos chambres</a>
		<h1><?= $typeLabel ?></h1>
		<p>Découvrez les espaces et les équipements de cette catégorie.</p>
	</div>
</section>
<section class="public-section">
	<div class="container">
		<div class="room-detail-summary">
			<div>
				<span class="eyebrow">Équipements</span>
				<h2>Un séjour tout en confort</h2>
			</div>
			<div class="stay-amenities">
				<?php foreach ($furniture as $item): ?>
					<span><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></span>
				<?php endforeach; ?>
			</div>
		</div>
		<h2 class="room-detail-heading">Les chambres de cette catégorie</h2>
		<?php if (empty($rooms)): ?>
			<p class="empty-state">Aucune chambre n’est disponible dans cette catégorie pour le moment.</p>
		<?php else: ?>
			<div class="row g-4">
				<?php foreach ($rooms as $room): ?>
					<?php $imageName = basename((string) ($room['image'] ?: 'room1.jpg')); ?>
					<div class="col-md-6 col-xl-4">
						<article class="stay-card">
							<img src="/assets/images/<?= rawurlencode($imageName) ?>" alt="<?= $typeLabel ?> — chambre <?= (int) $room['number'] ?>">
							<div class="stay-card-body">
								<h3>Chambre <?= (int) $room['number'] ?></h3>
								<p class="mb-0"><?= htmlspecialchars($room['floor'], ENT_QUOTES, 'UTF-8') ?></p>
							</div>
						</article>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<!-- <div class="text-center mt-5">
			<a class="btn btn-primary px-4" href="mailto:bonjour@elmahotel.ma?subject=<?= rawurlencode('Renseignements — ' . $roomType['label']) ?>">Demander des renseignements</a>
		</div> -->
	</div>
</section>
