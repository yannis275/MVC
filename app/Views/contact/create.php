<h2><?= htmlspecialchars($title) ?></h2>
<?php if (!empty($errors['general'])): ?>
    <div style="color: red; margin-bottom: 15px;">
        <?= htmlspecialchars($errors['general']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?uri=contact/store">
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" 
            id="nom" 
            name="nom" 
            value="<?= htmlspecialchars($data['nom']) ?>" 
            required>
        <?php if (!empty($errors['nom'])): ?>
            <span style="color: red;"><?= htmlspecialchars($errors['nom']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" 
            id="prenom" 
            name="prenom" 
            value="<?= htmlspecialchars($data['prenom']) ?>">
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" 
            id="email" 
            name="email" 
            value="<?= htmlspecialchars($data['email']) ?>" 
            required>
        <?php if (!empty($errors['email'])): ?>
            <span style="color: red;"><?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="telephone">Téléphone</label>
        <input type="text" 
            id="telephone" 
            name="telephone" 
            value="<?= htmlspecialchars($data['telephone']) ?>">
        <?php if (!empty($errors['telephone'])): ?>
            <span style="color: red;"><?= htmlspecialchars($errors['telephone']) ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit" class="btn">Créer le contact</button>
        <a href="/contacts" class="btn">Annuler</a>
    </div>
</form>
