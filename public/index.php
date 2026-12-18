<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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

    if ($client == '' || mb_strlen($client) > 40) {
        $message = 'R1 : Le nom doit contenir entre 1 et 40 caracteres.';
    }
    elseif (!is_numeric($couverts) || $couverts < 1 || $couverts > 50 || $couverts != (int)$couverts) {
        $message = 'R1 : Le nombre de couverts doit etre un entier entre 1 et 50.';
    }
    else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $stmt->execute([$menu]);

        if ($stmt->fetchColumn() == 0) {
            $message = "R1 : Le menu n'existe pas.";
        }
    }

    if ($message == '') {
        // R2 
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
        'saisie' => [],
        'dateJour' => $dateJour
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
