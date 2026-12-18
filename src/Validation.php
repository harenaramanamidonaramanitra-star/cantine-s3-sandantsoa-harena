<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

class Validation
{
    /**
     * R1 : nom (1 à 40 car. après trim), couverts (entier 1 à 50), menu existant.
     */
    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $nom = trim($client);
        $longueur = mb_strlen($nom);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
        }

        if (!ctype_digit($couverts)) {
            return 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
        }

        $nbCouverts = (int) $couverts;
        if ($nbCouverts < 1 || $nbCouverts > 50) {
            return 'R1 : le nombre de couverts doit être compris entre 1 et 50.';
        }

        $stmt = $pdo->prepare('SELECT 1 FROM menus WHERE code = ?');
        $stmt->execute([$menu]);
        if ($stmt->fetchColumn() === false) {
            return 'R1 : le menu choisi n\'existe pas.';
        }

        return null;
    }

    /**
     * R2 : format AAAA-MM-JJ, dates réelles, fin >= début, durée <= 5 jours.
     */
    public static function r2(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::parseDate($dateDebut);
        $fin = self::parseDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être valides et au format AAAA-MM-JJ.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $jours = (int) $debut->diff($fin)->days + 1;
        if ($jours > 5) {
            return 'R2 : la durée maximale d\'une réservation est de 5 jours.';
        }

        return null;
    }

    private static function parseDate(string $date): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }

        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($d === false || $d->format('Y-m-d') !== $date) {
            return null;
        }

        return $d;
    }
}