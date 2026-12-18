<?php

class VerifierR1
{
    public static function verifier($pdo, $client, $couverts, $menu)
    {
        // Vérifier le nom
        if ($client == '' || strlen($client) > 40) {
            return 'R1 : Le nom doit contenir entre 1 et 40 caracteres.';
        }

        // Vérifier le nombre de couverts
        if (!is_numeric($couverts)|| $couverts < 1|| $couverts > 50|| $couverts != (int)$couverts) {
            return 'R1 : Le nombre de couverts doit etre un entier entre 1 et 50.';
        }

        // Vérifier si le menu existe
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $stmt->execute([$menu]);

        if ($stmt->fetchColumn() == 0) {
            return "R1 : Le menu n'existe pas.";
        }

        return null;
    }
}