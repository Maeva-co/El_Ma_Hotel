<section class="public-page-title">
	<div class="container">
		<span class="eyebrow">Le confort en toute simplicité</span>
		<h1>Nos chambres</h1>
		<p>Choisissez l’espace qui accompagnera votre séjour à Marrakech.</p>
	</div>
</section>
<section class="public-section">
	<div class="container">
		<div class="row g-4">
			<?php if (empty($roomTypes)): ?>
				<div class="col-12"><p class="empty-state">Aucun type de chambre n’est disponible pour le moment.</p></div>
			<?php else: ?>
				<?php foreach ($roomTypes as $roomType): ?>
					<?php include __DIR__ . '/_carte-type.php'; ?>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
