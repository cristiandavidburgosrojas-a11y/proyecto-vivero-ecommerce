<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Prueba de conexión MySQL</h2>";

try {
    $host = 'localhost:3307';
    $username = 'root';
    $password = '';
    
    echo "Intentando conectar a: $host<br>";
    
    $pdo = new PDO("mysql:host=$host", $username, $password);
    echo "<span style='color: green;'>✅ Conexión EXITOSA</span><br>";
    
    // Listar bases de datos
    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Bases de datos disponibles: " . implode(', ', $databases);
    
} catch (Exception $e) {
    echo "<span style='color: red;'>❌ Error: " . $e->getMessage() . "</span>";
}
?>