# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU001923 |
| **Nom et prénom** | ANDRIAFENOMANANA Henintsoa |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2h 20min |
| **Dépôt public** | https://github.com/henintsoa454/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 07:50 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | Erreur 503 de la page https://validator.w3.org/ | Recherche d'alternative et correction des erreurs de validation W3C, corrigé en 10 min |
| 08:15 | 2 | Squelette `formulaire.html` complété (4 trous), 3 équipements ajouter à la liste déroulante, validation native testée | aucun | aucun |
| 08:40 | 3 | Habillage des pages liste.html et formulaire.html en bootstrap | aucun | aucun |
| 09:20 | 4 | Pages testées en mode mobile (F12) à 360, 768 et 1280 px, captures rangées dans `captures/` | aucun | aucun |
| 09:40 | 5 | Page `detail.html` : navigation et pied de page repris, carte, pastille, bouton « Emprunter », historique | Pas d'inspiration pour la page | recopie de component existant dans la documentation de Bootstrap |
| 10:05 | 6 | Défi A : `data-bs-theme`, bouton dans la nav, script `switch_theme.js` | La fonction ne se déclanche pas lors du clic du bouton | Correction des id dans le script js et du script dans la page |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il faut séparer 'thead' et 'tbody' parce que leurs utilisation sont différentes: 'thead' pour les en-têtes de colonnes et 'tbody' pour le contenu.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre 'id' et 'name' est que id est un identifiant unique qui sert à différencier un élément d'un autre et name est le nom du champ du formulaire. 'name' servira à PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie en dessous de 992 px. La classe qui commande ce seuil est navbar-expand

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, 2, 3
- **Essai seul avant le prompt** (durée, résultat) : Non fonctionnement de la page de validation W3C
- **Prompt envoyé** : Peux tu vérifier si les pages HTML passent la validation W3C
- **Réponse retenue** (résumé) : Erreur et oublie de certaines balises
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : correction des erreurs et oublies signalés
- **Apprentissage** (une phrase, avec vos mots) :

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|Non application des modifications visuelles liés à Bootstrap|Oublie de la classe avant de mentionner l'élément utiliser|Rajout de l'éléement manquant|Bien vérifier les classes utiliser|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Activation manuelle du thème sombre dans une des pages html, crétion d'un bouton pour changer de thème dans le nav, création d'un fichier js qui change le thème déja déclaré à chaque clic, intégration du script js dans le fichier html, copier coller dans les autres pages
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header: pour faire l'en-tête de la page
> main: pour le contenu principale
> footer: pour le pied de page 
> nav: pour les liens de navigation

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> cette association permet à la page de discerner les couples de label et de champs afin de les ordonnés en conséquant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500 px, l'utilisation de col-md-6 donne à la colonne toute la largeur de l'écran
> à 900 px, col-md-6 donne à la colonne la moitié de la largeur  

**4. Différence entre `container` et `container-fluid`**

> container à une largeur fixe par breakpoint tandis que container-fluid occupe toujours 100% de l'écran peu importe sa taille

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> c'est style.css qui à la priorité car on surdéfinie une propriété existante

**6. Intérêt et coût d'un framework CSS**

> permet une utilisation rapide de component existant mais les conventions doivent être respecter même si c'est un peu compliqué

---

## 7. Bilan

- **Une notion maintenant claire** : Utilisation de bootstrap en général
- **Une notion encore floue** : Certaines classes de bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
