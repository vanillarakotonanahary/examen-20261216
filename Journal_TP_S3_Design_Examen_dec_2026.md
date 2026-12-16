# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) | |
| Lien du dépôt Git | https://github.com/vanillarakotonanahary/examen-20261216 |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Heure de début du TP | 9h |
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| ANDRIANKIRIJA Zo Noariantsoa | ETU004705| zonoariantsoa@gmail.com  | ETU004705 |
| RAKOTONANAHARY Herinirina Vanilla | ETU004655 | vanillarakotonanahary@gmail.com | vanillarakotonanahary |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données |E2 | 9:00 |9:30 | oui|
| 2. Requêtes SQL : activité et bénéfices | E1| 9:35 | | |
| 3. Pannes et disponibilité | E2 | 9:35 | 10:30 | oui |
| 4. Salaire et pourcentages modifiables |E2 | 11:00 | 11:58 |oui |
| 5. Application web (3 pages) | | | | |
| Bonus : interventions les plus rentables |E2 | 14:40|15:13 |oui |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| | | | |
| | | | |
| | | | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
|tracteur | Enregistrer les tracteurs de la coopérative.|id_tracteur (PK), nom_tracteur, recette_minimum |
|chauffeur |Enregistrer les chauffeurs. |id_chauffeur (PK), nom_chauffeur|
|parcelle |Enregistrer les parcelles des clients et leur surface. |id_parcelle (PK), nom_parcelle, surface_hectares |
|intervention | Enregistrer les travaux effectués sur les parcelles.| id_intervention (PK), id_tracteur (FK), id_chauffeur (FK), id_parcelle (FK), date_heure_debut, date_heure_fin, recette, gasoil|
|panne | Enregistrer les périodes d'indisponibilité des tracteurs.|id_panne (PK), id_tracteur (FK), date_debut, date_fin, description|
|parametre_salaire |Conserver les pourcentages de calcul du salaire et leur date d'effet. | id_parametre (PK), taux_bas, taux_haut, date_effet|
|salaire_journalier| Conserver les salaires calculés afin de garder leur historique.|id_salaire (PK), id_chauffeur (FK), id_tracteur (FK), date_jour, recette_journaliere, recette_minimum, taux_applique, montant_salaire |
### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```
TRACTEUR (
    id_tracteur PK,
    nom_tracteur,
    recette_minimum
)

CHAUFFEUR (
    id_chauffeur PK,
    nom_chauffeur
)

PARCELLE (
    id_parcelle PK,
    nom_parcelle,
    surface_hectares
)

INTERVENTION (
    id_intervention PK,
    id_tracteur FK,
    id_chauffeur FK,
    id_parcelle FK,
    date_heure_debut,
    date_heure_fin,
    recette,
    gasoil
)

PANNE (
    id_panne PK,
    id_tracteur FK,
    date_debut,
    date_fin,
    description
)

PARAMETRE_SALAIRE (
    id_parametre PK,
    taux_bas,
    taux_haut,
    date_effet
)

SALAIRE_JOURNALIER (
    id_salaire PK,
    id_chauffeur FK,
    id_tracteur FK,
    date_jour,
    recette_journaliere,
    recette_minimum,
    taux_applique,
    montant_salaire
)

```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : dans la table intervention
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : Les pannes sont enregistrées dans la table panne, avec une date de début et une date de fin. Chaque panne est associée à un tracteur grâce à la clé étrangère id_tracteur. Un tracteur est considéré comme indisponible pendant toute cette période.
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : dans la table tracteur
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : dans parametre_salaire

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_tracteur TEXT NOT NULL,
    recette_minimum REAL NOT NULL
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_chauffeur TEXT NOT NULL
);

CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_parcelle TEXT NOT NULL,
    surface_hectares REAL NOT NULL
);

CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    id_chauffeur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette REAL NOT NULL,
    gasoil REAL NOT NULL,

    FOREIGN KEY (id_tracteur)
        REFERENCES tracteur(id_tracteur),

    FOREIGN KEY (id_chauffeur)
        REFERENCES chauffeur(id_chauffeur),

    FOREIGN KEY (id_parcelle)
        REFERENCES parcelle(id_parcelle),

    CHECK (date_heure_fin > date_heure_debut)
);

CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    description TEXT,

    FOREIGN KEY (id_tracteur)
        REFERENCES tracteur(id_tracteur),

    CHECK (date_fin >= date_debut)
);

CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_effet TEXT NOT NULL
);

CREATE TABLE salaire_journalier (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    date_jour TEXT NOT NULL,
    recette_journaliere REAL NOT NULL,
    recette_minimum REAL NOT NULL,
    taux_applique REAL NOT NULL,
    montant_salaire REAL NOT NULL,

    FOREIGN KEY (id_chauffeur)
        REFERENCES chauffeur(id_chauffeur),

    FOREIGN KEY (id_tracteur)
        REFERENCES tracteur(id_tracteur)
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.
Nombre de tracteurs : 3

Nombre de chauffeurs : 3

Nombre de parcelles : 5

Nombre d'interventions : 12

Nombre de jours couverts : 3 jours (15, 16 et 17 décembre 2026)

Nombre de périodes de panne initiales : 1

Pourcentages de salaire initiaux : 6 % et 20 %
---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql

```

Résultat obtenu (copie du tableau ou capture) :

```text

```

Difficultés rencontrées :

### Demande 2 – Total du bénéfice par tracteur

```sql

```

Résultat obtenu :

```text

```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql

```

Résultat obtenu :

```text

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
|2026-12-10| Tracteur T2 - Tracteur T3 |Tracteur T2 - Tracteur T3 | oui|
|2026-12-17|Tracteur T1 - Tracteur T2 - Tracteur T3| Tracteur T1 - Tracteur T2 - Tracteur T3| oui |
| | | | |

```sql
$sql = "SELECT *
                FROM tracteur t
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM panne p
                    WHERE p.id_tracteur = t.id_tracteur
                    AND date(?) BETWEEN date(p.date_debut)
                    AND date(p.date_fin)
                )
                ORDER BY t.nom_tracteur";
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
CASE
    WHEN recette_journaliere >= recette_minimum
    THEN 0.20
    ELSE 0.06
END AS taux_applique
```

Résultat obtenu :

```text
Jean	15/12/2026	T1	150 000 Ar	20 %	30 000 Ar
Paul	15/12/2026	T2	140 000 Ar	20 %	28 000 Ar
Marie	15/12/2026	T3	95 000 Ar	  20 %	19 000 Ar
Jean	16/12/2026	T3	110 000 Ar	20 %	22 000 Ar
Paul	16/12/2026	T1	150 000 Ar	20 %	30 000 Ar
Marie	16/12/2026	T2	135 000 Ar	20 %	27 000 Ar
Jean	17/12/2026	T2	100 000 Ar	6 %	  6 000 Ar
Marie	17/12/2026	T1	120 000 Ar	20 %	24 000 Ar
```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) : 
On doit conserver l'historique des pourcentages dans une table parametre_salaire, avec une date d'effet.
Lorsqu'un nouveau pourcentage est défini, une nouvelle ligne est ajoutée sans supprimer les anciennes.

Chaque salaire enregistré conserve également le taux appliqué et son montant. Ainsi, les modifications futures ne changent pas les anciens salaires.

Schéma de la table des pourcentages :

```sql
CREATE TABLE parametre_salaire (
    id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_effet DATE NOT NULL
);


```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
|Jean|15/12/2026 | 30 000 Ar| 30 000 Ar| oui |
|Paul |15/12/2026 |28 000 Ar | 28 000 Ar | oui|
|Marie |15/12/2026 |19 000 Ar |19 000 Ar | oui|


---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | |
| Contrôleurs | |
| Modèles ou accès base de données | |
| Vues | |
| Configuration de la base | |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | | | | |
| Liste par jour avec filtre sur la date | | | | |
| Salaire journalier et modification des pourcentages | | | | |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql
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

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | 9:32 | E2|ChatGPT | comment voir les bases insere dans SQLite | adaptee |
| 2 | 11:50 | crees la formulaire de salaires(views salaires.php) |E2 |ChatGPT |reprise telle quelle |
| 3 | 14:50| E2 |ChatGPT | comment utiliser la fonction date dans une requete SQLite | adaptee|

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 : maitrise mvc

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 

