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
| 18-12-2026 | Séparation de R1 et R2 dans les fichiers `modeles/VerifierR1.php` et `modeles/VerifierR2.php`, puis appel des fonctions depuis la route POST. | Aucun nouveau commit | R1 : N1-01 à N1-09 ; R2 : N1-10 à N1-14 | Relu avec le binôme B : les tests R1/R2 passent. |
| 18-12-2026 | Vérification croisée des règles de prix R5, R6 et R7 réalisées par le binôme B. | fb66d47 | N2-06 à N2-09 vérifiés sur le code du binôme : remises et arrondis validés | Relu le code de l'étudiant B ETU004994. |
| 18-12-2026 | T6 : implémentation de R8 dans `VerifierR8.php` et création de la route `POST /annuler/@id`. | fb66d47 | N2-10 à N2-19 : remboursements, annulation refusée, numéro inconnu et réservation déjà annulée | Relecture croisée avec le binôme B ETU004994. |
| 18-12-2026 | Résolution du conflit Git lors de la fusion du travail du binôme avec R5-R8. | fb66d47 | Vérification de syntaxe PHP : `public/index.php` et les modèles | Relu avec le binôme B avant le push. |

## Difficultés rencontrées

R1 ne réaffichait pas la vue après la soumission et ne conservait pas les saisies. J'ai ajouté `Flight::render('accueil', ...)` avec les variables `message`, `type`, `saisie` et `dateJour`. Le test N1-16 a montré que R3 n'était pas encore implémentée : une réservation commençant le lendemain était acceptée au lieu d'être refusée. J'ai ensuite extrait R1 et R2 dans des fonctions séparées, afin que la route appelle les vérifications dans l'ordre fixe des règles.

Pour R8, j'ai dû gérer cinq cas distincts : réservation inconnue, déjà annulée, déjà commencée, remboursement à 50 % et remboursement à 100 %. J'ai utilisé une division entière avec `intdiv()` pour éviter les nombres décimaux. R5-R7 avaient été réalisés par mon binôme : je me suis concentrée sur leur vérification croisée, notamment les limites de 99/100 repas et les arrondis à la centaine.

## Apprentissages

R1 vérifie dans l'ordre le nom du client, le nombre entier de couverts puis l'existence du menu. R2 vérifie le format et l'existence des dates, la date de fin, puis la durée maximale de cinq jours. R8 doit vérifier l'identité de la réservation avant de calculer l'écart, puis mettre à jour la ligne au lieu de la supprimer. J'ai compris qu'il faut réinitialiser la base avec `php bin/init-db.php` avant chaque série de jeux d'essai et utiliser des calculs entiers pour les montants.
