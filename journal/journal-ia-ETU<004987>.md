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
| 4 | 18-12-2026 | GitHub Copilot | Guider l'implémentation de R8, puis tester les annulations. | Gardée et modifiée : implémentation complète, avec vérification HTTP des cas N2-10 à N2-19. | Base réinitialisée pour chaque cas, statut et remboursement contrôlés dans SQLite. | fb66d47 |
| 5 | 18-12-2026 | GitHub Copilot | Résoudre le conflit Git lié à R3 et aux modèles R5-R8. | Gardée après validation : imports conservés, marqueurs supprimés et conflit ajouté au commit de résolution. | `php -l` sur les fichiers PHP principaux, tests R3 et N2-09. | fb66d47 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : Une réponse initiale présentait R1 comme terminé alors que `strlen()` pouvait rejeter des noms avec des caractères accentués et que `is_numeric()` acceptait des formes non entières. J'ai vérifié les résultats avec des cas limites.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R8 récupère la réservation par son identifiant, vérifie son existence et son statut, calcule l'écart entre la date du jour et le premier jour, puis applique 100 %, 50 % ou 0 % de remboursement. Elle met uniquement à jour la ligne avec le statut annulé, la date d'annulation et le remboursement. R5-R7 ont été réalisés par mon binôme : j'ai vérifié leurs jeux de prix N2-06 à N2-09 et compris l'ordre base, majoration, remise puis arrondi.
