<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../modeles/VerifierR1.php';
require_once __DIR__ . '/../modeles/VerifierR2.php';
require_once __DIR__ . '/../modeles/Controller.php';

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

    $message = VerifierR1::verifier($pdo, $client, $couverts, $menu);

    if ($message === null) {
        $message = VerifierR2::verifier($dateDebut, $dateFin);
    }
    if($message === null){
        $message = Controller::delai_controll($dateDebut, $dateJour);
    }

    if ($message === null) {
        // R3
        // R4 

        $stmt = $pdo->prepare(
            "INSERT INTO reservations(client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)"
        );

        $stmt->execute([
            $client,
            $menu,
            $couverts,
            $dateDebut,
            $dateFin,
            $dateJour
        ]);

        $message = 'Réservation enregistrée avec succès !';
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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
