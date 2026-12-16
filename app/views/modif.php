<?php ob_start(); ?>

<h1>Modifier un étudiant</h1>

<form action="/etudiant/<?= $e['id'] ?>/modif" method="POST">

    <p>
        Nom :
        <input type="text" name="nom" value="<?= htmlspecialchars($e['nom']) ?>" required>
    </p>

    <p>
        Prénom :
        <input type="text" name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>" required>
    </p>

    <p>
        Email :
        <input type="email" name="email" value="<?= htmlspecialchars($e['email']) ?>" required>
    </p>

    <p>
        Promotion :
        <input type="text" name="promo" value="<?= htmlspecialchars($e['promo']) ?>" required>
    </p>

    <button type="submit">Enregistrer les modifications</button>

</form>

<a href="/etudiant/<?= $e['id'] ?>">Annuler</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>