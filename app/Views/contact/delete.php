<h1><?= htmlspecialchars($title) ?></h1>

<div class="alert alert-warning">
	<strong>⚠️ Attention !</strong> Cette action est irréversible.
</div>

<div class="contact-details">
	<h3>Êtes-vous sûr de vouloir supprimer ce contact ?</h3>
	
	<div class="contact-info">
		<p><strong>Nom :</strong> <?= htmlspecialchars($contact['nom']) ?></p>
		<p><strong>Prénom :</strong> <?= htmlspecialchars($contact['prenom']) ?></p>
		<p><strong>Email :</strong> <?= htmlspecialchars($contact['email']) ?></p>
		<?php if (!empty($contact['telephone'])): ?>
			<p><strong>Téléphone :</strong> <?= htmlspecialchars($contact['telephone']) ?></p>
		<?php endif; ?>
	</div>
	
	<div class="actions">
		<form method="POST" action="/contact/<?= $contact['id'] ?>/destroy" style="display: inline;">
			<button type="submit" class="btn btn-danger">
				🗑️ Confirmer la suppression
			</button>
		</form>
		
		<a href="/contacts" class="btn btn-secondary">
			↩️ Annuler
		</a>
	</div>
</div>

<style>
.alert {
	padding: 15px;
	margin-bottom: 20px;
	border: 1px solid transparent;
	border-radius: 4px;
}
.alert-warning {
	color: #856404;
	background-color: #fff3cd;
	border-color: #ffeaa7;
}
.contact-details {
	background: #f8f9fa;
	padding: 20px;
	border-radius: 8px;
	margin-bottom: 20px;
}
.contact-info {
	margin: 20px 0;
	padding: 15px;
	background: white;
	border-radius: 4px;
	border-left: 4px solid #dc3545;
}
.contact-info p {
	margin: 5px 0;
}
.actions {
	margin-top: 20px;
}
.btn {
	display: inline-block;
	padding: 10px 20px;
	text-decoration: none;
	border-radius: 4px;
	border: 1px solid #ddd;
	background: #fff;
	margin-right: 10px;
	cursor: pointer;
	font-size: 14px;
}
.btn-danger {
	background-color: #dc3545;
	border-color: #dc3545;
	color: white;
}
.btn-danger:hover {
	background-color: #c82333;
	border-color: #bd2130;
}
.btn-secondary {
	background-color: #6c757d;
	border-color: #6c757d;
	color: white;
}
.btn-secondary:hover {
	background-color: #5a6268;
	border-color: #545b62;
}
</style>
