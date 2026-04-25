<?php
namespace App\Models;

use App\Core\Model; // Importamos el Model base del Core
use PDO;

class Auth extends Model
{

    public function login($username)
    {
        try {
            // Usamos $this->db que viene heredado de App\Core\Model
            $sql = "SELECT u.*, r.tipo_rol, d.full_name, d.full_apellido 
                    FROM usuario u
                    INNER JOIN rol r ON u.id_rol = r.id_rol
                    INNER JOIN datos_usuario d ON u.id_datosU = d.id_datosU
                    WHERE u.user = :user LIMIT 1";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user', $username);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            // Opcional: error_log($e->getMessage());
            return false;
        }
    }
}