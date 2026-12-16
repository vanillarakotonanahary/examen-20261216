<?php
use App\Controllers\PanneController;
use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

Flight::route('GET /', function() {
    Flight::redirect('/intervention');
});

$panneController = new PanneController();
Flight::route('GET /pannes', [$panneController, 'index']);
Flight::route('POST /pannes', [$panneController, 'store']);

Flight::route('GET /form', [InterventionController::class, 'form']);
Flight::route('GET /intervention', [InterventionController::class, 'getAllIntervention']);

$interventionController = new InterventionController();
Flight::route('POST /intervention/ajouter', [$interventionController, 'insertIntervention']);

$salaireController = new SalaireController();
Flight::route('GET /salaires', [$salaireController, 'index']);
Flight::route('POST /salaires/modifier', [$salaireController, 'modifier']);

Flight::route('GET /benefices', [$interventionController, 'afficherBenefices']);
Flight::route('GET /benefices/jour', [$interventionController, 'afficherBeneficesParJour']);
Flight::route('GET /rentabilite', [$interventionController, 'afficherInterventionRentableParJour']);