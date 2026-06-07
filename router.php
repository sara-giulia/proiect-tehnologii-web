<?php
// Entry point al aplicatiei: toate cererile HTTP cad aici (vezi .htaccess)
// si sunt rutate manual catre controller-ul potrivit.

define('DIRECTORY_SITE', dirname(__FILE__)); // calea absoluta a proiectului
define('SLASH', DIRECTORY_SEPARATOR);        // separator de path portabil (\ pe Windows, / pe Linux)

// Autoload manual pentru clasele proprii (controllers/, models/, views/, bd/)
require_once __DIR__ . SLASH . 'includes' . SLASH . 'config' . SLASH . 'Autoload.php';
// Autoload Composer pentru pachetele externe (ex: firebase/php-jwt)
require_once __DIR__ . SLASH . 'util' . SLASH . 'vendor' . SLASH . 'autoload.php';
// Helper-i de sesiune (porneste session, expune getAuthUser etc.)
require_once __DIR__ . SLASH . 'includes' . SLASH . 'AuthHelper.php';

// ia URL ul curent fara base path
$request = $_SERVER['REQUEST_URI'];          // ex: "/Proiect-Tehnologii-Web/lectie/tomate?x=1"
$base = app_url('/');                         // ex: "/Proiect-Tehnologii-Web/" (definit in Config.php)
$path = substr($request, strlen($base));      // taie prefixul → "lectie/tomate?x=1"
$path = strtok($path, '?'); // elimina query string → "lectie/tomate"
$path = trim($path, '/');                     // scoate / de la capete

// imparte path ul in segmente
$segments = explode('/', $path);              // "lectie/tomate" → ["lectie", "tomate"]
$route = $segments[0] ?? '';                  // primul segment alege case-ul din switch
$param = $segments[1] ?? null;                // al doilea segment = parametru (slug, id)
// Metoda din controller care va fi apelata. Vine din ?action=... (GET sau POST).
// Default: "renderTemplate" = afiseaza pagina HTML. Pentru AJAX se trimite alta valoare.
$action = $_REQUEST['action'] ?? 'renderTemplate';

// Afiseaza pagina 404 cu status HTTP corect.
// Trimite si datele user-ului logat (daca exista) ca sa poata fi randat nav-ul cu username.
function render404() {
    http_response_code(404);
    $user = getAuthUser();
    $view = new View();
    echo $view->renderTemplate(
        DIRECTORY_SITE . SLASH . 'templates' . SLASH . '404.tpl',
        [
            'username' => $user ? $user->username : '',
            'user_id'  => $user ? $user->user_id : '',
        ]
    );
}

// Afiseaza pagina pentru conturi banate. Nu are nevoie de user (e o pagina statica de blocare).
function renderBanned() {
    $view = new View();
    echo $view->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'banned.tpl');
}

// rutare: $route = primul segment din URL → alege controller-ul
switch($route) {
    case '': // URL gol → pagina principala
        new IndexController();
        break;

    case 'index': // /index nu mai exista ca pagina → redirect la /
        header("Location: " . app_url('/'));
        exit();

    case 'requirements': // ruta scurta catre fisierul static cu cerintele proiectului
        header("Location: " . app_url('/requirements.html'));
        exit();

    // Login/register/logout folosesc acelasi controller, diferentiate prin parametrul din constructor
    case 'login':
        new AuthController('login');
        break;

    case 'register':
        new AuthController('register');
        break;

    case 'logout':
        new AuthController('logout');
        break;

    case 'profil':
        new ProfilController();
        break;

    case 'clasament':
        new ClasamentController($action);
        break;

    case 'gradina':
        new GradinaController();
        break;
    case 'admin-panel':
        new AdminPanelController($action);
        break;

    // case 'drafts':
    //     new DraftsController();
    //     break;

    case 'lectii': 
        new ToateLectiiController();
        break;

    case 'lectie':
        if($param) {
            $lectie = DB::getRow("SELECT id FROM lectii WHERE slug = ?", [$param]);
            if($lectie) {
                $_GET['id'] = $lectie['id']; 
                new LectieController();
            } else {
                render404(); 
            }
        } else {
            header("Location: " . app_url('/'));
            exit();
        }
        break;

    case 'categorie':
        if($param) {
            $idCategorie = ListaLectiiModel::getIdBySlug($param); // lookup slug->id (metoda comuna cu endpoint-ul JSON)
            if($idCategorie) {
                $_GET['categorie'] = $idCategorie;
                $_GET['slug'] = $param;
                new ListaLectiiController();
            } else {
                render404();
            }
        } else {
            header("Location: " . app_url('/'));
            exit();
        }
        break;

    case 'test':
        $testId = $param ?? ($_GET['id'] ?? null);

        if($testId) {
            new TestController($action, $testId);
        } else {
            header("Location: " . app_url('/'));
            exit();
        }
        break;

    case 'test-result':
        if($param) {
            new TestResultController($param);
        } else {
            header("Location: " . app_url('/'));
            exit();
        }
    break;

    case 'create-lesson':
        if($param) $_GET['id'] = (int)$param;
        new CreateLessonController($action);
        break;

    case 'create-test':
        if($param) $_GET['id'] = (int)$param;
        new CreateTestController($action, []);
        break;

    case 'api':
        new ApiController($param, $segments[2] ?? null, $segments[3] ?? null);
        break;

    case 'rss':
        new RssController();
        break;

    case 'help':
        new HelpController();
        break;
    case 'banned':
        renderBanned();
        break;

    default: 
        render404();
        break;
}

