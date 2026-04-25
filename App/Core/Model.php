<?php
namespace App\Core;

use Database;

class Model
{
    protected $db;

    public function __construct()
    {
        if (!class_exists('Database')) {
            require_once ROOT_PATH . 'App/Config/Database.php';
        }
        $database = new Database();
        $this->db = $database->connect();
    }
}