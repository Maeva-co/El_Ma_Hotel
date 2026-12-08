<?php
$typeId = (int) $roomType['id'];
$typeLabel = htmlspecialchars($roomType['label'], ENT_QUOTES, 'UTF-8');
$typeDescription = htmlspecialchars($roomType['description'], ENT_QUOTES, 'UTF-8');
$imageName = basename((string) ($roomType['image'] ?: 'room1.jpg'));
$amenities = array_filter(array_map('trim', explode(',', (string) $roomType['amenities'])));
$detailUrl = '/chambres/' . $typeId;
?>
<div class="col-md-6 col-xl-4">
	<article class="stay-card">
		<a class="stay-card-image" href="<?= $detailUrl ?>" aria-label="Découvrir <?= $typeLabel ?>">
			<img src="/assets/images/<?= rawurlencode($imageName) ?>" alt="<?= $typeLabel ?>">
		</a>
		<div class="stay-card-body">
			<span class="eyebrow">El Ma Hotel</span>
			<h3><a class="stay-title" href="<?= $detailUrl ?>"><?= $typeLabel ?></a></h3>
			<p><?= $typeDescription ?></p>
			<div class="stay-amenities">
				<?php foreach ($amenities as $amenity): ?>
					<span><?= htmlspecialchars($amenity, ENT_QUOTES, 'UTF-8') ?></span>
				<?php endforeach; ?>
			</div>
			<p class="stay-count"><?= (int) $roomType['room_count'] ?> chambres de cette catégorie</p>
			<a class="btn btn-outline-primary btn-sm mt-2" href="<?= $detailUrl ?>">Découvrir la chambre</a>
		</div>
	</article>
</div>
