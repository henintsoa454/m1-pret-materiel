# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU001923 |
| **Nom et prénom** | ANDRIAFENOMANANA Henintsoa |
| **Date** | 28/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/henintsoa454/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 28 Décembre 2026 |
| **Système et version de PHP** | Windows, 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
> Projet pas très bien organiser
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:30 | 1 | Fichier `app/Core/Database.php` complété (2 trous), fichier `app/Models/Equipement.php` complété (2 trous), rajout des fonctions trouver(int $id), tous(string $recherche = ''), disponibles(), estDisponible(int $id), decompte() | Erreur dans le fichier 'app/Models/Equipement.php' | Modification du nom de la fonction de connexion |
| 20:18 | 2 | Fichier 'app/autoload.php` complété (2 trous), fichier `public/index.php` modifié et complété (1 trou), écriture et test du script d'essai | Erreur lors de l'initialisation de la base de données | Adaptation du fichier 'init.php' avec la structure actuelle du projet |
| 23:00 | 3 |Rajout de fonction dans `Request`, `Controller` et `Router`,rajout du modèle `app/Models/Pret.php`,rajout de contrôleurs dans `AccueilController`, `EquipementController` et `PretController`, passage de `config/routes.php` au format `[Classe::class, 'méthode']`, nettoyage de `app/helpers.php`, suppression de `src/` et `templates/` | Erreur `Object of class App\Core\Request could not be converted to string` dans `app/Core/Controller.php`, puis vues introuvables | `$this->$requete` remplacé par `$this->requete` dans le constructeur, ajout du `/` manquant devant `app/Views/` dans `vue()` |
| 04:51 | 4 | Ajout d'une fonction pour la vérification des fonctions des models et test sur 7 fonctions de models | Warning lors de l'execution de 'tests/modeles.php' | Modification du fichier 'config/config.php' | 
| 05:05 | 5 | Ajout d'une règle concernant la durée des prêts d'équipements dans 'app/Model/Pret.php' | Aucun | Aucun |
| 05:30 | 6 | Défi B : Ajout d'une page pour lister les prêts en retard | Référence et désignation vides dans la page | Jointure avec la table equipements dans Pret::enRetard() |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : 'static' signifie que la méthode ne peut être appelé qu'avec la classe la contenant. La connexion est conservé dans une variable statique parce que sa valeur est fixe. La différence entre 'self::' et '$this->' est que 'self::' est pour la classe en elle même alors que '$this->' c'est pour une instance de l'objet.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : La fonction du rechargeur est utilisé pour une nouvelle classe que PHP ne connait pas encore. Quand le noom du fichier ne correspond pas, il y a une erreur car le chemin est construit à partir du nom de la classe.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : 'erreur()' est publique car elle est utilisé en dehors de la classe. On gagne un code mieux maintenable. 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : On ne peut pas tester ce qui dépend du navigateur car il faut démarrer le serveur pour ça.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier à modifier, app/Models/Pret.php/ . Comparé à la séance 2, il y a un écart d'effort assez proche mais celui ci est mieux ordonné.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 12 écrites, 12 réussies, code de sortie 0 | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne affichée | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Aucune ligne affichée | Oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Aucune ligne, mais ce motif ne peut rien trouver (`$` signifie « fin de ligne »). Relancé avec `'\$_GET\|\$_POST'` entre apostrophes : aucune ligne non plus | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Mêmes codes qu'en séance 3 : 200, 404, 405, 409 et 303. Les redirections utilisent 303 au lieu de 302 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : une variable pour mettre la durée maximum dans Pret.php et rajout de la vérification dans la fonction valider()
- **Même modification dans la séance 2 : fichiers concernés** : rajouter la logique dans traitement_formulaire.php 
- **Conclusion sur la séparation des responsabilités** : c'est mieux ordonner dans un model

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Rajout de la fonction de récupération de donnée dans Pret.php, implementation du controller dans PretController.php, rajout de la route dans routes.php, création du gabari retard.php
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modèle sert à simplifier l'accès des tableaux de la base de donnée. Vue sert à l'affichage de donnée. Contrôleur sert au traitement des données avant l'affichage.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Parce que c'est plus rapide, un script peux directement vérifier plusieurs fonction.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> La méthode 'static' est appelé avec la classe et la méthode d'instance avec un objet de même instance que la classe. $pret = Pret::trouver($id); et $controleur->erreur(404, 'Page introuvable.');

**6. Deux limites de ce MVC fait maison**

> la sécurité de l'application peut laisser à désirer et la réecriture de certaines fonctionnalités plus simple d'utilisation dans d'autre MVC

---

## 9. Bilan

- **Une notion maintenant claire** : MVC
- **Une notion encore floue** : règle de dépendance entre couche
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Request.php
  2. Creation de base
  3. Les tests de fonction des models
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
