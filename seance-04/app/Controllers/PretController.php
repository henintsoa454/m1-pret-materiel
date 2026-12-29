<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'];

    public function formulaire(): void
    {
        $saisie = array_fill_keys(self::CHAMPS, '');
        $saisie['equipement'] = $this->requete->get('equipement');

        $this->afficherFormulaire($saisie);
    }

    public function enregistrer(): void
    {
        $saisie = [];
        foreach (self::CHAMPS as $champ) {
            $saisie[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($saisie);

        if ($erreurs === []) {
            if (Pret::enregistrer($saisie)) {
                deposer_message('Prêt enregistré');
                $this->rediriger('/equipements/' . (int) $saisie['equipement']);
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt";
        }

        $this->afficherFormulaire($saisie, $erreurs);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);

        if (!$pret) {
            $this->erreur(404, "Ce prêt n'existe pas.");
        }
        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        deposer_message('Retour enregistré');
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    public function enRetard(): void
    {
        $prets = Pret::enRetard();

        $this->vue('retard', [
            'prets' => $prets,
        ], 'Prêts en retard');
    }



    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
        ], "Nouveau prêt d'équipement");
    }
}
