<?php

function checkEquipementDisponibility(PDO $pdo, int $equipement):bool {
    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = :equipement');
    $stmt->execute(['equipement' => $equipement]);

    return $stmt->fetchColumn() === 'Disponible';
}

function dateAvalaible(PDO $pdo, string $date_sortie, string $date_retour):bool {
    $stmt = $pdo->prepare('SELECT date_sortie, date_retour_prevue FROM prets');
    $stmt->execute();
    $dates = $stmt->fetchAll();
    foreach($dates as $date) {
        if($date_sortie >= $date['date_sortie'] && $date_sortie <= $date['date_retour_prevue']) {
            return false;
        }
        if($date_retour >= $date['date_sortie'] && $date_retour <= $date['date_retour_prevue']) {
            return false;
        }
    }
    return true;
}

function updateEquipementToPret(PDO $pdo, int $equipement):bool {
    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :equipement");
    return $stmt->execute(['equipement' => $equipement]);
}

function insertPret(PDO $pdo,
 string $emprunteur, string $email, int $equipement, string $date_sortie, string $date_retour, string $remarques):bool {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES (:emprunteur, :email, :equipement, :date_sortie, :date_retour, NULL, :remarques)');
        $stmt->execute([
            'emprunteur' => $emprunteur,
            'email' => $email,
            'equipement' => $equipement,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :equipement AND etat = 'Disponible'");
        $stmt->execute(['equipement' => $equipement]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

?>