# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RATOVONOMENJANAHARY Sandantsoa | ETU004974 | sandantsoaratovonomenjanahary-gif |
| Étudiant B | RAMANITRA Ny Ony Harenaniaina | ETU004802 | harenaramanamidonaramanitra-star |

Adresse du dépôt public : https://github.com/harenaramanamidonaramanitra-star/cantine-s3-sandantsoa-harena

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client =$donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
