<h1>Importer des contacts</h1>

<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (isset($successCount, $errorCount)): ?>
    <div class="import-report">
        <h2>Résultat de l'import</h2>

        <p>Contacts importés : <?= $successCount ?></p>
        <p>Erreurs : <?= $errorCount ?></p>

        <?php if (!empty($errors)): ?>
            <h3>Détail des erreurs</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<form action="/index.php?uri=contact/import" method="POST" enctype="multipart/form-data">
    <label for="csv">Sélectionner un fichier CSV :</label>

    <input type="file" name="csv" id="csv" accept=".csv" required>

    <button type="submit">Importer</button>
</form>
<div class="instructions">
    <h3>Format attendu</h3>

    <p>Le fichier CSV doit contenir les colonnes suivantes :</p>

    <ul>
        <li>Nom</li>
        <li>Prénom</li>
        <li>Email</li>
        <li>Téléphone</li>
    </ul>

    <p>La première ligne doit contenir les noms des colonnes.</p>
</div>
<p>
    <a href="/contacts_exemple.csv" download>
        Télécharger un exemple de fichier CSV
    </a>
</p>