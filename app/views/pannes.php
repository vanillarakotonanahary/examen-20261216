<h1>Gestion des pannes</h1>

<hr>

<h2>1. Enregistrer une panne</h2>

<form action="/pannes" method="POST">

    <label>Tracteur :</label>

    <select name="id_tracteur" required>
        <option value="">Choisir un tracteur</option>

        <?php foreach ($tracteurs as $t) { ?>
            <option value="<?= $t['id_tracteur'] ?>">
                <?= htmlspecialchars($t['nom_tracteur']) ?>
            </option>
        <?php } ?>

    </select>

    <br><br>

    <label>Date de début :</label>
    <input type="date" name="date_debut" required>

    <br><br>

    <label>Date de fin :</label>
    <input type="date" name="date_fin" required>

    <br><br>

    <label>Description :</label>
    <input type="text" name="description">

    <br><br>

    <button type="submit">Enregistrer la panne</button>

</form>

<hr>

<h2>2. Rechercher les tracteurs disponibles</h2>

<form action="/pannes" method="GET">

    <label>Choisir une date :</label>

    <input
        type="date"
        name="date"
        required
        value="<?= htmlspecialchars($dateRecherche) ?>"
    >

    <button type="submit">Rechercher</button>

</form>

<?php if ($dateRecherche != '') { ?>

    <h3>Tracteurs disponibles le <?= htmlspecialchars($dateRecherche) ?></h3>

    <?php if (count($disponibles) > 0) { ?>

        <table border="1" cellpadding="10">

            <tr>
                <th>ID</th>
                <th>Nom du tracteur</th>
            </tr>

            <?php foreach ($disponibles as $t) { ?>

                <tr>
                    <td><?= $t['id_tracteur'] ?></td>
                    <td><?= htmlspecialchars($t['nom_tracteur']) ?></td>
                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <p>Aucun tracteur disponible à cette date.</p>

    <?php } ?>

<?php } ?>