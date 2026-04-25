<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <div class="formulario">
            <h2><?= $titulo ?></h2>

            <form action="<?= BASE_URL ?>/admin/producto/guardar" method="POST">

                <input type="hidden" name="idProducto" value="<?= $producto['id_producto'] ?? '' ?>">

                <div class="input-group">
                    <label for="nombreProducto">Nombre del Producto</label>
                    <input type="text" name="nombreProducto" id="nombreProducto" placeholder="Ejem. Arroz"
                        value="<?= $producto['nombre_producto'] ?? '' ?>" required>
                </div>

                <div class="input-group">
                    <label for="precioProducto">Precio</label>
                    <input type="number" step="0.01" name="precioProducto" id="precioProducto" placeholder="3.50"
                        value="<?= $producto['precio'] ?? '' ?>" required>
                </div>

                <div class="input-group">
                    <label for="stockProducto">Stock</label>
                    <input type="number" name="stockProducto" id="stockProducto" placeholder="10"
                        value="<?= $producto['stock'] ?? '' ?>" required>
                </div>

                <div class="input-group">
                    <label for="categoriaProducto">Categoría</label>
                    <select name="categoriaProducto" id="categoriaProducto" required>
                        <option value="">-- seleccione una Categoria --</option>
                        <option value="1" <?= (isset($producto) && $producto['id_categoria'] == 1) ? 'selected' : '' ?>>
                            Lacteos</option>
                        <option value="2" <?= (isset($producto) && $producto['id_categoria'] == 2) ? 'selected' : '' ?>>
                            Granos</option>
                        <option value="3" <?= (isset($producto) && $producto['id_categoria'] == 3) ? 'selected' : '' ?>>
                            Frutas</option>
                        <option value="4" <?= (isset($producto) && $producto['id_categoria'] == 4) ? 'selected' : '' ?>>
                            Verduras</option>
                        <option value="5" <?= (isset($producto) && $producto['id_categoria'] == 5) ? 'selected' : '' ?>>
                            Carnes</option>
                    </select>
                </div>

                <div class="btn-function">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-plus-lg"></i>
                        <span><?= $accion ?></span> </button>

                    <a href="<?= BASE_URL ?>/admin/producto/index" class="btn-back">
                        <i class="bi bi-reply"></i>
                        <span>Volver</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>