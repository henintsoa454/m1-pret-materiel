<?php
function action_accueil(): void
{
    $equipementsParEtat = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];

    $stmt = connecter()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
    foreach ($stmt->fetchAll() as $ligne) {
        $equipementsParEtat[$ligne['etat']] = (int) $ligne['nombre'];
    }

    vue('accueil', ['equipementsParEtat' => $equipementsParEtat], 'Tableau de bord');
}

function action_liste(): void
{
    $recherche = champ($_GET, 'designation');

    if ($recherche !== '') {
        $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference');
        $stmt->execute(['designation' => '%' . $recherche . '%']);
    } else {
        $stmt = connecter()->query('SELECT * FROM equipements ORDER BY reference');
    }

    vue('liste', ['equipements' => $stmt->fetchAll(), 'recherche' => $recherche], 'Liste des équipements');
}

function action_detail(int $id): void
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, "Cet équipement n'existe pas.");
    }

    $stmt = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $stmt->execute(['id' => $id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $stmt->fetchAll()], "Détails de l'équipement");
}

function action_formulaire(): void
{
    afficher_formulaire(['equipement' => champ($_GET, 'equipement')]);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $saisie = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $nom) {
        $saisie[$nom] = champ($_POST, $nom);
    }
    $equipement = (int) $saisie['equipement'];

    $erreurs = valider_pret($pdo, $saisie);

    if ($erreurs === []) {
        if (insertPret($pdo, $saisie['emprunteur'], $saisie['email'], $equipement, $saisie['date_sortie'], $saisie['date_retour'], $saisie['remarques'])) {
            deposer_message('Prêt enregistré');
            rediriger('/equipements/' . $equipement);
        }
        $erreurs[] = "Erreur lors de l'enregistrement du prêt";
    }

    afficher_formulaire($saisie, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, "Ce prêt n'existe pas.");
    }
    if (!enregistrer_retour($pdo, $id, (int) $pret['equipement_id'])) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    deposer_message('Retour enregistré');
    rediriger('/equipements/' . $pret['equipement_id']);
}