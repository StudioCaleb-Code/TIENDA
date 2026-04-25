<?php
namespace App\Controllers\Admin;

use App\Models\Producto;
use App\Core\Controller;
use App\Core\View;
class ProductoController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->middleware();
        $this->model = new Producto();
    }

    public function index()
    {
        $productos = $this->model->getAll();

        foreach ($productos as &$p) {
            $stock = $p['stock'];
            if ($stock <= 10) {
                $p['stock_clase'] = 'stock-critico';
            } elseif ($stock <= 50) {
                $p['stock_clase'] = 'stock-alerta';
            } else {
                $p['stock_clase'] = 'stock-optimo';
            }
        }

        // RUTA CORREGIDA: Agregamos "Admin"
        View::render('Dashboard/Admin/Modulos/Productos/Listado', [
            'productos' => $productos,
            'titulo' => 'Inventario de Productos'
        ]);
    }

    public function crear()
    {
        // RUTA CORREGIDA: Agregamos "Admin"
        View::render('Dashboard/Admin/Modulos/Productos/Crear_editar', [
            'titulo' => 'Agregar Nuevo Producto',
            'accion' => 'Guardar'
        ]);
    }

    public function editar($id)
    {
        $producto = $this->model->getById($id);

        if (!$producto) {
            header('Location: ' . BASE_URL . '/admin/producto/index');
            exit;
        }

        // RUTA CORREGIDA: Agregamos "Admin"
        View::render('Dashboard/Admin/Modulos/Productos/Crear_editar', [
            'titulo' => 'Editar Producto',
            'accion' => 'Actualizar',
            'producto' => $producto
        ]);
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['idProducto'] ?? null,
                'nombre' => $_POST['nombreProducto'],
                'precio' => $_POST['precioProducto'],
                'stock' => $_POST['stockProducto'],
                'categoria' => $_POST['categoriaProducto']
            ];

            if ($data['id']) {
                $this->model->update($data);
            } else {
                $this->model->insert($data);
            }

            header('Location: ' . BASE_URL . '/admin/producto/index');
            exit;
        }
    }

    public function eliminar($id)
    {
        $this->model->delete($id);
        header('Location: ' . BASE_URL . '/admin/producto/index');
        exit;
    }

    public function reporte()
    {
        $this->middleware();
        $desde = $_GET['desde'] ?? null;
        $hasta = $_GET['hasta'] ?? null;

        $productos = ($desde && $hasta)
            ? $this->model->getByDateRange($desde, $hasta)
            : $this->model->getAll();

        View::render('Dashboard/Admin/Modulos/Productos/Reportes', [
            'productos' => $productos
        ]);
    }

    // 6. EXPORTAR CSV
    // Acción de descargar el CSV
    public function exportar()
    {
        $this->middleware();
        $desde = $_POST['desde'] ?? null;
        $hasta = $_POST['hasta'] ?? null;

        $productos = ($desde && $hasta)
            ? $this->model->getByDateRange($desde, $hasta)
            : $this->model->getAll();

        // Limpiar cualquier salida previa para evitar errores en el CSV
        if (ob_get_level())
            ob_end_clean();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_inventario.csv');

        $output = fopen('php://output', 'w');
        // Bom para Excel (UTF-8)
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['ID', 'Nombre', 'Precio', 'Stock', 'Categoria', 'Fecha']);

        foreach ($productos as $p) {
            fputcsv($output, [
                $p['id_producto'],
                $p['nombre_producto'],
                $p['precio'],
                $p['stock'],
                $p['nombre_cat'],
                $p['fecha_creacion']
            ]);
        }
        fclose($output);
        exit;
    }
}