<?php
namespace App\Core;

class View
{
    public static function render($path, $data = [])
    {
        // 1. Convertimos los datos en variables individuales
        if (!empty($data)) {
            extract($data);
        }

        $file = ROOT_PATH . 'App' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path) . '.php';

        if (file_exists($file)) {
            require_once $file;
        } else {
            die("<div style='background:#fee; color:#900; padding:10px; border:1px solid #900;'>
                    <h3>Error de Vista</h3>
                    <p>No se encontró el archivo: <b>$file</b></p>
                </div>");
        }
    }
}