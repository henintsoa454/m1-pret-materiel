# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU001923 |
| **Nom et prénom** | ANDRIAFENOMANANA Henintsoa |
| **Date** | 26/12/2026 |
| **Durée réelle** | 3h45 |
| **Dépôt public** | https://github.com/henintsoa454/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 28 Décembre 2026 |
| **Système et version de PHP** | Windows, 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☒ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. Accès à la base depuis l'affichage
  2. Pas de structure précis pour les traitementd côté serveur
  3. Execution de traitement depuis l'affichage
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 12:55 | 1 | Fichier `public/index.php` experimentation requête, fichier `src/helpers.php` complété (2 trous), configuration de la connexion | Aucun | Aucun |
| 21:15 | 2 | Fichier `src/routes.php` complété (2 trous), fichier `src/routeur.php` complété (4 trous), modification du fichier 'public/index.php' pour inclure 'src/*' et charger le contenu de 'src/routes.php' | Erreur lors de l'entrée dans la page 'public/index.php' | Suppression constante DB_FILE dans 'src/db.php', implementation fonction erreur() |
| 22:25 | 3 | Migration des pages de la séance 2, fonctions d'aide dans 'src/helpers.php', une action par route dans 'src/actions.php', modification de la page `templates/layout.php` pour l'affichage commune , déplacement de 'css/' et 'js/' dans 'public/', suppression de 'inc/', 'fonctions.php' et 'traitement_formulaire.php', mise à jour de 'init.php' | '/equipements/3' répondait 404 et '/equipements/' n'était pas reconnu | Motif '(id)' remplacé par '(\d+)' dans 'src/routes.php', 'trim' remplacé par 'rtrim' dans 'chemin_courant()', et appel de cette fonction dans 'public/index.php' |
| 22:40 | 4 | Test du routeur et complétion d'un tableau de résultat  | Aucun | Aucun |
| 22:55 | 5 | Test d'accès de fichier depuis la navigateur | Aucun | Aucun |
| 23:30 | 6 | Défi B : Ajout d'un message avant un enregistrement de prêt et un retour avec une session php' | Aucun | Aucun |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : '/equipements' marche dans les deux cas mais '/equipements/' marche uniquement avec rtrim car elle enlève la barre à la fin. 'public' est la racine car 'index.php' est dans ce dossier. 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : '...' décompose le tableau pour le passé dans la fonction. Parce que 404 et 405 ont des causes différents d'inaccessibilité de la page. Pour faire correspondre le type de la valeur à celui attendu par l' action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Il n'y a qu'un seul fichier php directement accessible depuis le navigateur. Maintenant il n'y a plus qu'une page avec le header et footer et on modifie juste la variable de contenu

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Tous fichiers sensibles doivent être placés hors du dossier 'public'

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | 200 |
| `GET /equipements/` | 200 | 200 |
| `GET /equipements/3?q=x` | 200 | 200 |
| `GET /equipements/999` | 404 | 404 |
| `GET /equipements/abc` | 404 | 404 |
| `POST /equipements` | 405 | 405 |
| `GET /prets/3/retour` | 405 | 405 |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 | 409 |
| `GET /index.php` | 404 | 404 |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Possibilité de télécharger 'pret.sqlite'
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404
- **Explication du risque** : les fichiers non web dans le dossier public sont exposés
- **Règle d'architecture retenue** : ne mettre que 'index.php' dans la page public

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

Aucun

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Création de fonction pour déposer et retirer un message de la session dans 'src/helpers.php', rajout de la fonction dans les fonctions action_enregistrer() et action retour() de 'src/actions.php', démarrage d'une session dans 'public/index.php' et ajout d'un div pour l'affichage de l'alert dans 'templates/layout.php'
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est 'public/index.php'. Cela résout le problème d'architecture de la séance 2. 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Parce qu'on l'a spécifié dans la commande de démmarage du serveur.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> '$_SERVER['REQUEST_URI']' contient le texte du navigateur tels qu'elle, on isole le chemin avec la fonction parse_url.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> L'erreur 404 indique que la ressource demandé est introuvable, l'erreur 405 indique que la méthode n'est pas autorisé

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 'ob_start()' initialise le contenu à afficher dans la mémoire tampon, 'ob_get_clean()' la récupère et nettoie la mémoire utilisé.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Fonctions englober dans un seul fichier et actions non réutilisables.

---

## 9. Bilan

- **Une notion maintenant claire** : architecture multi-fichier
- **Une notion encore floue** : mise en tampon
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 3%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Projet pas très bien organiser
  2. Fonctions englober dans un seul fichier
  3. Actions non réutilisables
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
