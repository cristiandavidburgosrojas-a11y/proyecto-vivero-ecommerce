<?php
/**
 * Configuración de la base de datos para el e-commerce del vivero
 * GA7-220501096-AA5-EV01 - Diseño y desarrollo de servicios web
 * @author [Tu nombre]
 */

class Database {
    private $host = "localhost:3307";
    private $db_name = "vivero_ecommerce";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>