<?php

define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connecter()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
    if (!$condition) {
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() sans recherche');
verifier(count(Equipement::tous("Ordinateur portable")) === 1, 'tous() avec recherche');
verifier(Equipement::trouver(1) !== false, 'trouver() identifiant existant');
verifier(Equipement::trouver(10) === false, 'trouver() identifiant inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles()');

$valide = [
    'emprunteur'  => 'Test',
    'email'       => 'test@example.com',
    'equipement'  => '3',
    'date_sortie' => '2027-02-01',
    'date_retour' => '2027-02-05',
    'remarques'   => '',
];

verifier(Pret::valider($valide) === [], 'valider() cas valide');
verifier(Pret::valider(['email' => 'invalide'] + $valide) === ["Email de l'emprunteur invalide"], 'valider() e-mail invalide');
verifier(Pret::valider(['equipement' => '2'] + $valide) === ["L'équipement n'est pas disponible"], 'valider() équipement déjà prêté');

verifier(Pret::enregistrer($valide), 'enregistrer() renvoie true');
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer() passe l'équipement à Prêté");

$pret = Pret::deEquipement(3)[0];
verifier(Pret::rendre($pret['id']), 'rendre() renvoie true');
verifier(Equipement::trouver(3)['etat'] === 'Disponible', "rendre() repasse l'équipement à Disponible");

Database::fermer();
unlink(DB_FILE);
exit($echecs === 0 ? 0 : 1);