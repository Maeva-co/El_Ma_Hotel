<?php
$reservation = $reservation ?? null;
$errors = $errors ?? [];
$clients = $clients ?? [];
$old = $old ?? [ 'client_id' => '', 'room_id' => '', 'date_start' => date('Y-m-d'), 'date_end' => '' ];
$isEdit = is_array($reservation);
$action = $isEdit ? '/app/reservations/' . (int) $reservation['id'] . '/modifier' : '/app/reservations/nouvelle';
$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="page-view page-view-new-reservation" data-page-view="nouvelle-reservation">
	<div id="mainContent" class="page-view-content" aria-live="polite">
		<form class="surface-card reservation-form" id="reservationForm" method="post" action="<?= $action ?>">
			<input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
			<div class="section-heading"><h2>Informations du séjour</h2><span class="text-muted small">Réservation · El Ma Hotel</span></div>
			<div class="row g-3">
				<div class="col-md-6"><label class="form-label" for="clientId">Client *</label><select class="form-select <?= isset($errors['client_id']) ? 'is-invalid' : '' ?>" id="clientId" name="client_id" required><option value="">Choisir un client</option><?php foreach ($clients as $client): ?><option value="<?= (int) $client['id'] ?>" <?= (string) $client['id'] === (string) $old['client_id'] ? 'selected' : '' ?>><?= $h($client['name']) ?> · <?= $h($client['phone']) ?></option><?php endforeach; ?></select><?php if (isset($errors['client_id'])): ?><div class="invalid-feedback"><?= $h($errors['client_id']) ?></div><?php elseif ($clients === []): ?><div class="form-text">Aucun client enregistré. <a href="/app/clients/nouveau">Créer un client</a>.</div><?php endif; ?></div>
				<div class="col-md-6"><label class="form-label" for="reservationRoom">Chambre disponible *</label><select class="form-select <?= isset($errors['room_id']) ? 'is-invalid' : '' ?>" id="reservationRoom" name="room_id" required><option value="">Choisir une chambre</option><?php foreach ($rooms as $room): ?><option value="<?= (int) $room['id'] ?>" <?= (string) $room['id'] === (string) $old['room_id'] ? 'selected' : '' ?>>Chambre <?= (int) $room['number'] ?> · <?= $h($room['room_type']) ?></option><?php endforeach; ?></select><?php if (isset($errors['room_id'])): ?><div class="invalid-feedback"><?= $h($errors['room_id']) ?></div><?php else: ?><div class="form-text">Seules les chambres disponibles sont proposées.</div><?php endif; ?></div>
				<div class="col-md-3"><label class="form-label" for="dateStart">Date de début *</label><input class="form-control <?= isset($errors['date_start']) ? 'is-invalid' : '' ?>" id="dateStart" type="date" name="date_start" required value="<?= $h($old['date_start']) ?>"><?php if (isset($errors['date_start'])): ?><div class="invalid-feedback"><?= $h($errors['date_start']) ?></div><?php endif; ?></div>
				<div class="col-md-3"><label class="form-label" for="dateEnd">Date de fin</label><input class="form-control <?= isset($errors['date_end']) ? 'is-invalid' : '' ?>" id="dateEnd" type="date" name="date_end" value="<?= $h($old['date_end']) ?>"><?php if (isset($errors['date_end'])): ?><div class="invalid-feedback"><?= $h($errors['date_end']) ?></div><?php else: ?><div class="form-text">Facultative.</div><?php endif; ?></div>
			</div>
			<div class="form-divider"></div>
			<div class="d-flex flex-wrap gap-2"><button class="btn btn-primary px-4" type="submit"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Enregistrer les modifications' : 'Créer la réservation' ?></button><a class="btn btn-light border px-4" href="/app/reservations">Annuler</a></div>
		</form>
	</div>
</section>
