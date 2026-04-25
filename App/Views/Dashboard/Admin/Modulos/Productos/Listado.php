<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/listado.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <header>
        <h2><?php echo strtoupper($titulo); ?></h2>
        <p>Bienvenido, <?= $usuario ?? 'Admin' ?></p>
        <a href="<?= BASE_URL ?>/login/logout">Cerrar Sesión</a>
    </header>

    <nav>
        <a href="<?= BASE_URL ?>/admin/producto/crear" class="btn-nav">
            <i class="bi bi-plus-lg"></i>
            <span>Agregar producto</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/admin/producto/reporte" class="btn-nav">
            <i class="bi bi-filetype-csv"></i>
            <span>Reporte por fecha</span>
        </a>
    </nav>

    <main>
        <section>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <td><?php echo $p['id_producto']; ?></td>
                                <td><?php echo $p['nombre_producto']; ?></td>
                                <td>
                                    <div class="soles">
                                        <span>S/</span>
                                        <span><?php echo number_format($p['precio'], 2); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="stock-badge letra <?= $p['stock_clase'] ?> ">
                                        <i class="bi bi-stack"></i>
                                        <span><?= $p['stock'] ?></span>
                                    </div>
                                </td>
                                <td><?php echo $p['nombre_cat']; ?></td>
                                <td><?php echo $p['fecha_creacion']; ?></td>
                                <td class="fila-accion">
                                    <a href="<?= BASE_URL ?>/admin/producto/editar/<?= $p['id_producto'] ?>" class="btn-edit">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/producto/eliminar/<?= $p['id_producto'] ?>" 
                                       onclick="return confirm('¿Estás seguro?')" class="btn-delete">
                                        <i class="bi bi-trash-fill"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No hay productos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
    <script src="<?php echo BASE_URL; ?>/assets/js/listado.js"></script>
</body>
</html>