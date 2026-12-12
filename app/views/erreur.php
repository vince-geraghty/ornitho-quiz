<?php
$pageCss = "erreur";
$pageTitle = $titreErreur;
$pageDescription = '';
$pageRobots = 'noindex, follow';
require_once __DIR__ . '/layout/header.php';
require_once __DIR__ . '/layout/nav.php';
?>

<main class="erreur">
    <div class="form-container">
        <h1 class="text-center"><?= htmlspecialchars($titreErreur) ?></h1>
        <p class="text-center mt-3"><?= htmlspecialchars($messageErreur) ?></p>
        <p class="text-center"><a class="btn-form" href="/">Retour à l'accueil</a></p>
    </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>