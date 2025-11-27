<?php
require 'config/db.php'; // Llamamos a nuestra conexión

try {
    // Hacemos una consulta simple para ver si responde
    $stmt = $pdo->query("SELECT '¡Conexión Exquisita y Exitosa! 🍰' as mensaje");
    $resultado = $stmt->fetch();
    
    echo "<h1 style='color: green; font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo $resultado['mensaje'];
    echo "</h1>";
    
} catch (Exception $e) {
    echo "<h1 style='color: red; font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "Error: El horno no enciende.<br>" . $e->getMessage();
    echo "</h1>";
}
?>