<?php
use App\Controllers\PanneController;

$panneController = new PanneController();

Flight::route('GET /pannes', [$panneController, 'index']);
Flight::route('POST /pannes', [$panneController, 'store']);
