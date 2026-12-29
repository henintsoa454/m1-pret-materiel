<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('designation');

        $this->vue('liste', [
            'equipements' => Equipement::tous($recherche),
            'recherche'   => $recherche,
        ], 'Liste des équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404, "Cet équipement n'existe pas.");
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], "Détails de l'équipement");
    }
}
