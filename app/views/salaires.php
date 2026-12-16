<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des salaires</title>
</head>
<body>

    <h1>Gestion des salaires journaliers</h1>

    <h2>Paramètres actuels</h2>

    <p>Taux bas : <?= $parametres['taux_bas'] * 100 ?> %</p>
    <p>Taux haut : <?= $parametres['taux_haut'] * 100 ?> %</p>

    <h2>Modifier les pourcentages</h2>

    <form action="/salaires/modifier" method="POST">

        <label>Nouveau taux bas (%) :</label>
        <input type="number" name="taux_bas" step="0.01" required>

        <br><br>

        <label>Nouveau taux haut (%) :</label>
        <input type="number" name="taux_haut" step="0.01" required>

        <br><br>

        <label>Date d'effet :</label>
        <input type="date" name="date_effet" required>

        <br><br>

        <button type="submit">Enregistrer les nouveaux taux</button>

    </form>

    <hr>

    <h2>Liste des salaires journaliers</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>Date</th>
            <th>Chauffeur</th>
            <th>Tracteur</th>
            <th>Recette journalière</th>
            <th>Recette minimum</th>
            <th>Taux appliqué</th>
            <th>Salaire</th>
        </tr>

        <?php foreach ($salaires as $salaire): ?>

            <tr>
                <td><?= htmlspecialchars($salaire['date_jour']) ?></td>

                <td><?= htmlspecialchars($salaire['nom_chauffeur']) ?></td>

                <td><?= htmlspecialchars($salaire['nom_tracteur']) ?></td>

                <td><?= number_format($salaire['recette_journaliere'], 0, ',', ' ') ?> Ar</td>

                <td><?= number_format($salaire['recette_minimum'], 0, ',', ' ') ?> Ar</td>

                <td><?= $salaire['taux_applique'] * 100 ?> %</td>

                <td><?= number_format($salaire['montant_salaire'], 0, ',', ' ') ?> Ar</td>
            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>