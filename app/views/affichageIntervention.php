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

    <form action="/form" method='GET'>
        <input type="submit" value="Ajouter">
    </form>

</body>
</html>