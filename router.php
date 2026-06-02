<?php
define('DIRECTORY_SITE', dirname(__FILE__));
define('SLASH', DIRECTORY_SEPARATOR);
require_once __DIR__ . SLASH . 'includes' . SLASH . 'config' . SLASH . 'Autoload.php';
require_once __DIR__ . SLASH . 'util' . SLASH . 'vendor' . SLASH . 'autoload.php';
require_once __DIR__ . SLASH . 'includes' . SLASH . 'AuthHelper.php';

// ia URL ul curent fara base path
$request = $_SERVER['REQUEST_URI'];
$base = '/Proiect-Tehnologii-Web/';
$path = substr($request, strlen($base));
$path = strtok($path, '?'); // elimina query string
$path = trim($path, '/');

// imparte path ul in segmente
$segments = explode('/', $path);
$route = $segments[0] ?? '';
$param = $segments[1] ?? null;
$action = $_REQUEST['action'] ?? 'renderTemplate';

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

function renderBanned() {
    $view = new View();
    echo $view->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'banned.tpl');
}

// rutare
switch($route) {
    case '':
        new IndexController();
        break;

    case 'index':
        header("Location: /Proiect-Tehnologii-Web/");
        exit();
    
    case 'requirements':
        header("Location: /Proiect-Tehnologii-Web/requirements.html");
        exit();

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

    case 'drafts':
        new DraftsController();
        break;

    case 'lectii':
        new ToateLectiiController();
        break;

    case 'lectie':
        // /lectie/slug-lectie
        if($param) {
            $lectie = DB::getRow("SELECT id FROM lectii WHERE slug = ?", [$param]);
            if($lectie) {
                $_GET['id'] = $lectie['id'];
                new LectieController();
            } else {
                render404();
            }
        } else {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        break;

    case 'categorie':
        // /categorie/slug-categorie
        if($param) {
            $categorie = DB::getRow("SELECT id FROM categorii WHERE slug = ?", [$param]);
            if($categorie) {
                $_GET['categorie'] = $categorie['id'];
                $_GET['slug'] = $param;
                new ListaLectiiController();
            } else {
                render404();
            }
        } else {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        break;

    case 'test':
        $testId = $param ?? ($_GET['id'] ?? null);

        if($testId) {
            new TestController($action, $testId);
        } else {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        break;

    case 'test-result':
        if($param) {
            new TestResultController($param);
        } else {
            header("Location: /Proiect-Tehnologii-Web/");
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

