<?php ob_start(); ?>

<h1>Ajouter un étudiant</h1>

<form action="/etudiants" method="POST">

    <p>
        Nom :
        <input type="text" name="nom" required>
    </p>

    <p>
        Prénom :
        <input type="text" name="prenom" required>
    </p>

    <p>
        Email :
        <input type="email" name="email" required>
    </p>

    <p>
        Promotion :
        <input type="text" name="promo" required>
    </p>

    <button type="submit">Enregistrer</button>

</form>

<a href="/">Retour à la liste</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>