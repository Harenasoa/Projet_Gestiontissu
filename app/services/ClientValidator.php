<?php
class ClientValidator {

public static function valider(array $donnees) {
        $v = [
            'nom'       => trim((string)($donnees['nom'] ?? '')),
            'prenom'    => trim((string)($donnees['prenom'] ?? '')),
            'telephone' => preg_replace('/\s+/', '', (string)($donnees['telephone'] ?? '')),
            'email'     => trim((string)($donnees['email'] ?? '')),
            'adresse'   => trim((string)($donnees['adresse'] ?? '')),
        ];

        $erreurs = [];

        if ($v['nom'] === '') {
            $erreurs['nom'] = "Le nom est obligatoire.";
        } elseif (mb_strlen($v['nom']) < 2) {
            $erreurs['nom'] = "Le nom doit contenir au moins 2 caractères.";
        } elseif (mb_strlen($v['nom']) > 50) {
            $erreurs['nom'] = "Le nom est trop long (50 caractères max).";
        }

        if ($v['prenom'] !== '' && mb_strlen($v['prenom']) < 2) {
            $erreurs['prenom'] = "Le prénom doit contenir au moins 2 caractères.";
        }

        if ($v['telephone'] !== '' && !preg_match('/^[0-9]{8,15}$/', $v['telephone'])) {
            $erreurs['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
        }

        if ($v['email'] !== '' && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'email n'est pas valide (ex : nom@domaine.com).";
        }

        if (mb_strlen($v['adresse']) > 150) {
            $erreurs['adresse'] = "L'adresse est trop longue (150 caractères max).";
        }

        return ['ok' => count($erreurs) === 0, 'erreurs' => $erreurs, 'valeurs' => $v];
    }
}