<?php
namespace App\Models;

use App\Core\Database;
use Throwable;

class Pret
{
    private static int $max_duree_pret = 14;
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];
        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est requis";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Email de l'emprunteur invalide";
        }
        if ($valeurs['equipement'] === '') {
            $erreurs[] = 'Veuillez sélectionner un équipement';
        } elseif (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = "L'équipement n'est pas disponible";
        }
        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Les dates de sortie et de retour sont requises';

        } elseif ($valeurs['date_sortie'] >= $valeurs['date_retour']) {
            $erreurs[] = 'La date de sortie doit être antérieure à la date de retour';
        } elseif (!self::datesDisponibles($valeurs['date_sortie'], $valeurs['date_retour'])) {
            $erreurs[] = 'Les dates de prêt ne sont pas disponibles';
        } elseif ($valeurs['date_retour'] > date('Y-m-d', strtotime($valeurs['date_sortie'] . ' +' . self::$max_duree_pret . ' days'))) {
            $erreurs[] = "La durée maximale de prêt est de " . self::$max_duree_pret . " jours";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connecter();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $stmt->execute(['id' => (int) $valeurs['equipement']]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:equipement, :emprunteur, :email, :date_sortie, :date_retour, :remarques)');
            $stmt->execute([
                'equipement'  => (int) $valeurs['equipement'],
                'emprunteur'  => $valeurs['emprunteur'],
                'email'       => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques'   => $valeurs['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function rendre(int $id): bool
    {
        $pdo = Database::connecter();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id AND date_retour_effective IS NULL');
            $stmt->execute(['jour' => date('Y-m-d'), 'id' => $id]);
            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE etat = 'Prêté' AND id = (SELECT equipement_id FROM prets WHERE id = :id)");
            $stmt->execute(['id' => $id]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function enRetard(): array
    {
         $stmt = Database::connecter()->query(" SELECT prets.*, equipements.reference, equipements.designation
                                                FROM prets
                                                JOIN equipements ON equipements.id = prets.equipement_id
                                                WHERE prets.date_retour_effective IS NULL
                                                AND prets.date_retour_prevue < date('now')
                                                ORDER BY prets.date_retour_prevue"
                                            );
        return $stmt->fetchAll();
    }

    private static function datesDisponibles(string $date_sortie, string $date_retour): bool
    {
        $prets = Database::connecter()->query('SELECT date_sortie, date_retour_prevue FROM prets')->fetchAll();
        foreach ($prets as $pret) {
            if ($date_sortie >= $pret['date_sortie'] && $date_sortie <= $pret['date_retour_prevue']) {
                return false;
            }
            if ($date_retour >= $pret['date_sortie'] && $date_retour <= $pret['date_retour_prevue']) {
                return false;
            }
        }
        return true;
    }
}
