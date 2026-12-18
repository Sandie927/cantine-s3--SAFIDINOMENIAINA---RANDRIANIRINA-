# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :SAFIDINOMENIAINA Alexandria Jeanine De Rauzier 
- **Numéro d'étudiant** : ETU004987
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Sandie927/cantine-s3--SAFIDINOMENIAINA---RANDRIANIRINA-.git
- **Binôme** : ETU004994


## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18-12-2026 | T1 : mise en place de la route POST /reserver, lecture du formulaire et enregistrement. | 0c736af | Aucun jeu vérifié | ETU004994 (binôme B) |
| 18-12-2026 | T2 : correction de R1, validation du nom, des couverts et du menu, rendu du message et conservation des saisies. | 0315e90 | N1-01 à N1-09 | Relu avec le binôme B. |
| 18-12-2026 | Vérification du jeu N1-16 : début demain. | Aucun nouveau commit | N1-16 : échec actuel, la réservation était acceptée au lieu d'être refusée par R3 | ETU004994 (binôme B) |
| 18-12-2026 | Séparation de R1 et R2 dans les fichiers `modeles/VerifierR1.php` et `modeles/VerifierR2.php`, puis appel des fonctions depuis la route POST. | Aucun nouveau commit | R1 : N1-01 à N1-09 ; R2 : N1-10 à N1-14, tous les cas sont validés | Relu avec le binôme B : les tests R2 passent.

## Difficultés rencontrées

R1 ne réaffichait pas la vue après la soumission et ne conservait pas les saisies. J'ai ajouté `Flight::render('accueil', ...)` avec les variables `message`, `type`, `saisie` et `dateJour`. Le test N1-16 a montré que R3 n'était pas encore implémentée : une réservation commençant le lendemain était acceptée au lieu d'être refusée. J'ai ensuite extrait R1 et R2 dans des fonctions séparées, afin que la route appelle les vérifications dans l'ordre fixe des règles.

## Apprentissages

R1 vérifie dans l'ordre le nom du client, le nombre entier de couverts puis l'existence du menu. R2 vérifie le format et l'existence des dates, la date de fin, puis la durée maximale de cinq jours. Une validation fiable doit produire un premier message commençant par le numéro de règle concerné et ne rien enregistrer en cas de refus. J'ai aussi compris qu'il faut réinitialiser la base avec `php bin/init-db.php` avant chaque série de jeux d'essai.
