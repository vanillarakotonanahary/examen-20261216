<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une intervention</title>

</head>
<body>

    <h2>Ajouter une intervention</h2>

    <form action="/intervention/ajouter" method="POST">

        <p>Tracteur :
        <select name="id_tracteur" required>
            <option value="">Choisir un tracteur</option>
            <?php foreach ($tracteurs as $tracteur): ?>
                <option value="<?= $tracteur['id_tracteur'] ?>">
                    <?= htmlspecialchars($tracteur['nom_tracteur']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        </p>

        <p>Chauffeur :
        <select name="id_chauffeur" required>
            <option value="">Choisir un chauffeur</option>
            <?php foreach ($chauffeurs as $chauffeur): ?>
                <option value="<?= $chauffeur['id_chauffeur'] ?>">
                    <?= htmlspecialchars($chauffeur['nom_chauffeur']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        </p>

        <p>Parcelle :
        <select name="id_parcelle" required>
            <option value="">Choisir une parcelle</option>
            <?php foreach ($parcelles as $parcelle): ?>
                <option value="<?= $parcelle['id_parcelle'] ?>">
                    <?= htmlspecialchars($parcelle['nom_parcelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        </p>

        <p>Date et heure de début :
            <input type="datetime-local" name="date_heure_debut" required>
        </p>

        <p>Date et heure de début :
            <input type="datetime-local" name="date_heure_debut" required>
        </p>

        <p>Recette (Ar) :
        <input type="number" name="recette" required></p>

        <p>Coût du gasoil (Ar) :
        <input type="number" name="gasoil" required></p>

        <button type="submit">Enregistrer</button>

    </form>

    <br>
    <a href="/intervention">Retour aux interventions</a>

</body>
</html>