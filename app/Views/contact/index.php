<h1><?= htmlspecialchars($title) ?></h1>

<form action="/index.php" method="GET">
    <input type="hidden" name="uri" value="contacts/search">

    <input
        type="text"
        name="q"
        placeholder="Rechercher un contact..."
        value="<?= htmlspecialchars($search ?? '') ?>">

    <button type="submit">Rechercher</button>
</form>

<?php if (!empty($search)): ?>
    <a href="/index.php?uri=contacts">Voir tous les contacts</a>
<?php endif; ?>

<?php if (!empty($message)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <?php
        switch ($_GET['error']) {
            case 'not_found':
                echo 'Contact non trouvé.';
                break;
            case 'invalid_id':
                echo 'ID de contact invalide.';
                break;
            case 'delete_failed':
                echo 'Erreur lors de la suppression du contact.';
                break;
            default:
                echo 'Une erreur est survenue.';
        }
        ?>
    </div>
<?php endif; ?>


<div class="actions">
    <a href="/index.php?uri=contact/create" class="btn btn-primary">Nouveau contact</a>
    <a href="/index.php?uri=contacts/export" class="btn-export">Exporter en CSV</a>
    <a href="/index.php?uri=contact/import" class="btn btn-primary">Importer un CSV</a>
    <p>Total : <strong><?= $totalContacts ?></strong> contact<?= $totalContacts > 1 ? 's' : '' ?></p>
</div>

<?php if (empty($contacts)): ?>
    <div class="empty-state">
        <p>Aucun contact trouvé.</p>
        <a href="/index.php?uri=contact/create" class="btn btn-primary">Créer le premier contact</a>
    </div>
<?php else: ?>
    <table class="contacts-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= htmlspecialchars($contact['nom']) ?></td>
                    <td><?= htmlspecialchars($contact['prenom']) ?></td>
                    <td><?= htmlspecialchars($contact['email']) ?></td>
                    <td><?= !empty($contact['telephone']) ? htmlspecialchars($contact['telephone']) : '-' ?></td>
                    <td class="actions">
                        <a href="/index.php?uri=contact/<?= $contact['id'] ?>/edit" class="btn btn-sm btn-primary">✏️ Modifier</a>
                        <a href="/index.php?uri=contact/<?= $contact['id'] ?>/delete" class="btn btn-sm btn-danger"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?')">🗑️ Supprimer</a>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="/index.php?uri=contacts&page=<?= $currentPage - 1 ?>">Précédent</a>
        <?php endif; ?>

        <span>
            Page <?= $currentPage ?> sur <?= $totalPages ?>
        </span>

        <?php if ($currentPage < $totalPages): ?>
            <a href="/index.php?uri=contacts&page=<?= $currentPage + 1 ?>">Suivant</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<style>
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }

    .alert-success {
        color: #3c763d;
        background-color: #dff0d8;
        border-color: #d6e9c6;
    }

    .actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        border: 1px solid #ddd;
        background: #fff;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .btn-sm {
        padding: 4px 8px;
        font-size: 12px;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .contacts-table {
        width: 100%;
        border-collapse: collapse;
    }

    .contacts-table th,
    .contacts-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .contacts-table th {
        background-color: #f8f9fa;
        font-weight: bold;
    }

    .contacts-table tr:hover {
        background-color: #f5f5f5;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-top: 20px;
    }

    .pagination a {
        padding: 8px 12px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 4px;
    }

    /* Formulaire de recherche */
    form input[type="text"] {
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        margin-right: 5px;
    }

    form button {
        padding: 8px 12px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    /* Lien Voir tous les contacts */
    form+a {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 12px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 4px;
    }

    .btn-export {
        display: inline-block;
        padding: 8px 12px;
        background-color: #28a745;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        margin-left: 5px;
    }

    .btn-export:hover {
        background-color: #218838;
    }
</style>