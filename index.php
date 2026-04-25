<?php
// 1. INICIAR SESIÓN GLOBAL
// Es fundamental que esté aquí antes de cualquier salida de texto para que el Login funcione.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. DEFINIR ROOT_PATH
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);

// 3. CARGAR CONFIGURACIÓN (BASE_URL y otras constantes)
if (file_exists(ROOT_PATH . 'App/Config/Config.php')) {
    require_once ROOT_PATH . 'App/Config/Config.php';
}

// 4. AUTOLOADER PROFESIONAL
spl_autoload_register(function ($class) {
    // Convierte el Namespace App\Controllers\Admin en una ruta real
    $file = ROOT_PATH . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    } else {
    }
});

// 5. ARRANCAR EL SISTEMA
use App\Core\Router;

try {
    $router = new Router();
    $router->run();
} catch (Exception $e) {
    die("Error fatal en el sistema: " . $e->getMessage());
}