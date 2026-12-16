<?php

namespace App\Controllers;

use App\Models\Intervention;
use Flight;

class InterventionController
{
    public function getAllIntervention()
    {
        $model = new Intervention(Flight::db());

        $date = Flight::request()->query->date;

        $interventions = [];

        if ($date) {
            $interventions = $model->findByDate($date);
        }

        Flight::render('affichageIntervention', ['interventions' => $interventions,'date' => $date]);
    }
}