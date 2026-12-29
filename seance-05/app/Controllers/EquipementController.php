<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->designation ?? ''));

        afficher('liste', [
            'equipements' => Equipement::tous($recherche),
            'recherche'   => $recherche,
        ], 'Liste des équipements');
    }

    public function detail(string $id): void
    {
        $id = (int)$id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, "Cet équipement n'existe pas.");
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], "Détails de l'équipement");
    }
}
