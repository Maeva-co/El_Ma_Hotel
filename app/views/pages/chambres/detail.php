<template id="roomDetailTemplate">
	<div class="modal-header">
		<div><span class="eyebrow" data-room-floor></span><h2 class="modal-title fs-4 mt-1">Chambre <span data-room-number></span></h2></div>
		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
	</div>
	<div class="modal-body">
		<div class="d-flex align-items-center justify-content-between mb-4"><span data-room-type></span><span data-room-status></span></div>
		<h3 class="h6 mb-3">Mobilier et équipements <span class="text-muted fw-normal">(<span data-room-furniture-count></span>)</span></h3>
		<div class="furniture-list" data-room-furniture></div>
		<div data-room-no-furniture></div>
		<form id="roomStatusForm" class="mt-4">
			<label class="form-label" for="roomStatusSelect">Modifier le statut</label>
			<div class="input-group">
				<select class="form-select" id="roomStatusSelect" name="room_status_id"></select>
				<button class="btn btn-outline-primary" type="submit">Enregistrer</button>
			</div>
		</form>
	</div>
	<div class="modal-footer">
		<div data-room-manager-controls>
			<button class="btn btn-outline-danger me-2" data-action="delete-room" type="button"><i class="bi bi-trash3 me-1"></i>Supprimer</button>
			<button class="btn btn-light border" data-action="edit-room" type="button">Modifier la chambre</button>
		</div>
		<button class="btn btn-light border" data-bs-dismiss="modal" type="button">Fermer</button>
	</div>
</template>
