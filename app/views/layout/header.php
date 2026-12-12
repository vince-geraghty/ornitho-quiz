<?php
$feuillesParPage = [
    'login'    => ['auth'],
    'register' => ['auth'],
    'erreur'   => ['auth'],
    'birdnet'  => ['birdnet'],
    'quiz' => ['quiz'],
    'fiche' => ['fiche'],
    'liste' => ['fiche'],
    'about' => ['pages-statiques'],
    'mentions' => ['pages-statiques'],
    'confidentialite' => ['pages-statiques'],
    'accueil' => ['accueil'],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $meta = metaPage($pageTitle ?? null, $pageDescription ?? null); ?>
    <title><?= htmlspecialchars($meta['titre']) ?></title>

       <meta name="description" content="<?= htmlspecialchars($meta['description']) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($meta['url']) ?>">
    <?php if ($pageRobots ?? null): ?>
        <meta name="robots" content="<?= htmlspecialchars($pageRobots) ?>">
    <?php endif; ?>
    <meta name="theme-color" content="#1c612d">

    <meta property="og:title" content="<?= htmlspecialchars($meta['titre']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($meta['description']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($meta['url']) ?>">
    <meta property="og:image" content="https://ornitho-quiz.fr/assets/img/og-image.png">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="1024">
    <meta property="og:image:type" content="image/png">

    <link rel="icon" type="image/png" href="/assets/img/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg" />
    <link rel="shortcut icon" href="/assets/img/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Ornithoquiz" />
    <link rel="manifest" href="/site.webmanifest" />

    <link rel="stylesheet" href="/assets/css/fonts.css">
    <link href="/assets/css/vendor/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/charte.css">
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/composants.css">
    <?php foreach ($feuillesParPage[$pageCss ?? ''] ?? [] as $feuille): ?>
        <link rel="stylesheet" href="/assets/css/<?= htmlspecialchars($feuille) ?>.css">
    <?php endforeach; ?>
    <script>window.AUDIO_BASE_URL = "<?= getenv('R2_PUBLIC_URL') ?: '' ?>";</script>
    <script defer src="/assets/js/audio.js"></script>
    <?php if (isset($pageCss) && $pageCss === 'birdnet'): ?>
        <script src="/assets/js/birdnet.js" defer></script>
    <?php endif; ?>
    <script defer src="/assets/js/vendor/alpine.min.js"></script>
</head>
<body>
