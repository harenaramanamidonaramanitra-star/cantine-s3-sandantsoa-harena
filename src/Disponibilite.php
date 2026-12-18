<?php
declare(strict_types=1);

function couvertsReservesLeJour(PDO $pdo, string $date): int
{
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0)
         FROM reservations
         WHERE statut = 'confirmee'
           AND date_debut <= :date_debut
           AND date_fin >= :date_fin"
    );
    $stmt->execute([
        ':date_debut' => $date,
        ':date_fin' => $date,
    ]);

    return (int) $stmt->fetchColumn();
}

function verifierDelaiEtDisponibilite(
    PDO $pdo,
    string $dateJour,
    string $dateDebut,
    string $dateFin,
    int $couvertsDemandes
): ?string {
    $d0 = new DateTimeImmutable($dateJour);
    $d1 = new DateTimeImmutable($dateDebut);
    $ecart = (int) $d0->diff($d1)->format('%r%a');

    if ($ecart < 2) {
        return 'R3 : il faut au moins 2 jours entre la date du jour et le début.';
    }

    $jour = new DateTimeImmutable($dateDebut);
    $fin = new DateTimeImmutable($dateFin);

    while ($jour <= $fin) {
        $deja = couvertsReservesLeJour($pdo, $jour->format('Y-m-d'));
        if ($deja + $couvertsDemandes > 120) {
            return 'R4 : plus assez de places le ' . $jour->format('Y-m-d') . '.';
        }
        $jour = $jour->modify('+1 day');
    }

    return null;
}
