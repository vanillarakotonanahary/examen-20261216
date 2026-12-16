<?php
use App\Controllers\PanneController;
use App\Controllers\InterventionController;

Flight::route('GET /', function() {
    Flight::redirect('/intervention');
});

$panneController = new PanneController();

Flight::route('GET /pannes', [$panneController, 'index']);
Flight::route('POST /pannes', [$panneController, 'store']);

Flight::route('GET /form', [InterventionController::class, 'form']);
Flight::route('GET /intervention', [InterventionController::class, 'getAllIntervention']);
Flight::route('POST /intervention/ajouter', [$panneController, 'insertIntervention']);
