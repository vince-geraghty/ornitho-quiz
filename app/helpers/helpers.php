<?php
function nettoyerTitre($titre) {
    $titre = preg_replace('/^[A-Z]\d+\s*-\s*/', '', $titre);
    $titre = preg_replace('/\.mp3$/i', '', $titre);
    return trim($titre);
}

function getAudioUrl(string $cheminFichier): string{
    if (str_starts_with($cheminFichier, 'http')) {
        return $cheminFichier;
    }
    return rtrim(getenv('R2_PUBLIC_URL'), '/') . '/' . ltrim($cheminFichier, '/');
}

function iucnCouleur(string $statut): string {
    return match($statut) {
        'LC'        => '#60aa22',
        'NT'        => '#cccc00',
        'VU'        => '#f4a800',
        'EN'        => '#fc7f3f',
        'CR'        => '#d40000',
        'EW', 'EX'  => '#000000',
        default     => '#aaaaaa',
    };
}


function metaPage(?string $titre = null, ?string $description = null): array{
     // Règle copiée dans SitemapController::index() : <loc> doit rester identique au canonical.
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base   = rtrim(getenv('APP_URL') ?: 'https://ornitho-quiz.fr', '/');

    return [
        'titre'       => $titre       ?? 'OrnithoQuiz',
        'description' => $description ?? 'Quiz ludiques sur les oiseaux…',
        'url'         => $base . $chemin,
    ];
}