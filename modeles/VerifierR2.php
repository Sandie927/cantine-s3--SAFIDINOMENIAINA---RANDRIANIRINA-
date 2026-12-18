<?php

class VerifierR2
{
    public static function verifier(string $dateDebut, string $dateFin): ?string
    {
        $d1 = DateTimeImmutable::createFromFormat('!Y-m-d', trim($dateDebut));
        $d2 = DateTimeImmutable::createFromFormat('!Y-m-d', trim($dateFin));

        if ($d1 === false|| $d1->format('Y-m-d') !== trim($dateDebut)|| $d2 === false|| $d2->format('Y-m-d') !== trim($dateFin)) {
            return 'R2 : Verifiez le format et l’existence des dates.';
        }

        if ($d2 < $d1) {
            return 'R2 : Date du premier jour doit être inferieure a celle du dernier jour.';
        }

        $nbJours = (int) $d1->diff($d2)->format('%a') + 1;
        if ($nbJours > 5) {
            return 'R2 : La duree ne peut pas dépasser 5 jours.';
        }

        return null;
    }
}
