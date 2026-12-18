<?php
namespace App\Core;

use PDO;

class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = static::getDB();
    }

    /**
     * Crée et retourne une connexion PDO à la base de données
     */
    public static function getDB(): PDO
    {
        static $pdo;
        
        if (!$pdo) {
            $host = $_ENV['DB_HOST'];
            $dbname = $_ENV['DB_NAME'] ?? '';
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASSWORD'];
            
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        return $pdo;
    }
}
