<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
use Flight;

class EtudiantController
{
    public function index(): void
    {
        $model = new EtudiantModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new EtudiantModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }

    public function formulaire(): void
    {
        Flight::render('formulaire');
    } 

    //stockage insert dans bdd
    public function store(): void
    {
        $request = Flight::request();

        $nom = $request->data->nom;
        $prenom = $request->data->prenom;
        $email = $request->data->email;
        $promo = $request->data->promo;

        $model = new EtudiantModel(Flight::db());

        $model->insert($nom, $prenom, $email, $promo);

        Flight::redirect('/');
    }

    public function edit(string $id): void
    {
        $model = new EtudiantModel(Flight::db());

        $etudiant = $model->find((int) $id);

        if ($etudiant === null) {
            Flight::notFound();
            return;
        }

        Flight::render('modif', ['e' => $etudiant]);
    }

    public function update(string $id): void
    {
        $request = Flight::request();
    
        $nom = $request->data->nom;
        $prenom = $request->data->prenom;
        $email = $request->data->email;
        $promo = $request->data->promo;
    
        $model = new EtudiantModel(Flight::db());
    
        $model->update((int) $id, $nom, $prenom, $email, $promo);
    
        Flight::redirect('/etudiant/' . $id);
    }
}
