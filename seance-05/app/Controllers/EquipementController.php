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

    public function listeAPI(): void
    {
        $recherche = trim((string) (Flight::request()->query->designation ?? ''));

        Flight::json(Equipement::tous($recherche));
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

    public function detailAPI(string $id): void
    {
        $equipement = ctype_digit($id) ? Equipement::trouver((int) $id) : false;

        if (!$equipement) {
            Flight::json(['erreur' => "Cet équipement n'existe pas."], 404);
            return;
        }

        Flight::json($equipement);
    }
}
