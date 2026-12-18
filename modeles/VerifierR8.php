<?php

class VerifierR8
{
    public static function verifier($reservation, $dateJour)
    {
        // Verifier si la réservation existe
        if ($reservation == false) {
            return [
                'ok' => false,
                'message' => 'R8 : Numero de reservation inconnu.',
                'remboursement' => 0
            ];
        }

        // VVerifier si elle est deja annulee
        if ($reservation['statut'] == 'annulee') {
            return [
                'ok' => false,
                'message' => 'R8 : Reservation deja annulee.',
                'remboursement' => 0
            ];
        }

        // Calculer l'ecart entre les dates
        $jour = new DateTime($dateJour);
        $debut = new DateTime($reservation['date_debut']);

        $ecart = $jour->diff($debut)->format('%r%a');

        // Verifier si la reservation a deja commence
        if ($ecart < 0) {
            return [
                'ok' => false,
                'message' => 'R8 : La reservation a deja commence.',
                'remboursement' => 0
            ];
        }

        // Determiner le pourcentage de remboursement
        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        // Calculer le remboursement
        $remboursement = intdiv(
            $reservation['montant'] * $pourcentage,
            100
        );

        return [
            'ok' => true,
            'message' => 'Annulation acceptee. Remboursement : ' . $remboursement . ' Ar.',
            'remboursement' => $remboursement
        ];
    }
}