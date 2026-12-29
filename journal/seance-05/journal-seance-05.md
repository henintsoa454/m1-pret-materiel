# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU001923 |
| **Nom et prénom** | ANDRIAFENOMANANA Henintsoa |
| **Date** | 29/12/2026 |
| **Durée réelle** | 3h00 |
| **Dépôt public** | https://github.com/henintsoa454/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Windows, 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☒ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Request.php
2. Creation de base
3. Les tests de fonction des models
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:40 | 1 | Section autoload de `composer.json` complété (3 trous), suppression de 'app/autoload.php' remplacement de ces inclusions dans 'public/index.php', 'init.php' et 'test/modeles.php', lancement du script de 'test/modeles.php' | Aucun | Aucun |
| 20:40 | 2 | Modification et complétion de 'public/index.php' (1 trou), mise à jour du format des routes dans 'config/routes.php', suppression des fichiers 'app/Core/Router.php', 'app/Core/Request.php' et 'app/Core/Controller.php', modification des controllers avec utilisation de Flight | Internal Server Error 500 | Ajout des fonctions vue() et erreur() dans 'app/helpers.php' |
| 21:40 | 3 | Fonctions `afficher()` et `erreur()` dans `app/helpers.php`, contrôleurs transformés en classes simples, lecture du formulaire avec `Flight::request()->data`, redirections avec `Flight::redirect()`, pages 404 et 405 avec `Flight::map()` | Erreur `Call to undefined function App\Controllers\int()`, puis message « Prêt enregistré » qui ne s'affichait pas | `int($id)` remplacé par `(int)$id`, ajout de `return` après `Flight::redirect()` dans `enregistrer()` |
| 22:10 | 4 | Tableau de comparaison entre la séance 4 et Flight, et conclusion | Aucun | Aucun |
| 22:25 | 5 | Lecture du code de Flight (`net/Route.php`, `net/Router.php`, `Engine.php`), test de `GET /prets/3/retour` (405) et d'une redirection (303) | Aucun | Aucun |
| 22:35 | 6 | Défi A : routes `/api/equipements` et `/api/equipements/@id`, méthodes `listeAPI()` et `detailAPI()` dans `EquipementController` | Un identifiant inconnu répondait en HTML au lieu de JSON | Remplacement de `erreur()` par `Flight::json([...], 404)` suivi de `return` |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : 'composer.lock' contient une liste des dépendances du projet, on le versionne pour faciliter la mise en place du projet dans un autre environnement. 'composer install' installe les dépendances contenu dans composer.lock et 'composer update' installe les dépendances contenu dans 'composer.json' à leurs dernières versions et met à jour 'composer.lock'

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur. Si une méthode déclare un paramètre int $id, il y aura un erreur serveur car le type ne correspond pas

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge une grande partie des fonctions que j'ai implémenté dans la séance 4.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : La différence de comportement avec mon routeur de la séance 4 est que Flight transmet les paramètres sous forme de texte. La documentation dit comment une fonction est utilisé mais la lecture du code source permet de voir comment ça fonctionne.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui |
| `GET /equipements/2` | 200 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `POST /prets/nouveau` avec des données invalides | 200 | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | Oui |
| `php tests/modeles.php` | 12 OK | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : 'vendor/flightphp/core/flight/net/Route.php' lignes 151 à 162
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. 'vendor/flightphp/core/flight/net/Router.php', lignes 285 à 290
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 ('Engine.php', ligne 928 : `_redirect(string $url, int $code = 303)`). `rediriger()` ('app/Core/Controller.php', ligne 26).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Aucun

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Rajout des fonctions qui renvoie du json dans 'app/Controllers/EquipementController' en se referant aux fonctions existantes, rajout des routes dans 'config/routes.php' 
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Meilleur structure, gestion de dépendance, portabilité du code.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> On peut obtenir `vendor/ avec `composer.lock`

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight::route(url,[class,nom fonction])

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> La différence de comportement avec mon routeur de la séance 4 est que Flight transmet les paramètres sous forme de texte

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> fonction d'affichage de vue et fonction d' affichage d'erreur 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> un micro-framework est plus léger mais moins complet qu'un framework.

---

## 9. Bilan

- **Une notion maintenant claire** : Composer
- **Une notion encore floue** : PSR-4
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : composer.json, 8
- **Part du travail assistée par l'IA** (estimation en %) : 8%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Erreur lors de l'installation
  2. Requiert wsl --install
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
