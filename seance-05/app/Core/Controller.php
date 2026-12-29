<?php
namespace App\Core;

class Controller
{
    protected Request $requete;
    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        extract($donnees, EXTR_SKIP);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        $confirmation = retirer_message();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin), true, 303);
        exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
        exit;
    }
}