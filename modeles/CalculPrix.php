<?php

require_once __DIR__ . '/CalculR5.php';

class CalculPrix
{
    public static function calculer($pdo, $menu, $couverts, $dateDebut, $dateFin, $dateJour): int
    {
        $montant = CalculR5::calculer(
            $pdo,
            $menu,
            $couverts,
            $dateDebut,
            $dateFin,
            $dateJour
        );

        $debut = new DateTimeImmutable($dateDebut);
        $fin = new DateTimeImmutable($dateFin);
        $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;
        $repas = (int) $couverts * $nombreJours;

        if ($repas >= 100) {
            $remise = intdiv($montant * 10, 100);
            $montant -= $remise;
        }

        $montant = intdiv($montant + 99, 100) * 100;

        return $montant;
    }
}
