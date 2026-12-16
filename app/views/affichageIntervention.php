<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les interventions</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ddd;
        }
    </style>

</head>
<body>

    <h2>Trier par date</h2>
    <form method="GET" action="/intervention">
        <p>Choisir une date :</p>

        <input type="date" name="date"value="<?= htmlspecialchars($date ?? '') ?>" required>

        <button type="submit">Trier</button>
    </form>

    <h2>Les interventions</h2>
    <table border="1">
        <tr>
            <th>Tracteur</th>
            <th>Chauffeur</th>
            <th>Total hectares</th>
            <th>Recette totale</th>
            <th>Gasoil total</th>
        </tr>

        <?php foreach ($interventions as $intervention): ?>
            <tr>
                <td><?= $intervention['nom_tracteur'] ?></td>
                <td><?= $intervention['nom_chauffeur'] ?></td>
                <td><?= $intervention['total_hectares'] ?> ha</td>
                <td><?= $intervention['recette_totale'] ?> Ar</td>
                <td><?= $intervention['gasoil_total'] ?> Ar</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Interventions les plus rentables par jour</h3>

    <table border="1" cellpadding="10" cellspacing="0">
    <thead>         
        <tr>             
            <th>Date</th>             
            <th>Parcelle</th>             
            <th>Chauffeur</th>             
            <th>Tracteur</th>             
            <th>Recette</th>             
            <th>Gasoil</th>             
            <th>Bénéfice</th>         
        </tr>     
    </thead>

    <tbody>
        <?php foreach ($rentabilite as $intervention): ?>
            <tr>
                <td><?= htmlspecialchars($intervention['date_jour']) ?></td>
                <td><?= htmlspecialchars($intervention['nom_parcelle']) ?></td>
                <td><?= htmlspecialchars($intervention['nom_chauffeur']) ?></td>
                <td><?= htmlspecialchars($intervention['nom_tracteur']) ?></td>
                <td><?= number_format($intervention['recette'], 0, ',', ' ') ?> Ar</td>
                <td><?= number_format($intervention['gasoil'], 0, ',', ' ') ?> Ar</td>
                <td><?= number_format($intervention['benefice'], 0, ',', ' ') ?> Ar</td>
            </tr>
        <?php endforeach; ?>
    </tbody>

</table>


    <form action="/form" method='GET'>
        <input type="submit" value="Ajouter">
    </form>

</body>
</html>