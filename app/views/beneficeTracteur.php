<h2>Bénéfice par tracteur</h2>

<table border="1">
    <tr>
        <th>Tracteur</th>
        <th>Recette totale</th>
        <th>Gasoil total</th>
        <th>Bénéfice</th>
    </tr>

    <?php foreach ($benefices as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['nom_tracteur']) ?></td>
            <td><?= $b['recette_totale'] ?> Ar</td>
            <td><?= $b['gasoil_total'] ?> Ar</td>
            <td><?= $b['benefice'] ?> Ar</td>
        </tr>
    <?php endforeach; ?>
</table>