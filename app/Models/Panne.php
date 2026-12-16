<?php

namespace App\Models;

class Panne
{
    // Récupérer tous les tracteurs
    public static function findAllTracteurs()
    {
        $db = \Flight::db();

        $sql = "SELECT * FROM tracteur ORDER BY nom_tracteur";

        return $db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Enregistrer une panne
    public static function insert($id_tracteur, $date_debut, $date_fin, $description)
    {
        $db = \Flight::db();

        $sql = "INSERT INTO panne
                (id_tracteur, date_debut, date_fin, description)
                VALUES (?, ?, ?, ?)";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $id_tracteur,
            $date_debut,
            $date_fin,
            $description
        ]);
    }

    // Rechercher les tracteurs disponibles à une date
    public static function findAvailable($date)
    {
        $db = \Flight::db();

        $sql = "SELECT *
                FROM tracteur t
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM panne p
                    WHERE p.id_tracteur = t.id_tracteur
                    AND date(?) BETWEEN date(p.date_debut)
                    AND date(p.date_fin)
                )
                ORDER BY t.nom_tracteur";

        $stmt = $db->prepare($sql);
        $stmt->execute([$date]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}