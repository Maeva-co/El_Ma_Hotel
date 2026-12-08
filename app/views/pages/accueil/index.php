<section class="hero">
	<div class="container hero-inner">
		<div class="hero-copy">
			<span class="eyebrow">L’art de recevoir à Marrakech</span>
			<h1>Un séjour pensé<br>pour vous.</h1>
			<p>Une maison chaleureuse où chaque détail invite à ralentir, découvrir et se sentir chez soi.</p>
			<a class="btn btn-gold" href="/chambres">Découvrir nos chambres<i class="bi bi-arrow-right ms-2"></i></a>
		</div>
	</div>
</section>
<section class="public-section">
	<div class="container">
		<div class="public-section-heading">
			<span class="eyebrow">Nos chambres</span>
			<h2>Votre refuge au cœur de la ville</h2>
			<p>Des espaces lumineux et confortables, imaginés pour vous offrir une parenthèse sereine.</p>
		</div>
		<div class="row g-4">
			<?php if (empty($roomTypes)): ?>
				<div class="col-12"><p class="empty-state">Aucun type de chambre n’est disponible pour le moment.</p></div>
			<?php else: ?>
				<?php foreach ($roomTypes as $roomType): ?>
					<?php include __DIR__ . '/../chambres/_carte-type.php'; ?>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<div class="text-center mt-4"><a class="btn btn-outline-primary px-4" href="/chambres">Voir toutes nos chambres</a></div>
	</div>
</section>
<section class="public-section about-band">
	<div class="container about-band-inner">
		<img src="/assets/images/hotel-lounge.jpg" alt="Salon lumineux de l’hôtel">
		<div class="about-copy">
			<span class="eyebrow">L’esprit El Ma</span>
			<h2>La douceur d’un lieu à part.</h2>
			<p>Au fil des ruelles de Marrakech, El Ma Hotel vous ouvre ses portes dans une atmosphère authentique et apaisante. Notre équipe veille à rendre chaque moment simple, attentionné et mémorable.</p>
			<a class="btn btn-primary mt-2" href="/chambres">Explorer les chambres</a>
		</div>
	</div>
</section>
