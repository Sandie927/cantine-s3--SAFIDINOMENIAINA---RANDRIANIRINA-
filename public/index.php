<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../modeles/VerifierR1.php';
require_once __DIR__ . '/../modeles/VerifierR2.php';
require_once __DIR__ . '/../modeles/Controller.php';
require_once __DIR__ . '/../modeles/CalculR5.php';
require_once __DIR__ . '/../modeles/CalculPrix.php';
require_once __DIR__ . '/../modeles/VerifierR8.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $data = Flight::request()->data;

    $client = trim($data->client);
    $menu = $data->menu;
    $couverts = $data->couverts;
    $dateDebut = $data->date_debut;
    $dateFin = $data->date_fin;
    $dateJour = $data->date_jour;

    $message = '';
    $type = 'erreur';

    // R1 : nom, nombre de couverts et menu existant.
    $message = VerifierR1::verifier($pdo, $client, $couverts, $menu);

    // R2 : format des dates, ordre des dates et durée maximale.
    if ($message === null) {
        $message = VerifierR2::verifier($dateDebut, $dateFin);
    }
    if($message === null){
        $message = Controller::delai_controll($dateDebut, $dateJour);
    }

    // R3 : délai minimum de préparation.
    // R4 : disponibilité maximale de 120 couverts par jour.
    if ($message === null) {

        // R5, R6 et R7 : base et majoration, remise grand groupe, arrondi.
        $montant = CalculPrix::calculer(
            $pdo,
            $menu,
            (int) $couverts,
            $dateDebut,
            $dateFin,
            $dateJour
        );

        $stmt = $pdo->prepare(
            "INSERT INTO reservations(client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, ?, 'confirmee', ?)"
        );

        $stmt->execute([
            $client,
            $menu,
            $couverts,
            $dateDebut,
            $dateFin,
            $montant,
            $dateJour
        ]);

        $message = 'Réservation enregistrée avec succès ! Montant : '
            . number_format($montant, 0, ',', ' ') . ' Ar.';
        $type = 'succes';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ],
        'dateJour' => $dateJour
    ]);
});

// R8 : annulation, remboursement et mise à jour de la réservation.
Flight::route('POST /annuler/@id', function ($id) {
    $pdo = Database::connexion();
    $dateJour = (string) Flight::request()->data->date_jour;

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
    $stmt->execute([(int) $id]);
    $reservation = $stmt->fetch();

    $resultat = VerifierR8::verifier($reservation, $dateJour);
    $message = $resultat['message'];
    $type = $resultat['ok'] ? 'succes' : 'erreur';

    if ($resultat['ok']) {
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = ?, remboursement = ?
             WHERE id = ?"
        );
        $stmt->execute([
            $dateJour,
            $resultat['remboursement'],
            (int) $id,
        ]);
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});
// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::start();
