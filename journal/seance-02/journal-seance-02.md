# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU001923 |
| **Nom et prénom** | ANDRIAFENOMANANA Henintsoa |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h15 |
| **Dépôt public** | https://github.com/henintsoa454/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 25 Décembre 2026  |
| **Système et version de PHP** | Windows, 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:55 | 1 | Fichier `schema.sql` complété (5 trous), fichier `inc/db.php` complété (3 trous), execution de la commande d'initialisation et de vérification de status git | Aucun | Aucun |
| 20:08 | 2 | Modification du fichier 'liste.php' pour l'utilisation de php lors de la boucle d'affichage de donnée | Aucun | Aucun |
| 20:30 | 3 | Modification du fichier 'formulaire.php' pour l'utilisation de php lors de la boucle d'affichage de donnée avec vérification des états des équipements listés, reprise de donnée en post depuis l'url | Aucun | Aucun |
| 22:02 | 3 | Création des fichiers 'traitement_formulaire.php' et 'fonctions.php' pour la vérification côté serveur et l' éxecution de la requête d'insertion et la reprise des anciennes valeurs avec les erreurs dans le formulaire. Modification du fichier 'formulaire.php' pour intégrer les fonctionnalités en plus| Aucun | Aucun |
| 10:13 | 4 | Modification de la page 'detail.php' pour accueillir les données et la reprise de valeur par GET | Aucun | Aucun |
| 10:45 | 5 | Création des fichiers 'inc/header.php' et 'inc/footer.php'. Modification des pages 'detail.php', 'formulaire.php', 'liste.php' pour y inclure les fichiers de header et footer | Disfonctionnement de la fonctionnalité de changement de thème | Modification du chemin du script dans 'inc/footer.php' |
| 19:54 | 6 | Mise en pratique des tests d'injection sql et de la faille xss | Aucun | Aucun |
| 20:17 | 7 | Défi D : Ajout des composants et logique pour afficher le nombre d'equipement par état dans 'index.php' | Aucun | Aucun |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence de comportement entre la première et la deuxième execution est qu'à la deuxième execution, les tables existantes sont supprimées avant d'être recréées. 'PDO::ERRMODE_EXCEPTION' permet de lancer une exception en cas d'erreur de la base de données. Le fichier .sqlite n'est pas versionné parce qu'on a déclaré dans le fichier .gitignore les fichiers ayant une extension .sqlite dans le repértoire ./data

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a pas de différence majeur entre `<?= ... ?>` et `<?php echo ... ?>`, l'un est plus souvent utiliser dans l'html et l'autrre dans les fonctions. Il y a `(int)` devant `$eq['id']` car la valeur retourné pour la requête est une chaine de caractère alors on le cast en un entier pour égaler le type recquis

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : L'actualisation après un enregistrement actualise la page de liste. Sans la redirection, le navigateur demanderait une confirmation de renvoie de la requête

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Entre mes pages il y a eu 39 lignes identiques avant la farctorisation. La différence entre 'include' et 'require' est que include renvoie un warning quand il y a une erreur mais la page s'affiche quand même, require suspend l'affichage de la page et affiche l'erreur. Le partage de variable entre fichiers est fragile parce que certains fichiers peuvent dépendre d'une variable déclarée ailleurs.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non ce n'est pas suffisant pour protéger une application. Non ce n'est pas interchangeable car ils protègent des contextes différents

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | required ne permet pas de continuer  l'opération, si on les enlève retour sur la apge de formulaire avec un erreur | Oui |
| E-mail invalide | retour sur la page de formulaire avec l'erreur stipulant que le email est invalide | Oui |
| Retour antérieur à la sortie | retour sur la page de formulaire avec l'erreur soulignant l'erreur des dates | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Enregistrement du prêt, redirection et changement de l'état de l'équipement | Oui |
| Actualisation (F5) après enregistrement | | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Retour sur la page de formulaire avec un erreur | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  if ($recherche) {
                                                                  $equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $recherche . "%' ORDER BY reference")->fetchAll();
                                                              } else {
                                                                  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
                                                              }
- **Recherche normale** (valeur saisie et résultat) : 'Or' --> 'Ordinateur portable'
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation LIKE "%' OR '1'='1%" ORDER BY reference, la liste complète, la condition insérer dans la requête fait que toutes les lignes soient récupérer 
- **Correction appliquée** (copiez la ligne de code) :  if ($recherche) {
                                                            $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference");
                                                            $stmt->execute(['designation' => '%' . $recherche . '%']);
                                                            $equipements = $stmt->fetchAll();
                                                        } else {
                                                            $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
                                                        }
- **Résultat après correction** : Aucun résultat

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $pret['emprunteur'] ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?? e($pret['date_retour_effective']) ?>
- **Valeur enregistrée** : 
- **Comportement observé dans la page** : une alerte avec le message xss est apparue
- **Explication** : la valeur insérée est un script javascript qui s'est executé lors de l'affichage de la page
- **Correction appliquée et résultat** : <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?? e($pret['date_retour_effective']) ?> --> <script>alert('XSS')</script> · 2026-12-28 → 2026-12-30


---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Aucun usage

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Initialisation de la page index.php, déclarer une bibliothèque avec les états comme clé, executer une requete avec count et group by puis boucler par états et insérer dans la bibliothèque, modifier le composant d'affichage de résultat. 
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> La différence entre GET et POST est que GET transmet les données via l'url. J'utilise POST pour la création d'un prêt et GET pour la barre de recherche par désignation

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour éviter les failles d'injection sql.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars traduit un charactère spécial en html. Elle permet d'éviter les failles xss

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter le renvoie de la requête lors de l'actualisation de la page

**5. Différence entre `include` et `require`**

> include renvoie un warning si il y a une erreur qui permet à la page de toujours fonctionner mais require renvoie une erreur qui arrête le script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Accès à la base depuis l'affichage, difficilement maintenable

---

## 9. Bilan

- **Une notion maintenant claire** : POST et GET
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 2%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Accès à la base depuis l'affichage
  2. Pas de structure précis pour les traitementd côté serveur
  3. Execution de traitement depuis l'affichage
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
