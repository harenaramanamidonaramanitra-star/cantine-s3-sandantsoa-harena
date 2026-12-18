# Journal de travail : ETU4802

- **Nom** : Harena · **Rôle** : B
- **Binôme** : Sandantsoa Ratovonomenjanahary (ETU4974)
- **Dépôt** : `cantine-s3-sandantsoa-harena`

| Date & heure | Tâche | Hash | Jeux d'essai | Relecture croisée |
|---|---|---|---|---|
| 2026-12-18 (~15:35) | Relecture de T1 (`POST /reserver`) et T2 (`src/Validation.php`, R1–R2) de Sandantsoa | `6daa487`, `fa405d4`, `e696216` | N1-01 à N1-14 (à confirmer en exécution) | Relu par Harena : classe `App\Validation` (`Validation::r1`) avec `trim`/`mb_strlen` sur 1–40 car. ; vérifier `use App\Validation;` et l'enchaînement avec `src/Disponibilite.php` et `src/Tarif.php` |

- **Ma compréhension du code de Sandantsoa** :
  - `public/index.php` (`6daa487` puis `fa405d4`) gère la route `POST /reserver` et branche la validation avant l'enregistrement.
  - `src/Validation.php` (`fa405d4`) isole les contrôles R1–R2 dans `App\Validation` (nom après `trim` de 1 à 40 caractères, couverts, menu, dates).
  - Point d'attention lors de l'intégration : garder l'ordre R1/R2 -> R3/R4 (`src/Disponibilite.php`) -> calcul du prix (`src/Tarif.php`) et vérifier que le namespace `App` est bien chargé sans conflit.
