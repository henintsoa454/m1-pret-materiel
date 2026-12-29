<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

use Flight;

class PretController
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'];

    public function formulaire(): void
    {
        $saisie = array_fill_keys(self::CHAMPS, '');
        $saisie['equipement'] = trim((string) (Flight::request()->query->equipement ?? ''));

        $this->afficherFormulaire($saisie);
    }

    public function enregistrer(): void
    {
        $saisie = [];
        foreach (self::CHAMPS as $champ) {
            $saisie[$champ] = trim((string) (Flight::request()->data->$champ ?? ''));
        }

        $erreurs = Pret::valider($saisie);

        if ($erreurs === []) {
            if (Pret::enregistrer($saisie)) {
                deposer_message('Prêt enregistré');
                Flight::redirect('/equipements/' . (int) $saisie['equipement']);
                return;
            }
            $erreurs[] = "Erreur lors de l'enregistrement du prêt";
        }

        $this->afficherFormulaire($saisie, $erreurs);
    }

    public function retour(string $id): void
    {
        $id = (int)$id;
        $pret = Pret::trouver($id);

        if (!$pret) {
            erreur(404, "Ce prêt n'existe pas.");
        }
        if (!Pret::rendre($id)) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        deposer_message('Retour enregistré');
        Flight::redirect('/equipements/' . (int) $pret['equipement_id']);
    }

    public function enRetard(): void
    {
        $prets = Pret::enRetard();

        afficher('retard', [
            'prets' => $prets,
        ], 'Prêts en retard');
    }



    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
        ], "Nouveau prêt d'équipement");
    }
}
