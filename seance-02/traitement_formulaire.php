<?php
include 'fonctions.php';
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$emprunteur = $_POST['emprunteur'] ?? '';
$email = $_POST['email'] ?? '';
$equipement = $_POST['equipement'] ?? '';
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';
$remarques = $_POST['remarques'] ?? '';

$erreurs = [];

if ($emprunteur === '') {
    $erreurs[] = "Le nom de l'emprunteur est requis";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "Email de l'emprunteur invalide";
}
if ($equipement === '') {
    $erreurs[] = "Veuillez sélectionner un équipement";
} elseif (!checkEquipementDisponibility($pdo, (int)$equipement)) {
    $erreurs[] = "L'équipement n'est pas disponible";
}
if ($date_sortie === '' || $date_retour === '') {
    $erreurs[] = "Les dates de sortie et de retour sont requises";
} elseif ($date_sortie >= $date_retour) {
    $erreurs[] = "La date de sortie doit être antérieure à la date de retour";
} elseif (!dateAvalaible($pdo, $date_sortie, $date_retour)) {
    $erreurs[] = "Les dates de prêt ne sont pas disponibles";
}

$old = [
    'emprunteur'  => $emprunteur,
    'email'       => $email,
    'equipement'  => $equipement,
    'date_sortie' => $date_sortie,
    'date_retour' => $date_retour,
    'remarques'   => $remarques,
];

if (!empty($erreurs)) {
    require __DIR__ . '/formulaire.php';
    exit();
}

if (insertPret($pdo, $emprunteur, $email, (int)$equipement, $date_sortie, $date_retour, $remarques)) {
    header('Location: detail.php?id=' . $equipement);
    exit();
}

$erreurs[] = "Erreur lors de l'enregistrement du prêt";
require __DIR__ . '/formulaire.php';
?>