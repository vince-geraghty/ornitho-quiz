<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers/helpers.php';
require_once __DIR__ . '/../core/Exceptions.php';

set_exception_handler(function (Throwable $e): void {
    // Log avant les branches : toute nouvelle branche est loguée sans qu'on y pense.
    // Sauf les 404 : une adresse inconnue n'est pas une panne, et les requêtes
    // des robots noieraient les vraies erreurs.
    // Le détail reste ici — un message de PDOException contient le DSN.
    if(!($e instanceof NotFoundException)){
        error_log(get_class($e) . ': ' . $e->getMessage() . ' — ' . $e->getFile() . ':' . $e->getLine()); 
    }
    // choix du statut selon le type
    if( $e instanceof NotFoundException){
        http_response_code(404);
        $titreErreur ='Page non trouvée';
        $messageErreur = 'La page à laquelle vous essayez d\'accéder n\'existe pas';
    }elseif( $e instanceof ServiceIndisponibleException){
        http_response_code(503);
        $titreErreur ='Service temporairement indisponible';
        $messageErreur = 'Le service est momentanément interrompu, veuillez réessayer ultérieurement';
    }else{
        http_response_code(500);
        $titreErreur ='Une erreur est survenue';
        $messageErreur = 'Une erreur est survenue de notre côté. Nous faisons le nécessaire pour rétablir le service.';
    }
    // affichage de la vue
    require_once __DIR__ . '/../app/views/erreur.php';
});
// Test http 500
// throw new RuntimeException('test du gestionnaire avant session_start');
// ============================================================
// CONFIGURATION DE LA SESSION
// Doit être appelé avant tout output et avant d'utiliser $_SESSION
// ============================================================

session_start([
    'cookie_httponly' => true,    // JavaScript ne peut pas lire le cookie de session — protection XSS
    'cookie_secure' => getenv('APP_ENV') === 'prod',    // Cookie envoyé uniquement en HTTPS — passe à true en production
    'cookie_samesite' => 'Strict', // Cookie non envoyé depuis un site externe — protection CSRF
    'use_strict_mode' => true,    // Refuse les id de session non générés par le serveur — protection session fixation
    'use_only_cookies' => true,   // Interdit les id de session dans l'URL — protection session hijacking
    'gc_maxlifetime' => 1800      // Session expire après 30 min d'inactivité
]);

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/OiseauController.php';
require_once __DIR__ . '/../app/controllers/QuizController.php';
require_once __DIR__ . '/../app/controllers/BirdnetController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/PasswordResetController.php';
require_once __DIR__ . '/../app/controllers/SitemapController.php';

// require_once __DIR__ . '/../app/controllers/ThematiqueController.php';

$router = new Router();

$router->add('GET', '/sitemap.xml', 'SitemapController', 'index');

$router->add('GET', '/','HomeController',  'index');

$router->add('GET', '/oiseaux', 'OiseauController','index');

$router->add('GET', '/oiseau/:id', 'OiseauController', 'show');

$router->add('GET' , '/quiz/jeu1', 'QuizController', 'jeu1');

$router->add('GET', '/quiz', 'QuizController', 'accueilQuiz');

$router->add('POST', '/quiz/valider' , 'QuizController', 'valider');

$router->add('POST', '/quiz/start','QuizController',  'start');

$router->add('GET', '/quiz/fin', 'QuizController', 'fin');

$router->add('GET',  '/quiz/jeu2',        'QuizController', 'jeu2');

$router->add('POST', '/quiz/validerJeu2', 'QuizController', 'validerJeu2');

$router->add('GET',  '/quiz/jeu3',        'QuizController', 'jeu3');

$router->add('POST', '/quiz/validerJeu3', 'QuizController', 'validerJeu3');

$router->add('GET',  '/quiz/jeu4',        'QuizController', 'jeu4');

$router->add('POST', '/quiz/validerJeu4', 'QuizController', 'validerJeu4');

$router->add('GET', '/quiz/resultat', 'QuizController', 'resultat');

$router->add('GET', '/identifier', 'BirdnetController', 'index');

$router->add('GET', '/birdnet/match', 'BirdnetController', 'matchSpecies');

// $router->add('POST','/quiz/:niveau','QuizController',  'repondre');
// $router->add('GET', '/thematiques', 'ThematiqueController','index');

$router->add('GET', '/register' , 'UserController', 'showRegister');
$router->add('POST', '/register' , 'UserController', 'register');
$router->add('GET' , '/login' , 'UserController' , 'showLogin');
$router->add('POST' , '/login' , 'UserController' , 'login');

$router->add('GET', '/logout', 'UserController', 'showLogOut');
$router->add('POST', '/logout', 'UserController', 'logOut');

$router->add('GET' , '/profil' , 'UserController' , 'showProfil');
$router->add('GET', '/modif-profil', 'UserController', 'showUpdateProfil');
$router->add('POST', '/modif-profil', 'UserController', 'editProfil');
$router->add('GET', '/supprimer-profil', 'UserController', 'showDeleteProfile');
$router->add('POST', '/supprimer-profil', 'UserController', 'deleteProfile');
$router->add('GET', '/forgot-password', 'PasswordResetController', 'forgotPasswordForm');
$router->add('POST', '/forgot-password', 'PasswordResetController', 'forgotPassword');
$router->add('GET', '/reset-password', 'PasswordResetController', 'resetPasswordForm');
$router->add('POST', '/reset-password', 'PasswordResetController', 'resetPassword');


$router->add('GET' , '/a-propos' , 'HomeController' , 'aPropos');
$router->add('GET' , '/mentions-legales' , 'HomeController' , 'mentionsLegales');
$router->add('GET' , '/politique-confidentialite' , 'HomeController' , 'politiqueConfidentialite');

$url = strtok($_SERVER['REQUEST_URI'], '?');

$router->dispatch($url);

?>