<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Contact extends Model
{
    /**
    * Récupère tous les contacts
    */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM contacts ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
/**
     * Récupère les contacts d'une page
     */
    public function getPaginated(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;

        $stmt = $this->db->prepare("
            SELECT * FROM contacts
            ORDER BY nom ASC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
 * Recherche des contacts
 */
public function search(string $search): array
{
    $stmt = $this->db->prepare("
        SELECT * FROM contacts
        WHERE nom LIKE :search
        OR prenom LIKE :search
        OR email LIKE :search
        ORDER BY nom ASC
    ");

    $stmt->execute([
        'search' => '%' . $search . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /**
    * Compte le nombre total de contacts
    */
    public function count(): int
    {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM contacts");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int) $result['total'];
        } catch (\PDOException $e) {
            error_log("Erreur comptage contacts : " . $e->getMessage());
            return 0;
        }
    }

/**
 * Supprime un contact par son ID
 */
public function delete(int $id): bool
{
	try {
		$stmt = $this->db->prepare("DELETE FROM contacts WHERE id = ?");
		$result = $stmt->execute([$id]);
		
		// Vérifier si une ligne a été affectée
		return $result && $stmt->rowCount() > 0;
	} catch (\PDOException $e) {
		error_log("Erreur suppression contact : " . $e->getMessage());
		return false;
	}
}

/**
 * Récupère un contact par son ID
 */
public function getById(int $id): ?array
{
	try {
		$stmt = $this->db->prepare("SELECT * FROM contacts WHERE id = ?");
		$stmt->execute([$id]);
		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		
		return $result ? $result : null;
	} catch (\PDOException $e) {
		error_log("Erreur lecture contact : " . $e->getMessage());
		return null;
	}
}

/**
 * Met à jour un contact par son ID
 */
public function update(int $id, array $data): bool
{
	try {
		$stmt = $this->db->prepare("
			UPDATE contacts 
			SET nom = ?, prenom = ?, email = ?, telephone = ? 
			WHERE id = ?
		");
		
		$result = $stmt->execute([
			$data['nom'],
			$data['prenom'], 
			$data['email'],
			$data['telephone'] ?? null,
			$id
		]);
		
		// Vérifier si une ligne a été affectée
		return $result && $stmt->rowCount() > 0;
	} catch (\PDOException $e) {
		error_log("Erreur mise à jour contact : " . $e->getMessage());
		return false;
	}
}

    /**
    * Crée un nouveau contact
    */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO contacts (nom, prenom, email, telephone) 
            VALUES (:nom, :prenom, :email, :telephone)
        ");

        return $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone']
        ]);
    }
    /**
 * Vérifie si un email existe déjà
 */
public function emailExists(string $email): bool
{
    $stmt = $this->db->prepare(
        "SELECT COUNT(*) FROM contacts WHERE email = ?"
    );

    $stmt->execute([$email]);

    return $stmt->fetchColumn() > 0;
}
}
