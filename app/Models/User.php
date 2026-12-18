<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    /**
     * Recherche un utilisateur par son nom d'utilisateur
     */
    public function findByUsername(string $username): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE username = ?"
        );

        $stmt->execute([$username]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    /**
     * Authentifie un utilisateur
     */
    public function authenticate(string $username, string $password): array|false
    {
        $user = $this->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }
}
