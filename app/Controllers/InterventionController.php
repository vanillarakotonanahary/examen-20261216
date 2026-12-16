<?php

namespace App\Controllers;

use App\Models\Intervention;
use App\Models\Parcelle;
use App\Models\Tracteur;
use App\Models\Chauffeur;
use Flight;

class InterventionController
{
    public function getAllIntervention()
    {
        $model = new Intervention(Flight::db());
    
        $date = Flight::request()->query->date;
    
        if ($date) {
            $interventions = $model->findByDate($date);
        } else {
            $interventions = $model->findAll();
        }
    
        // Récupérer les interventions les plus rentables
        $rentabilite = $model->interventionRentableParJour();
    
        Flight::render('affichageIntervention', [
            'interventions' => $interventions,
            'rentabilite' => $rentabilite,
            'date' => $date
        ]);
    }

    public function form()
    {
        $db = Flight::db();

        $tracteurs = (new Tracteur($db))->findAll();
        $chauffeurs = (new Chauffeur($db))->findAll();
        $parcelles = (new Parcelle($db))->findAll();

        Flight::render('interventionForm', ['tracteurs' => $tracteurs,'chauffeurs' => $chauffeurs,'parcelles' => $parcelles]);
    }

    public function insertIntervention()
    {
        $id_tracteur = $_POST['id_tracteur'];
        $id_chauffeur = $_POST['id_chauffeur'];
        $id_parcelle = $_POST['id_parcelle'];
        $date_heure_debut = $_POST['date_heure_debut'];
        $date_heure_fin = $_POST['date_heure_fin'];
        $recette = $_POST['recette'];
        $gasoil = $_POST['gasoil'];

        Intervention::insert(
            $id_tracteur,
            $id_chauffeur,
            $id_parcelle,
            $date_heure_debut,
            $date_heure_fin,
            $recette,
            $gasoil
        );

        \Flight::redirect('/intervention');
    }

    public function afficherBenefices()
    {
        $model = new Intervention(Flight::db());

        $benefices = $model->beneficeParTracteur();

        Flight::render('beneficeTracteur', [
            'benefices' => $benefices
        ]);
    }

    public function afficherBeneficesParJour()
    {
        $model = new Intervention(Flight::db());

        $benefices = $model->beneficeParJour();

        Flight::render('beneficeJour', [
            'benefices' => $benefices
        ]);
    }

    public function afficherIntervention()
    {
        $model = new Intervention(Flight::db());
    
        $interventions = $model->findByDate($_GET['date'] ?? null);
    
        $rentabilite = $model->interventionRentableParJour();
    
        Flight::render('affichageIntervention', [
            'interventions' => $interventions,
            'rentabilite' => $rentabilite,
            'date' => $_GET['date'] ?? ''
        ]);
    }
}