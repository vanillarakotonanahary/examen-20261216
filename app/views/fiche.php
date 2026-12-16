<?php ob_start(); ?>
<p><a href="/">&larr; Retour à la liste</a></p>
<h1><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></h1>
<dl>
  <dt>Identifiant</dt><dd><?= $e['id'] ?></dd>
  <dt>Email</dt><dd><?= htmlspecialchars($e['email']) ?></dd>
  <dt>Promotion</dt><dd><?= htmlspecialchars($e['promo']) ?></dd>
</dl>
<!-- transmettre id etudiant -->
<a href="/etudiant/<?= $e['id'] ?>/modif">
    <button type="button">Modifier</button>
</a>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
