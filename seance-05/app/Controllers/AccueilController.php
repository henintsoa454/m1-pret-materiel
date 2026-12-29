<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $equipementsParEtat = Equipement::decompte();

        vue('accueil', ['equipementsParEtat' => $equipementsParEtat], 'Tableau de bord');
    }
}