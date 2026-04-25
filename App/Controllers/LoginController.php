<?php
namespace App\Controllers;

use App\Models\Auth;
use App\Core\View;

class LoginController
{
    private $authModel;

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->authModel = new Auth();
    }

    public function index()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/admin/panel');
            exit;
        }
        View::render('Auth/Login');
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = trim($_POST['userName'] ?? '');
            $pass = trim($_POST['userPassword'] ?? '');

            $userData = $this->authModel->login($user);

            // Si existe el usuario y la contraseña coincide con el hash
            if ($userData && password_verify($pass, $userData['password'])) {

                session_regenerate_id(true);

                // Guardamos en sesión los datos que trae tu INNER JOIN
                $_SESSION['user_id'] = $userData['id_usario'];
                $_SESSION['user_name'] = $userData['full_name'] . ' ' . $userData['full_apellido'];
                $_SESSION['rol'] = $userData['tipo_rol'];

                header('Location: ' . BASE_URL . '/admin/panel');
                exit;
            } else {
                // Error: Usuario o clave mal
                View::render('Auth/Login', ['error' => 'Usuario o contraseña incorrectos']);
                exit;
            }
        }
    }
    public function logout()
    {
        // 1. Iniciar sesión si no existe para poder destruirla
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // 2. Limpiar variables de sesión
        $_SESSION = [];

        // 3. Destruir la cookie de sesión en el navegador
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // 4. Destruir la sesión en el servidor
        session_destroy();

        // 5. Redirigir al login y evitar que el navegador guarde caché de la página protegida
        header("Cache-Control: no-cache, must-revalidate");
        header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Fecha en el pasado
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}