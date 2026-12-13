<?php
require_once __DIR__ . "/../models/Oiseau.php";

class SitemapController{
    private Oiseau $oiseau;

    public function __construct(){
        $this->oiseau = new Oiseau();
    }

    public function index(){
        $ids = $this->oiseau->getIds();
        header('Content-Type: application/xml');
        // Même règle que metaPage() (helpers.php) : <loc> doit être identique au canonical.
        $base   = rtrim(getenv('APP_URL') ?: 'https://ornitho-quiz.fr', '/');
        $chemins = [
            '/', 
            '/quiz', 
            '/a-propos', 
            '/mentions-legales', 
            '/politique-confidentialite', 
            '/register', 
            '/login', 
            '/forgot-password', 
            '/oiseaux', 
            '/identifier'
            ];

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"; 
        foreach ($chemins as $chemin) {
            $url = htmlspecialchars($base . $chemin);
            echo "    <url>\n";
            echo "        <loc>{$url}</loc>\n";
            echo "    </url>\n";
        }
        foreach ($ids as $id) {
            $url = htmlspecialchars($base . '/oiseau/' . $id);
            echo "    <url>\n";
            echo "        <loc>{$url}</loc>\n";
            echo "    </url>\n";
        }
        echo '</urlset>';
    }
}
