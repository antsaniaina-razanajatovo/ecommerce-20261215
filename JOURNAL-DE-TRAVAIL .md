# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe |P19 Groupe B |
| Date du TD |15/12/26 |
| Dépôt Git (URL) | https://github.com/antsaniaina-razanajatovo/ecommerce-20261215 |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | `781ba1f` |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/antsaniaina-razanajatovo/ecommerce-20261215 |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAKOTONANAHARY | Hasina Barijaona | 4902 | koanamahavany@gmail.com | koanamahavany-dev / koanamahavany@gmail.com |
| 2 | |RAZANAJATOVO  |Antsaniaina Ruddy |4659 |antsaniainarazanajatovo@gmail.com | antsaniaina-razanajatovo

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Antsaniana| - | terminé | `6925ffa`, `37c7f6d` |
| 1 | Table `categorie`, menu issu de la base | RAKOTONANAHARY Hasina Barijaona | - | terminé | `7177198`, `37c7f6d` |
| 2 | Table `produit`, liste des produits d'une catégorie | Antsaniaina| - | terminé | `7177198`, `b4e6cb0`, `37c7f6d` |
| 3 | Fiche produit | Antsaniana | - | terminé | `37c7f6d` |
| 4 | Backoffice : ajout et liste | RAKOTONANAHARY Hasina Barijaona | - | terminé | `37c7f6d` |
| 5 | Backoffice : modification | RAKOTONANAHARY Hasina Barijaona | - | terminé | `37c7f6d` |
| 6 | Backoffice : suppression, photos multiples | RAKOTONANAHARY Hasina Barijaona | - | terminé | `37c7f6d` |
| 7 | CRUD catégorie, validations | Antsaniaina | - | non fait | - |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 15:51 | 16:30 | RAKOTONANAHARY Hasina Barijaona | 0-6 | Lecture du PDF, installation de FlightPHP, création de SQLite, des modèles, des routes, des vues, du backoffice et des tests HTTP | `composer.json`, `composer.lock`, `public/index.php`, `public/.htaccess`, `app/models/*.php`, `app/views/**/*.php`, `sql/schema.sql`, `data/shop.db` | `6925ffa`, `7177198`, `b4e6cb0`, `37c7f6d`, `781ba1f` | OK |
| 15/12/2026 | 16:31 | 16:33 | RAKOTONANAHARY Hasina Barijaona | Documentation | Remplissage du journal officiel du TD | `JOURNAL-DE-TRAVAIL (1).md` | Aucun pour l'instant | OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15/12/2026 à 14:51
- **Auteur :** RAKOTONANAHARY Hasina Barijaona
- **Outil et modèle :** chat
- **Étape concernée :**1 2 3
- **Objectif visé :** 

**Prompt envoyé :**

```text
lis TD-ecommerce-flightPHP.pdf et donne une demarche a faire
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a extrait le PDF, installé FlightPHP, créé SQLite, les modèles, les routes, les vues publiques, le backoffice et les tests.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** Correction de la gestion des fichiers uploadés lorsque `$_FILES['photos']['name']` est une chaîne ou un tableau.
- **Vérification :** Tests PHP avec `php -l`, création de la base avec `sqlite3 data/shop.db < sql/schema.sql`, tests HTTP sur `/`, `/categorie/1`, `/produit/1` et `/admin/produits`, puis test POST d'ajout.
- **Fichier(s) et commit concernés :** `public/index.php`, `app/models/*.php`, `app/views/**/*.php`, `sql/schema.sql`, `data/shop.db`
- **Explication personnelle :** FlightPHP charge les vues depuis `app/views` et utilise des routes centralisées dans `public/index.php`. Les modèles utilisent des requêtes préparées avec SQLite; les photos sont enregistrées dans `public/uploads`.

### Prompt n° 2

- **Date et heure :** 15/12/2026 à 15:31
- **Auteur :** Antsaniaina
- **Outil et modèle :** chat
- **Étape concernée :** Documentation
- **Objectif visé :** 

**Prompt envoyé :**

```text

```

**Réponse de l'IA (résumé) :**

> L'IA a créé un fichier de synthèse dans le dépôt, puis a été informée que ce fichier avait été retiré.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** 
- **Vérification :** Contrôle du chemin du fichier, de son contenu et des informations Git disponibles.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL (1).md`
- **Explication personnelle :** Le journal doit séparer les travaux techniques, les prompts IA, les difficultés et les contributions. Il doit contenir uniquement des informations vérifiables.

### Prompt n° 3

- **Date et heure :** 
- **Auteur :** 
- **Outil et modèle :** 
- **Étape concernée :** 
- **Objectif visé :** 

**Prompt envoyé :**

```text

```

**Réponse de l'IA (résumé) :**

> L'IA a relevé les informations Git vérifiables, consulté les fichiers du projet et rempli les sections du modèle.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** 
- **Vérification :** 
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL (1).md`
- **Explication personnelle :** C

### Prompt n° 4

- **Date et heure :** 
- **Auteur :** 
- **Outil et modèle :** 
- **Étape concernée :** 
- **Objectif visé :** 
**Prompt envoyé :**

```text

```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a relevé les prompts déjà effectués, ajouté le nouveau prompt avec sa date, son auteur, son objectif et résumé son utilisation dans le journal.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** 
- **Vérification :** 
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL (1).md`
- **Explication personnelle :** 
### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | RAKOTONANAHARY Hasina Barijaona | 0-4 | modifiée | `6925ffa`, `7177198`, `b4e6cb0`, `37c7f6d`, `781ba1f` |
| 2 | Razanajatovo Antsaniaina | Documentation | modifiée | Aucun |
|
---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15/12/2026 | RAKOTONANAHARY Hasina Barijaona | 4 | `array_filter(): Argument #1 ($array) must be of type array, string given` | `$_FILES['photos']['name']` peut être une chaîne lors d'un seul fichier | Normalisation des noms, fichiers temporaires et erreurs en tableaux | GitHub Copilot / PHP |
| 15/12/2026 | RAKOTONANAHARY Hasina Barijaona | 4 | `500 Internal Server Error` lors du test POST d'ajout | Un seul fichier pouvait rendre les valeurs de `$_FILES` sous forme textuelle au lieu de tableaux | Adaptation de `enregistrer_photos()` pour gérer les deux formes | GitHub Copilot / PHP |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
14  koanamahavany-dev <koanamahavany@gmail.com>
4   antsaniaina-razanajatovo <antsaniainarazanajatovo@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| koanamahavany-dev | 14 | 78 | Installation, vues, backoffice, modèles, données, documentation assistée |
| antsaniaina-razanajatovo | 4 | 22 | Initialisation, code préparatoire et intégration |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | Les chemins relatifs deviennent incorrects sur une URL comme `/produit/3`, car le navigateur les cherche sous `/produit/assets`. Les chemins commençant par `/assets` ciblent toujours la racine du serveur. | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Une requête préparée sépare le SQL des données et limite les injections SQL. Elle vérifie aussi que les paramètres sont transmis séparément à SQLite. | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | POST évite qu'une requête de navigation ou un clic accidentel déclenche une suppression. Une fenêtre `confirm()` demande encore une confirmation à l'utilisateur. | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La gestion des photos multiples a été la plus difficile, car `$_FILES` peut contenir des chaînes ou des tableaux selon le nombre de fichiers envoyés. Il fallait gérer les noms, les fichiers temporaires et les erreurs. | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | Mise en place complète |
| 1 | oui | Menu dynamique complet |
| 2 | oui | Liste dynamique complète |
| 3 | oui | Fiche dynamique complète |
| 4 | oui | Ajout et liste complets |
| 5 | oui | Modification complète |
| 6 | oui | Suppression et photos multiples complètes |
| 7 | non | CRUD catégorie, validations du produit et gestion des catégories protégées non réalisées |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le dernier hash connu sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA connu figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées

