<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $equipementsParEtat = Equipement::decompte();

        $this->vue('accueil', ['equipementsParEtat' => $equipementsParEtat], 'Tableau de bord');
    }
}