<?php
namespace App\Models;

use App\Core\Model;
use PDO;
use PDOException;

class Producto extends Model
{
    /**
     * Ya no necesitamos el constructor con $this->db = ... 
     * porque App\Core\Model ya lo hace por nosotros.
     */

    // 1. OBTENER TODOS LOS PRODUCTOS
    public function getAll()
    {
        try {
            $sql = "SELECT p.*, c.nombre_cat 
                    FROM productos p 
                    INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                    ORDER BY p.id_producto DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error SQL (getAll): " . $e->getMessage());
        }
    }

    // 2. OBTENER UN PRODUCTO POR ID
    public function getById($id)
    {
        try {
            $sql = "SELECT * FROM productos WHERE id_producto = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error SQL (getById): " . $e->getMessage());
        }
    }

    // 3. INSERTAR NUEVO PRODUCTO
    public function insert($data)
    {
        try {
            $sql = "INSERT INTO productos (nombre_producto, precio, stock, id_categoria, fecha_creacion) 
                    VALUES (:nombre, :precio, :stock, :id_categoria, NOW())";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre' => $data['nombre'],
                ':precio' => $data['precio'],
                ':stock' => $data['stock'],
                ':id_categoria' => $data['categoria']
            ]);
        } catch (PDOException $e) {
            die("Error SQL (insert): " . $e->getMessage());
        }
    }

    // 4. ACTUALIZAR PRODUCTO
    public function update($data)
    {
        try {
            $sql = "UPDATE productos 
                    SET nombre_producto = :nombre, 
                        precio = :precio, 
                        stock = :stock, 
                        id_categoria = :id_categoria 
                    WHERE id_producto = :id";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre' => $data['nombre'],
                ':precio' => $data['precio'],
                ':stock' => $data['stock'],
                ':id_categoria' => $data['categoria'],
                ':id' => $data['id']
            ]);
        } catch (PDOException $e) {
            die("Error SQL (update): " . $e->getMessage());
        }
    }

    // 5. ELIMINAR PRODUCTO
    public function delete($id)
    {
        try {
            $sql = "DELETE FROM productos WHERE id_producto = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            die("Error SQL (delete): " . $e->getMessage());
        }
    }

    // 6. BUSCADOR POR RANGO DE FECHAS (Para Reportes)
    public function getByDateRange($desde, $hasta)
    {
        try {
            $sql = "SELECT p.*, c.nombre_cat 
                    FROM productos p 
                    INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                    WHERE p.fecha_creacion BETWEEN :desde AND :hasta
                    ORDER BY p.fecha_creacion DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':desde' => $desde . " 00:00:00",
                ':hasta' => $hasta . " 23:59:59"
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error en reporte: " . $e->getMessage());
        }
    }
}