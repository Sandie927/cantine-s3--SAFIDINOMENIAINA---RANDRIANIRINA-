<?php

class CalculR5
{
    public static function calculer($pdo, $menu, $couverts, $dateDebut, $dateFin, $dateJour)
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = ?');
        $stmt->execute([$menu]);
        $prix = (int) $stmt->fetchColumn();

        $debut = new DateTimeImmutable($dateDebut);
        $fin = new DateTimeImmutable($dateFin);
        $jour = new DateTimeImmutable($dateJour);

        $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;
        $repas = (int) $couverts * $nombreJours;
        $base = $repas * $prix;

        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart >= 2 && $ecart <= 4) {
            $majoration = intdiv($base * 10, 100);
            $base += $majoration;
        }

        return $base;
    }
}
