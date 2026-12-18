# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : SAFIDINOMENIAINA Alexandria Jeanine De Rauzier
- **Numéro d'étudiant** : ETU004987

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18-12-2026 | GitHub Copilot | Vérifier R1 et corriger son affichage dans la page. | Gardée avec modifications : rendu de la vue ajouté et saisies conservées. | Tests HTTP des cas R1, contrôle PHP et base remise propre. | 0315e90 |
| 2 | 18-12-2026 | GitHub Copilot | Tester le jeu N1-16 sur R3. | Gardée : l'essai a révélé que R3 n'était pas implémentée. | Soumission HTTP du cas N1-16 et remise à zéro de la base. | Aucun nouveau commit |
| 3 | 18-12-2026 | GitHub Copilot | Extraire R1 et R2 dans des fonctions appelées depuis la route POST. | Gardée après vérification : R1 puis R2 sont appelés dans l'ordre. | Tests du menu inconnu, d'une date invalide et d'une saisie valide. | Aucun nouveau commit |
| 4 | 18-12-2026 | GitHub Copilot | Vérifier si les fonctions R1 et R2 suivent toutes les conditions. | Gardée avec une correction nécessaire : R1 doit mieux traiter les caractères Unicode et les nombres entiers strictement numériques ; R2 doit vérifier le format exact. | Cas limites testés avec PHP, notamment accents, `20.0`, `1e1`, `12,5` et dates invalides. | Aucun nouveau commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : Une réponse initiale présentait R1 comme terminé alors que `strlen()` pouvait rejeter des noms avec des caractères accentués et que `is_numeric()` acceptait des formes non entières. J'ai vérifié les résultats avec des cas limites.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : La route lit les champs, appelle `VerifierR1::verifier()`, puis `VerifierR2::verifier()` si R1 est valide. Si un message reste, elle ne fait aucune insertion et réaffiche la page avec le résultat.
