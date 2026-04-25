<?php
// 1. Cargar configuración y conexión manual (solo para este test)
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);
require_once ROOT_PATH . 'App/Config/Database.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $db = (new Database())->connect();

        // A. Insertar Datos Personales
        $sqlDatos = "INSERT INTO datos_usuario (full_name, full_apellido, fecha_nacimiento) VALUES (?, ?, ?)";
        $stmtDatos = $db->prepare($sqlDatos);
        $stmtDatos->execute([
            $_POST['nombre'],
            $_POST['apellido'],
            $_POST['nacimiento']
        ]);
        $idDatos = $db->lastInsertId();

        // B. Cifrar Contraseña y crear Usuario
        $passCifrada = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $sqlUser = "INSERT INTO usuario (id_rol, id_datosU, user, password, fecha_creacion) VALUES (?, ?, ?, ?, NOW())";
        $stmtUser = $db->prepare($sqlUser);
        $stmtUser->execute([
            $_POST['rol'], // 1 para Admin, 2 para Usuario
            $idDatos,
            $_POST['usuario'],
            $passCifrada
        ]);

        $mensaje = "<p style='color: green;'>✅ Usuario '{$_POST['usuario']}' registrado con éxito!</p>";
    } catch (Exception $e) {
        $mensaje = "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test Registro Rápido</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Registrar Usuario</h2>
        <?= $mensaje ?>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombres" required>
            <input type="text" name="apellido" placeholder="Apellidos" required>
            <input type="date" name="nacimiento" required title="Fecha de Nacimiento">
            <hr>
            <input type="text" name="usuario" placeholder="Nombre de Usuario (ej: caleb)" required>
            <input type="password" name="password" placeholder="Contraseña Nueva" required>
            <select name="rol">
                <option value="1">Admin</option>
                <option value="2">Usuario</option>
            </select>
            <button type="submit">CREAR USUARIO AHORA</button>
            <br><br>
            <a href="index.php" style="display:block; text-align:center; color:#666;">Ir al Login</a>
        </form>
    </div>
</body>
</html>