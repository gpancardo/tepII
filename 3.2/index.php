<?php
session_start();

// Autocarga de clases
spl_autoload_register(function ($class) {
    $paths = [
        "controllers/{$class}.php",
        "models/{$class}.php"
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$action = $_GET['action'] ?? 'login';

// Rutas públicas
$publicActions = ['login', 'register', 'do_login', 'do_register'];
$isPublic = in_array($action, $publicActions);

// Si no está autenticado y no es acción pública → login
if (!isset($_SESSION['user_id']) && !$isPublic) {
    $_SESSION['error'] = "Debes iniciar sesión.";
    header('Location: index.php?action=login');
    exit;
}

// Si está autenticado y va a login/register → dashboard
if (isset($_SESSION['user_id']) && in_array($action, ['login', 'register'])) {
    header('Location: index.php?action=dashboard');
    exit;
}

try {
    switch ($action) {
        case 'login':
            (new AuthController())->showLogin();
            break;
        case 'register':
            (new AuthController())->showRegister();
            break;
        case 'do_login':
            (new AuthController())->login();
            break;
        case 'do_register':
            (new AuthController())->register();
            break;
        case 'logout':
            (new AuthController())->logout();
            break;
        case 'dashboard':
            (new UserController())->dashboard();
            break;
        case 'profile':
            (new UserController())->profile();
            break;
        case 'change_password':
            (new UserController())->changePassword();
            break;
        default:
            throw new Exception("Acción no válida.");
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Error interno.";
    require_once 'views/error_view.php';
}