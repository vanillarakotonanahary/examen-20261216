<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class Intervention
{
    public function __construct(private PDO $db) {}

    public function findByDate(string $date): array
    {
        $sql = "SELECT t.nom_tracteur, c.nom_chauffeur, SUM(p.surface_hectares) AS total_hectares, SUM(i.recette) AS recette_totale, SUM(i.gasoil) AS gasoil_total FROM intervention i
                JOIN tracteur t ON i.id_tracteur = t.id_tracteur
                JOIN chauffeur c ON i.id_chauffeur = c.id_chauffeur
                JOIN parcelle p ON i.id_parcelle = p.id_parcelle

                WHERE DATE(i.date_heure_debut) = :date

                GROUP BY t.id_tracteur, c.id_chauffeur";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['date' => $date]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAll(): array
    {
        return $this->db->query("
            SELECT
                t.nom_tracteur,
                c.nom_chauffeur,
                SUM(p.surface_hectares) AS total_hectares,
                SUM(i.recette) AS recette_totale,
                SUM(i.gasoil) AS gasoil_total
            FROM intervention i
            JOIN tracteur t ON i.id_tracteur = t.id_tracteur
            JOIN chauffeur c ON i.id_chauffeur = c.id_chauffeur
            JOIN parcelle p ON i.id_parcelle = p.id_parcelle
            GROUP BY t.id_tracteur, c.id_chauffeur
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function insert($id_tracteur, $id_chauffeur, $id_parcelle, $date_heure_debut, $date_heure_fin, $recette, $gasoil)
    {
        $db = \Flight::db();

        $sql = "INSERT INTO intervention (id_tracteur, id_chauffeur, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $id_tracteur,
            $id_chauffeur,
            $id_parcelle,
            $date_heure_debut,
            $date_heure_fin,
            $recette,
            $gasoil
        ]);
    }

    public function beneficeParTracteur(): array
    {
        $sql = "SELECT t.nom_tracteur, SUM(i.recette) AS recette_totale, SUM(i.gasoil) AS gasoil_total, SUM(i.recette) - SUM(i.gasoil) AS benefice
            FROM intervention i
            JOIN tracteur t ON i.id_tracteur = t.id_tracteur
            GROUP BY t.id_tracteur, t.nom_tracteur";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function beneficeParJour(): array
    {
        $sql = "SELECT DATE(date_heure_debut) AS jour, SUM(recette) AS recette_totale, SUM(gasoil) AS gasoil_total, SUM(recette) - SUM(gasoil) AS benefice
            FROM intervention
            GROUP BY DATE(date_heure_debut)
            ORDER BY jour";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function interventionRentableParJour(): array
    {
        $sql = "SELECT
                    DATE(i.date_heure_debut) AS date_jour,
                    p.nom_parcelle,
                    t.nom_tracteur,
                    c.nom_chauffeur,
                    i.recette,
                    i.gasoil,
                    (i.recette - i.gasoil) AS benefice
                FROM intervention i
                JOIN parcelle p ON i.id_parcelle = p.id_parcelle
                JOIN tracteur t ON i.id_tracteur = t.id_tracteur
                JOIN chauffeur c ON i.id_chauffeur = c.id_chauffeur
                WHERE (DATE(i.date_heure_debut), (i.recette - i.gasoil)) IN (
                    SELECT
                        DATE(date_heure_debut),
                        MAX(recette - gasoil)
                    FROM intervention
                    GROUP BY DATE(date_heure_debut)
                )
                ORDER BY date_jour";
    
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

