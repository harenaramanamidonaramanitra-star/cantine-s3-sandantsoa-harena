<?php
declare(strict_types=1);

function calculerMontant(
    int $prixUnitaire,
    int $couverts,
    string $dateJour,
    string $dateDebut,
    string $dateFin
): int {
    $d0 = new DateTimeImmutable($dateJour);
    $d1 = new DateTimeImmutable($dateDebut);
    $d2 = new DateTimeImmutable($dateFin);

    $jours = (int) $d1->diff($d2)->format('%a') + 1;
    $ecart = (int) $d0->diff($d1)->format('%r%a');

    $repas = $couverts * $jours;
    $montant = $repas * $prixUnitaire; // R5 : base

    if ($ecart >= 2 && $ecart <= 4) {
        $montant += intdiv($montant * 10, 100); // R5 : +10 % express
    }

    if ($repas >= 100) {
        $montant -= intdiv($montant * 10, 100); // R6 : -10 % grand groupe
    }

    return intdiv($montant + 99, 100) * 100; // R7 : centaine supérieure
}
