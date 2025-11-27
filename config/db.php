<?php
/*
 * ---------------------------------------------------------
 * CONEXIÓN A LA BASE DE DATOS (PDO)
 * ---------------------------------------------------------
 * Usamos PDO (PHP Data Objects) porque:
 * 1. Es más seguro contra ataques SQL Injection.
 * 2. Maneja errores de forma elegante (Try/Catch).
 * 3. Soporta caracteres latinos (tildes, ñ) nativamente.
 */

// Credenciales (Cámbialas según tu configuración local, ej: XAMPP/Laragon)
$host = 'localhost';
$db   = 'pasteleria_db';
$user = 'root';      // Por defecto en XAMPP es root
$pass = '';          // Por defecto en XAMPP es vacío

$charset = 'utf8mb4'; // Crucial para emojis 🎂 y tildes

// Data Source Name (La cadena de conexión)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones para un comportamiento "Exquisito" (Estricto y Seguro)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Si falla, lanza error fatal (no lo oculta)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve arrays asociativos (['nombre' => 'Torta'])
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa seguridad nativa de MySQL
];

try {
    // Intentamos conectar
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Si llegamos aquí, la conexión fue exitosa.
    // (No imprimimos nada para no ensuciar el JSON o HTML de respuesta)
    
} catch (\PDOException $e) {
    // Si falla, capturamos el error y mostramos algo limpio
    // En producción, NUNCA muestres $e->getMessage() al público.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>