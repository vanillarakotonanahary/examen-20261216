<?php

namespace App\Controllers;

use App\Models\Panne;

class PanneController
{
    // Afficher la page
    public function index()
    {
        $tracteurs = Panne::findAllTracteurs();

        $disponibles = [];
        $dateRecherche = '';

        if (isset($_GET['date']) && $_GET['date'] != '') {

            $dateRecherche = $_GET['date'];

            $disponibles = Panne::findAvailable($dateRecherche);
        }

        \Flight::render('pannes', [
            'tracteurs' => $tracteurs,
            'disponibles' => $disponibles,
            'dateRecherche' => $dateRecherche
        ]);
    }

    // Enregistrer une panne
    public function store()
    {
        $id_tracteur = $_POST['id_tracteur'];
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $description = $_POST['description'];

        if ($date_debut > $date_fin) {
            \Flight::halt(400, 'La date de fin doit être supérieure ou égale à la date de début.');
        }

        Panne::insert(
            $id_tracteur,
            $date_debut,
            $date_fin,
            $description
        );

        \Flight::redirect('/pannes');
    }
}