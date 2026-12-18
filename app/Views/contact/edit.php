<h1><?= htmlspecialchars($title) ?></h1>

<?php if (isset($_GET['error'])): ?>
	<div class="alert alert-danger">
		<?php 
		switch($_GET['error']) {
			case 'empty_fields':
				echo 'Veuillez remplir tous les champs obligatoires.';
				break;
			case 'invalid_email':
				echo 'Format d\'email invalide.';
				break;
			case 'update_failed':
				echo 'Erreur lors de la mise à jour du contact.';
				break;
			default:
				echo 'Une erreur est survenue.';
		}
		?>
	</div>
<?php endif; ?>

<div class="form-container">
	<form method="POST" action="/contact/<?= $contact['id'] ?>/update">
		<div class="form-group">
			<label for="nom">Nom *</label>
			<input type="text" id="nom" name="nom" value="<?= htmlspecialchars($contact['nom']) ?>" required>
		</div>
		
		<div class="form-group">
			<label for="prenom">Prénom *</label>
			<input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($contact['prenom']) ?>" required>
		</div>
		
		<div class="form-group">
			<label for="email">Email *</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required>
		</div>
		
		<div class="form-group">
			<label for="telephone">Téléphone</label>
			<input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($contact['telephone'] ?? '') ?>">
		</div>
		
		<div class="form-actions">
			<button type="submit" class="btn btn-primary">
				💾 Mettre à jour
			</button>
			<a href="/contacts" class="btn btn-secondary">
				↩️ Retour à la liste
			</a>
		</div>
	</form>
</div>

<style>
.form-container {
	max-width: 500px;
	margin: 0 auto;
	background: #f8f9fa;
	padding: 30px;
	border-radius: 8px;
	box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.form-group {
	margin-bottom: 20px;
}
.form-group label {
	display: block;
	margin-bottom: 5px;
	font-weight: bold;
	color: #333;
}
.form-group input {
	width: 100%;
	padding: 10px;
	border: 1px solid #ddd;
	border-radius: 4px;
	font-size: 16px;
	box-sizing: border-box;
}
.form-group input:focus {
	border-color: #007bff;
	outline: none;
	box-shadow: 0 0 5px rgba(0,123,255,0.3);
}
.form-actions {
	text-align: center;
	margin-top: 30px;
}
.alert {
	padding: 15px;
	margin-bottom: 20px;
	border: 1px solid transparent;
	border-radius: 4px;
}
.alert-danger {
	color: #721c24;
	background-color: #f8d7da;
	border-color: #f5c6cb;
}
.btn {
	display: inline-block;
	padding: 10px 20px;
	text-decoration: none;
	border-radius: 4px;
	border: 1px solid #ddd;
	background: #fff;
	margin: 0 5px;
	cursor: pointer;
	font-size: 14px;
}
.btn-primary {
	background-color: #007bff;
	border-color: #007bff;
	color: white;
}
.btn-primary:hover {
	background-color: #0056b3;
	border-color: #004085;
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
