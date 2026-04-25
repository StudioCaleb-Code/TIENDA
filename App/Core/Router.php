<?php
namespace App\Core;

class Router
{
    public function run()
    {
        // Obtener la URL o usar Login por defecto
        $urlStr = isset($_GET['url']) ? trim($_GET['url'], '/') : 'login/index';
        $url = explode('/', $urlStr);

        $folder = "";
        
        // Detectar prefijo admin
        if (!empty($url[0]) && strtolower($url[0]) === 'admin') {
            $folder = "Admin\\";
            array_shift($url);
        }

        // Si después de quitar admin no queda nada, cargar Panel
        $controllerName = ucfirst(!empty($url[0]) ? $url[0] : ($folder ? 'Panel' : 'Login')) . 'Controller';
        $method = !empty($url[1]) ? $url[1] : 'index';

        $fullClass = "App\\Controllers\\" . $folder . $controllerName;

        if (class_exists($fullClass)) {
            $controller = new $fullClass();
            if (method_exists($controller, $method)) {
                $params = array_slice($url, 2);
                call_user_func_array([$controller, $method], $params);
            } else {
                die("Error: El método <b>$method</b> no existe en <b>$fullClass</b>.");
            }
        } else {
            // Si el controlador no existe, al Login
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}