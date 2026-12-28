<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {   
        $stmt = null;
        if ($recherche !== '') {
            $stmt = Database::connecter()->prepare("SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference");
            $stmt->execute(['designation' => '%' . $recherche . '%']);
        } else {
            $stmt = Database::connecter()->query('SELECT * FROM equipements ORDER BY reference');
        }
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connecter()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result !== false && $result['etat'] === 'Disponible';
    }

    public static function decompte(): array
    {
        $equipementsParEtat = [
            'Disponible' => 0,
            'Prêté' => 0,
            'En panne' => 0,
        ];

        $stmt = Database::connecter()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        foreach ($stmt->fetchAll() as $ligne) {
            $equipementsParEtat[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $equipementsParEtat;
    }
}