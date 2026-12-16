<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// Suppression des anciennes tables
$pdo->exec('DROP TABLE IF EXISTS salaire_journalier');
$pdo->exec('DROP TABLE IF EXISTS parametre_salaire');
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');

// 1. TABLE TRACTEUR
$pdo->exec('CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_tracteur TEXT NOT NULL,
    recette_minimum REAL NOT NULL
)');

// 2. TABLE CHAUFFEUR
$pdo->exec('CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_chauffeur TEXT NOT NULL
)');

// 3. TABLE PARCELLE
$pdo->exec('CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_parcelle TEXT NOT NULL,
    surface_hectares REAL NOT NULL
)');

// 4. TABLE INTERVENTION
$pdo->exec('CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    id_chauffeur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette REAL NOT NULL,
    gasoil REAL NOT NULL,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur),
    FOREIGN KEY (id_parcelle) REFERENCES parcelle(id_parcelle),
    CHECK (datetime(date_heure_fin) > datetime(date_heure_debut)),
    CHECK (date(date_heure_debut) = date(date_heure_fin))
)');

// 5. TABLE PANNE
$pdo->exec('CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    description TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
)');

// 6. TABLE PARAMETRE SALAIRE
$pdo->exec('CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_effet TEXT NOT NULL
)');

// 7. TABLE SALAIRE JOURNALIER
$pdo->exec('CREATE TABLE salaire_journalier (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    date_jour TEXT NOT NULL,
    recette_journaliere REAL NOT NULL,
    recette_minimum REAL NOT NULL,
    taux_applique REAL NOT NULL,
    montant_salaire REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
)');

// DONNEES TRACTEURS
$st = $pdo->prepare('INSERT INTO tracteur (nom_tracteur, recette_minimum) VALUES (?, ?)');
foreach ([
    ['Tracteur T1', 100000],
    ['Tracteur T2', 120000],
    ['Tracteur T3', 90000],
] as $row) {
    $st->execute($row);
}

// DONNEES CHAUFFEURS
$st = $pdo->prepare('INSERT INTO chauffeur (nom_chauffeur) VALUES (?)');
foreach ([
    ['Jean'],
    ['Paul'],
    ['Marie'],
] as $row) {
    $st->execute($row);
}

// DONNEES PARCELLES
$st = $pdo->prepare('INSERT INTO parcelle (nom_parcelle, surface_hectares) VALUES (?, ?)');
foreach ([
    ['Parcelle Antanety', 2.5],
    ['Parcelle Vinaninkarena', 3.0],
    ['Parcelle Ambohimena', 1.8],
    ['Parcelle Andranomanelatra', 4.2],
    ['Parcelle Betafo', 2.0],
] as $row) {
    $st->execute($row);
}

// DONNEES INTERVENTIONS
$st = $pdo->prepare('INSERT INTO intervention
(id_tracteur, id_chauffeur, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil)
VALUES (?, ?, ?, ?, ?, ?, ?)');

foreach ([
    // 15 decembre 2026
    [1, 1, 1, '2026-12-15 07:00:00', '2026-12-15 09:00:00', 80000, 18000],
    [1, 1, 2, '2026-12-15 09:30:00', '2026-12-15 12:00:00', 70000, 15000],
    [2, 2, 3, '2026-12-15 07:30:00', '2026-12-15 10:00:00', 65000, 14000],
    [2, 2, 4, '2026-12-15 10:30:00', '2026-12-15 13:00:00', 75000, 17000],
    [3, 3, 5, '2026-12-15 08:00:00', '2026-12-15 11:00:00', 95000, 22000],

    // 16 decembre 2026
    [1, 2, 1, '2026-12-16 07:00:00', '2026-12-16 09:00:00', 90000, 20000],
    [1, 2, 3, '2026-12-16 09:30:00', '2026-12-16 12:00:00', 60000, 13000],
    [2, 3, 2, '2026-12-16 07:00:00', '2026-12-16 10:00:00', 85000, 19000],
    [2, 3, 5, '2026-12-16 10:30:00', '2026-12-16 12:30:00', 50000, 12000],
    [3, 1, 4, '2026-12-16 08:00:00', '2026-12-16 11:00:00', 110000, 25000],

    // 17 decembre 2026
    [1, 3, 5, '2026-12-17 07:00:00', '2026-12-17 10:00:00', 120000, 26000],
    [2, 1, 1, '2026-12-17 07:30:00', '2026-12-17 10:30:00', 100000, 23000],
] as $row) {
    $st->execute($row);
}

// DONNEE PANNE
$st = $pdo->prepare('INSERT INTO panne (id_tracteur, date_debut, date_fin, description) VALUES (?, ?, ?, ?)');
$st->execute([3, '2026-12-18', '2026-12-19', 'Panne mecanique']);

// PARAMETRES INITIAUX DU SALAIRE
$st = $pdo->prepare('INSERT INTO parametre_salaire (taux_bas, taux_haut, date_effet) VALUES (?, ?, ?)');
$st->execute([0.06, 0.20, '2026-12-01']);

echo "Base créée : database/app.sqlite\n";
