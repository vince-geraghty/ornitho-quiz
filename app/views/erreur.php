<?php
$pageTitle = $titreErreur;
$pageDescription = '';
require_once __DIR__ . '/layout/header.php';
require_once __DIR__ . '/layout/nav.php';
?>

<main class="erreur">
    <h1><?= htmlspecialchars($titreErreur) ?></h1>
    <p><?= htmlspecialchars($messageErreur) ?></p>
    <p><a href="/">Retour à l'accueil</a></p>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>