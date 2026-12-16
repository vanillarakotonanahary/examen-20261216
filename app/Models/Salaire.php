<?php

namespace App\Models;

class Salaire
{
    public static function findAll()
    {
        $db = \Flight::db();

        $sql = "SELECT
                    s.*,
                    c.nom_chauffeur,
                    t.nom_tracteur
                FROM salaire_journalier s
                JOIN chauffeur c ON s.id_chauffeur = c.id_chauffeur
                JOIN tracteur t ON s.id_tracteur = t.id_tracteur
                ORDER BY s.date_jour DESC";

        return $db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function findParametres()
    {
        $db = \Flight::db();

        $sql = "SELECT *
                FROM parametre_salaire
                ORDER BY date_effet DESC
                LIMIT 1";

        return $db->query($sql)->fetch(\PDO::FETCH_ASSOC);
    }

    public static function modifierTaux($taux_bas, $taux_haut, $date_effet)
    {
        $db = \Flight::db();

        $sql = "INSERT INTO parametre_salaire
                (taux_bas, taux_haut, date_effet)
                VALUES (?, ?, ?)";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $taux_bas,
            $taux_haut,
            $date_effet
        ]);
    }
}