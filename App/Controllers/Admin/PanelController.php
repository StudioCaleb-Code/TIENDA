<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\View;
use App\Models\Producto;

class PanelController extends Controller
{
    private $productoModel;

    public function __construct()
    {
        // Esto verifica si el usuario está logueado antes de hacer nada
        $this->middleware();
        $this->productoModel = new Producto();
    }

    public function index()
    {
        $productos = $this->productoModel->getAll() ?: [];

        $totalProductos = count($productos);
        $stockBajo = 0;
        $valorInventario = 0;

        // Procesar la lógica de negocio para la vista
        foreach ($productos as &$p) {
            // 1. Cálculo de estadísticas
            if ($p['stock'] <= 10) {
                $stockBajo++;
            }
            $valorInventario += ($p['precio'] * $p['stock']);

            // 2. Asignar clases de color para los badges de stock
            $stock = $p['stock'];
            if ($stock <= 10) {
                $p['stock_clase'] = 'stock-critico'; // Rojo
            } elseif ($stock <= 50) {
                $p['stock_clase'] = 'stock-alerta';   // Naranja
            } else {
                $p['stock_clase'] = 'stock-optimo';   // Verde
            }
        }

        View::render('Dashboard/Admin/Panel', [
            'titulo' => 'Panel de Administración',
            'productos' => $productos,
            'total' => $totalProductos,
            'alertas' => $stockBajo,
            'valorTotal' => $valorInventario,
            'usuario' => $_SESSION['user_name'] ?? 'Admin' // Usamos user_name definido en el login
        ]);
    }
}