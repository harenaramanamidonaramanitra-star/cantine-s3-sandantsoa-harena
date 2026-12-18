<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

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

// T1 : enregistrer une réservation avec montant = 0 (sans règles pour l'instant)
Flight::route('POST /reserver', function () use ($afficherAccueil) {
    $pdo  = Database::connexion();
    $data = Flight::request()->data;

    $client    = (string) ($data->client ?? '');
    $menu      = (string) ($data->menu ?? '');
    $couverts  = (int) ($data->couverts ?? 0);
    $dateDebut = (string) ($data->date_debut ?? '');
    $dateFin   = (string) ($data->date_fin ?? '');
    $dateJour  = (string) ($data->date_jour ?? '2026-03-02');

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
        $client,
        $menu,
        $couverts,
        $dateDebut,
        $dateFin,
        'confirmee',
        $dateJour,
    ]);

    $afficherAccueil($pdo, 'Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();