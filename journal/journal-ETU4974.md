# Journal de travail : ETU4974

- **Nom** : Sandantsoa Ratovonomenjanahary (ETU4974) · **Rôle** : A
- **Binôme** : Harena (ETU4802)
- **Dépôt** : `cantine-s3-sandantsoa-harena`

| Date & heure | Tâche | Hash | Jeux d'essai | Relecture croisée |
|---|---|---|---|---|
| 2026-12-18 (avant 14:55) | Clonage du dépôt de Harena (`cantine-s3-sandantsoa-harena`) et vérification du `tree` | `<hash>` | — | Vu le sous-dossier interne + `src/Disponibilite.php` et `src/Tarif.php` |
| 2026-12-18 (avant 14:55) | Essai `php bin/init-db.php` / `composer start` depuis le dossier parent (erreur de chemin) | `<hash>` | — | Repérage du bon dossier `cantine-s3-sandantsoa-harena/` |
| 2026-12-18 (avant 14:55) | Préparation R1 & R2 (`Validation.php` simplifié) et route `POST /reserver` | `<hash>` | Pas encore tous validés | Alignement sur `views/accueil.php`, `public/index.php` et `schema.sql` |
| 2026-12-18 (~15:27) | **T2** : `src/Validation.php` (R1 et R2) et intégration dans `public/index.php` | `<à compléter après commit>` | En cours (`N1-01` à `N1-14`) | — |
| 2026-12-18 (~15:40) | **T4** : intégration R3/R4 dans `POST /reserver`, jeux d'essai `N1-15` à `N1-24`, étiquette `niveau-1` | `<hash du commit T4>` | `N1-15` à `N1-24` vérifiés (`R3` et `R4`, base réinitialisée) | Relecture de **T3** (`src/Disponibilite.php`) : OK (SQL préparé, `confirmee` exclut `annulee`, `DateTimeImmutable` sans horloge ; appel à brancher dans `public/index.php`) |

- **Fait** : comprendre ton rôle A, vérifier les fichiers du projet, lancer les commandes de démarrage (à rejouer dans le bon dossier), préparer la base de R1/R2 et commencer le journal.
- **Pas encore fait** : exécuter les tests complets N1/N2, coder/pousser les commits finaux, poser les tags `niveau-1` / `niveau-2`, remplir `NOTES.md`.