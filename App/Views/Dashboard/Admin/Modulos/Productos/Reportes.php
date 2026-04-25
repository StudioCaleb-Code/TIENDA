<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos</title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/reportes.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <header>
        <h2>Reporte de Productos</h2>
    </header>
    <nav>
        <form action="<?= BASE_URL; ?>/admin/producto/reporte" method="GET" class="filtrador">
            <div class="filtrador-group">
                <label for="dateDesde">Desde</label>
                <input type="date" name="desde" id="dateDesde" value="<?= $_GET['desde'] ?? '' ?>">
            </div>

            <div class="filtrador-group">
                <label for="dateHasta">Hasta</label>
                <input type="date" name="hasta" id="dateHasta" value="<?= $_GET['hasta'] ?? '' ?>">
            </div>

            <div class="filtrador-btn">
                <button class="btn-nav" type="submit">
                    <i class="bi bi-search"></i>
                    <span>Filtrar</span>
                </button>

                <a href="<?= BASE_URL ?>/admin/producto/index" class="btn-nav">
                    <i class="bi bi-reply"></i>
                    <span>Volver</span>
                </a>
            </div>
        </form>
    </nav>

    <main>
        <section>
            <form action="<?= BASE_URL; ?>/admin/producto/exportar" method="POST" style="display: inline;">
                <input type="hidden" name="desde" value="<?= $_GET['desde'] ?? '' ?>">
                <input type="hidden" name="hasta" value="<?= $_GET['hasta'] ?? '' ?>">
                <button type="submit" class="btn-csv">
                    <i class="bi bi-filetype-csv"></i>
                    <span>Exportar CSV</span>
                </button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <td><?= $p['id_producto']; ?></td>
                                <td><?= $p['nombre_producto']; ?></td>
                                <td>S/ <?= number_format($p['precio'], 2); ?></td>
                                <td><?= $p['stock']; ?></td>
                                <td><?= $p['nombre_cat']; ?></td>
                                <td><?= $p['fecha_creacion']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron productos en este rango.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>