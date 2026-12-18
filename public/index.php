<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Fonction utilitaire pour réafficher la page d'accueil sans se répéter
$afficherAccueil = static function (
    PDO $pdo,
    ?string $message = null,
    string $type = 'succes',
    array $saisie = [],
    string $dateJour = '2026-03-02'
): void {
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
};

// Page d'accueil
Flight::route('GET /', function () use ($afficherAccueil) {
    $afficherAccueil(Database::connexion());
});

// T1 + T2 : enregistrer une réservation avec R1 et R2 (montant = 0 pour le niveau 1)
Flight::route('POST /reserver', function () use ($afficherAccueil) {
    $pdo  = Database::connexion();
    $data = Flight::request()->data;

    $client    = (string) ($data->client ?? '');
    $menu      = (string) ($data->menu ?? '');
    $couverts  = (string) ($data->couverts ?? '');
    $dateDebut = (string) ($data->date_debut ?? '');
    $dateFin   = (string) ($data->date_fin ?? '');
    $dateJour  = (string) ($data->date_jour ?? '2026-03-02');

    $saisie = [
        'client'     => $client,
        'menu'       => $menu,
        'couverts'   => $couverts,
        'date_debut' => $dateDebut,
        'date_fin'   => $dateFin,
    ];

    // R1 : saisies correctes
    $erreur = Validation::r1($pdo, $client, $couverts, $menu);
    if ($erreur !== null) {
        $afficherAccueil($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    // R2 : dates correctes
    $erreur = Validation::r2($dateDebut, $dateFin);
    if ($erreur !== null) {
        $afficherAccueil($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (
            client, menu, couverts, date_debut, date_fin,
            montant, statut, date_reservation, date_annulation, remboursement
        ) VALUES (
            ?, ?, ?, ?, ?,
            0, ?, ?, NULL, 0
        )'
    );

    $stmt->execute([
        trim($client),
        $menu,
        (int) $couverts,
        $dateDebut,
        $dateFin,
        'confirmee',
        $dateJour,
    ]);

    $afficherAccueil($pdo, 'Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();