<?php

namespace App\Controllers;
use Flight;
use App\Models\Salaire;

class SalaireController
{
    public function index()
    {
        $salaires = Salaire::findAll();
        $parametres = Salaire::findParametres();

        Flight::render('salaires', [
            'salaires' => $salaires,
            'parametres' => $parametres
        ]);
    }

    public function modifier()
    {
        $taux_bas = $_POST['taux_bas'] / 100;
        $taux_haut = $_POST['taux_haut'] / 100;
        $date_effet = $_POST['date_effet'];

        Salaire::modifierTaux(
            $taux_bas,
            $taux_haut,
            $date_effet
        );

        Flight::redirect('/salaires');
    }
}