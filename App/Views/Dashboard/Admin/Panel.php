<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/listado.css">

</head>

<body>
    <!-- <p>Bienvenido,
        <?= $usuario ?? 'Admin' ?>
    </p>
    <a href="<?= BASE_URL ?>/login/logout">Cerrar Sesión</a> -->
    <?php
    include __DIR__ . '/Modulos/Productos/Listado.php';
    ?>

    <script src="<?= BASE_URL ?>/assets/js/listado.js"></script>
</body>

</html>