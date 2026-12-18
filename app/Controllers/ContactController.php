<?php

namespace App\Controllers;

use App\Core\Validator;
use App\Core\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    private Contact $contactModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $this->render('contact/create', [
            'title' => 'Nouveau contact',
            'errors' => [],
            'data' => [
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'telephone' => ''
            ]
        ]);
    }
    /**
     * Affiche le formulaire d'import
     */
    public function import()
    {
        $this->render('contact/import', [
            'title' => 'Importer des contacts'
        ]);
    }

    /**
     * Traite l'import du fichier CSV
     */
    public function processImport()
    {
        // Vérifier si un fichier a été envoyé
        if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            $this->render('contact/import', [
                'title' => 'Importer des contacts',
                'error' => 'Erreur lors de l’envoi du fichier.'
            ]);
            return;
        }
        // Vérifier l'extension du fichier
        $extension = strtolower(pathinfo($_FILES['csv']['name'], PATHINFO_EXTENSION));

        if ($extension !== 'csv') {
            $this->render('contact/import', [
                'title' => 'Importer des contacts',
                'error' => 'Le fichier doit être au format CSV.'
            ]);
            return;
        }
        // Ouvrir le fichier CSV
        $handle = fopen($_FILES['csv']['tmp_name'], 'r');

        if ($handle === false) {
            $this->render('contact/import', [
                'title' => 'Importer des contacts',
                'error' => 'Impossible de lire le fichier CSV.'
            ]);
            return;
        }

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        // Lire la première ligne
        $headers = fgetcsv($handle, 1000, ';');

        // Vérifier les noms des colonnes
        if ($headers !== ['nom', 'prenom', 'email', 'telephone']) {
            fclose($handle);

            $this->render('contact/import', [
                'title' => 'Importer des contacts',
                'error' => 'Le format du fichier CSV est incorrect.'
            ]);
            return;
        }

        if ($headers === false) {
            fclose($handle);

            $this->render('contact/import', [
                'title' => 'Importer des contacts',
                'error' => 'Le fichier CSV est vide.'
            ]);
            return;
        }
        // Parcourir chaque ligne du fichier CSV
        while (($row = fgetcsv($handle, 1000, ';')) !== false) {

            if (count($row) !== 4) {
                $errorCount++;
                $errors[] = "Une ligne contient un nombre incorrect de colonnes.";
                continue;
            }

            $nom = trim($row[0]);
            $prenom = trim($row[1]);
            $email = trim($row[2]);
            $telephone = trim($row[3]);

            if (empty($nom) || empty($prenom) || empty($email)) {
                $errorCount++;
                $errors[] = "Une ligne contient des données obligatoires manquantes.";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorCount++;
                $errors[] = "Adresse email invalide : " . $email;
                continue;
            }

            if ($this->contactModel->emailExists($email)) {
                $errorCount++;
                $errors[] = "Email déjà utilisé : " . $email;
                continue;
            }
            // Créer le contact dans la base de données
            if ($this->contactModel->create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone
            ])) {
                $successCount++;
            } else {
                $errorCount++;
                $errors[] = "Erreur lors de l'import du contact : " . $email;
            }
        }
        // Fermer le fichier CSV
        fclose($handle);

        // Afficher le rapport d'import
        $this->render('contact/import', [
            'title' => 'Résultat de l’import',
            'successCount' => $successCount,
            'errorCount' => $errorCount,
            'errors' => $errors
        ]);
    }
    /**
     * Traite la création d'un contact
     */
    public function store()
    {
        // Vérifier que c'est bien un POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /contact/create');
            exit;
        }

        // Récupérer et nettoyer les données
        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? '')
        ];

        // Validation simple
        $errors = $this->validateContact($data);

        // S'il y a des erreurs, on réaffiche le formulaire
        if (!empty($errors)) {
            $this->render('contact/create', [
                'title' => 'Nouveau contact',
                'errors' => $errors,
                'data' => $data // Pour repeupler le formulaire
            ]);
            return;
        }

        // Tentative de création en base
        $success = $this->contactModel->create($data);

        // Vérifier si l'email existe déjà
        if (empty($errors) && $this->contactModel->emailExists($data['email'])) {
            $errors['email'] = 'Cette adresse email est déjà utilisée.';
        }

        if ($success) {
            // Redirection vers la liste avec message de succès
            header('Location: /contacts?success=created');
            exit;
        } else {
            // Erreur lors de l'insertion
            $this->render('contact/create', [
                'title' => 'Nouveau contact',
                'errors' => ['general' => 'Erreur lors de la création du contact'],
                'data' => $data
            ]);
        }
    }

    /**
     * Valide les données du contact
     */
    private function validateContact(array $data): array
    {
        return Validator::validateContact($data);
    }

    /**
     * Affiche la page de confirmation de suppression
     */
    public function index()
    {
        // Nombre de contacts par page
        $limit = 5;

        // Récupérer le numéro de page
        $page = max(1, (int)($_GET['page'] ?? 1));

        // Compter le nombre total de contacts
        $totalContacts = $this->contactModel->count();

        // Calculer le nombre total de pages
        $totalPages = max(1, (int)ceil($totalContacts / $limit));

        // Vérifier que la page demandée existe
        $page = min($page, $totalPages);

        // Récupérer les contacts de la page actuelle
        $contacts = $this->contactModel->getPaginated($page, $limit);

        // Gestion des messages
        $message = '';
        if (isset($_GET['success'])) {
            switch ($_GET['success']) {
                case 'created':
                    $message = 'Contact créé avec succès !';
                    break;
                case 'updated':
                    $message = 'Contact mis à jour avec succès !';
                    break;
                case 'deleted':
                    $message = 'Contact supprimé avec succès !';
                    break;
            }
        }

        // Afficher la vue
        $this->render('contact/index', [
            'title' => 'Liste des contacts',
            'contacts' => $contacts,
            'totalContacts' => $totalContacts,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'message' => $message
        ]);
    }
    public function search()
    {
        $search = trim($_GET['q'] ?? '');

        $contacts = $this->contactModel->search($search);

        $this->render('contact/index', [
            'title' => 'Résultats de recherche',
            'contacts' => $contacts,
            'totalContacts' => count($contacts),
            'totalPages' => 1,
            'currentPage' => 1,
            'search' => $search,
            'message' => ''
        ]);
    }
    /**
     * Exporte les contacts au format CSV
     */
    public function exportCsv()
    {
        $contacts = $this->contactModel->getAll();

        if (empty($contacts)) {
            echo "Aucun contact à exporter";
            return;
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="contacts_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, ['ID', 'Nom', 'Prénom', 'Email', 'Téléphone'], ';');

        foreach ($contacts as $contact) {
            fputcsv($output, [
                $contact['id'],
                $contact['nom'],
                $contact['prenom'],
                $contact['email'],
                $contact['telephone']
            ], ';');
        }


        fclose($output);


        exit;
    }
    /**
     * Traite la suppression du contact
     */
    public function destroy(int $id)
    {
        // Vérifier que c'est bien un POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /contacts');
            exit;
        }

        if ($id <= 0) {
            header('Location: /contacts?error=invalid_id');
            exit;
        }

        // Vérifier que le contact existe
        $contact = $this->contactModel->getById($id);
        if (!$contact) {
            header('Location: /contacts?error=not_found');
            exit;
        }

        // Tentative de suppression
        $success = $this->contactModel->delete($id);

        if ($success) {
            // Redirection avec message de succès
            header('Location: /contacts?success=deleted');
            exit;
        } else {
            // Erreur lors de la suppression
            header('Location: /contacts?error=delete_failed');
            exit;
        }
    }
    /**
     * Affiche le formulaire d'édition d'un contact
     */
    public function edit(int $id)
    {
        if ($id <= 0) {
            header('Location: /contacts?error=invalid_id');
            exit;
        }

        // Récupérer le contact à éditer
        $contact = $this->contactModel->getById($id);

        if (!$contact) {
            header('Location: /contacts?error=not_found');
            exit;
        }

        // Afficher la vue d'édition avec les données actuelles
        $this->render('contact/edit', [
            'title' => 'Modifier le contact',
            'contact' => $contact
        ]);
    }

    /**
     * Traite la mise à jour du contact
     */
    public function update(int $id)
    {
        // Vérifier que c'est bien un POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /contacts');
            exit;
        }

        if ($id <= 0) {
            header('Location: /contacts?error=invalid_id');
            exit;
        }

        // Vérifier que le contact existe
        $contact = $this->contactModel->getById($id);
        if (!$contact) {
            header('Location: /contacts?error=not_found');
            exit;
        }

        // Récupérer et nettoyer les données
        $nom = trim(htmlspecialchars($_POST['nom'] ?? ''));
        $prenom = trim(htmlspecialchars($_POST['prenom'] ?? ''));
        $email = trim(htmlspecialchars($_POST['email'] ?? ''));
        $telephone = trim(htmlspecialchars($_POST['telephone'] ?? ''));

        // Validation des données (comme pour la création)
        if (empty($nom) || empty($prenom) || empty($email)) {
            header('Location: /contact/' . $id . '/edit?error=empty_fields');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: /contact/' . $id . '/edit?error=invalid_email');
            exit;
        }

        // Préparer les données pour la mise à jour
        $data = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => !empty($telephone) ? $telephone : null
        ];

        // Tentative de mise à jour
        $success = $this->contactModel->update($id, $data);

        if ($success) {
            // Redirection avec message de succès
            header('Location: /contacts?success=updated');
            exit;
        } else {
            // Erreur lors de la mise à jour
            header('Location: /contact/' . $id . '/edit?error=update_failed');
            exit;
        }
    }
}
