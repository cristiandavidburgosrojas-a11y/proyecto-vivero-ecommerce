<?php
/**
 * Script de instalación SIMPLIFICADO
 * GA7-220501096-AA5-EV01
 */

// Activar TODOS los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>🔥 PRUEBA - Script funcionando</h1>";
echo "<p>Si ves esto, el script se está ejecutando</p>";

// Prueba básica de conexión
try {
    echo "<h2>Paso 1: Probando conexión MySQL...</h2>";
    
    $host = 'localhost:3307';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Conexión MySQL EXITOSA</p>";
    
    // Paso 2: Crear base de datos
    echo "<h2>Paso 2: Creando base de datos...</h2>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS vivero_ecommerce");
    echo "<p style='color: green;'>✅ Base de datos creada</p>";
    
    // Paso 3: Usar la base de datos
    $pdo->exec("USE vivero_ecommerce");
    echo "<p style='color: green;'>✅ Usando base de datos</p>";
    
    // Paso 4: Crear tabla
    echo "<h2>Paso 3: Creando tabla usuarios...</h2>";
    $sql = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nombre VARCHAR(100),
        email VARCHAR(100),
        password VARCHAR(255),
        tipo_usuario VARCHAR(20)
    )";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ Tabla usuarios creada</p>";
    
    // Paso 5: Insertar datos
    echo "<h2>Paso 4: Insertando datos de prueba...</h2>";
    $sql = "INSERT IGNORE INTO usuarios (nombre, email, password, tipo_usuario) VALUES 
            ('Cliente Test', 'cliente@vivero.com', 'cliente123', 'cliente')";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ Datos insertados</p>";
    
    echo "<h1 style='color: green;'>🎉 ¡INSTALACIÓN COMPLETADA!</h1>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ ERROR:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

echo "<hr>";
echo "<p><strong>Prueba terminada.</strong></p>";
?>