<?php

namespace App\Core;

class Validator
{
    /**
     * Vérifie le format et le domaine d'un email
     */
    public static function validateEmail(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $domain = substr(strrchr($email, '@'), 1);

        return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A');
    }
    /**
     * Vérifie le format d'un numéro de téléphone français
     */
    public static function validatePhone(string $phone): bool
    {
        // Supprimer les espaces, points et tirets
        $phone = preg_replace('/[\s.-]/', '', $phone);

        // Convertir +33 ou 0033 en 0
        if (str_starts_with($phone, '+33')) {
            $phone = '0' . substr($phone, 3);
        } elseif (str_starts_with($phone, '0033')) {
            $phone = '0' . substr($phone, 4);
        }

        return preg_match('/^0[1-9][0-9]{8}$/', $phone) === 1;
    }
    /**
     * Vérifie les données d'un contact
     */
    public static function validateContact(array $data): array
    {
        $errors = [];

        // Vérifier le nom
        if (empty($data['nom'])) {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($data['nom']) < 2) {
            $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $data['nom'])) {
            $errors['nom'] = 'Le nom contient des caractères non autorisés.';
        }

        // Vérifier le prénom
        if (empty($data['prenom'])) {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($data['prenom']) < 2) {
            $errors['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
        } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $data['prenom'])) {
            $errors['prenom'] = 'Le prénom contient des caractères non autorisés.';
        }

        // Vérifier l'email
        if (empty($data['email'])) {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (!self::validateEmail($data['email'])) {
            $errors['email'] = "L'adresse email est invalide.";
        }

        // Vérifier le téléphone s'il est renseigné
        if (!empty($data['telephone']) && !self::validatePhone($data['telephone'])) {
            $errors['telephone'] = 'Le numéro de téléphone est invalide.';
        }

        return $errors;
    }
}
