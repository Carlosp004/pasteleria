<?php

// === CONFIGURACIÓN DE CONEXIÓN A LA BASE DE DATOS ===
// Asumo que db.php contiene la lógica de conexión $pdo
require 'config/db.php';

// 1. Verificar si la petición es un POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 2. Recibir y sanitizar los datos del formulario
    $producto_id = $_POST['producto_id'] ?? null;
    $user_name = $_POST['user_name'] ?? 'Anónimo';
    $calificacion = (int) ($_POST['calificacion'] ?? 0);
    $comentario = trim($_POST['comentario'] ?? '');

    // Asumimos que la subida de foto será en un paso posterior
    // Por ahora, 'ruta_foto' es NULL o vacío.
    // 3. Validación básica de datos
    if (!$producto_id || $calificacion < 1 || $calificacion > 5 || empty($comentario)) {
        header('Location: index.php?error=datos_reseña_invalidos');
        exit();
    }

    try {
        // 4. Preparar la sentencia SQL para insertar
        // NOTA CLAVE: 'aprobado' = 0 (Pendiente de aprobación)
        $sql = "INSERT INTO testimonios (user_name, producto_id, calificacion, comentario, fecha_creacion, aprobado) 
                VALUES (:name, :prod_id, :rating, :comment, NOW(), 0)";

        $stmt = $pdo->prepare($sql);

        // 5. Ejecutar la sentencia
        $stmt->execute([
            ':name' => $user_name,
            ':prod_id' => $producto_id,
            ':rating' => $calificacion,
            ':comment' => $comentario
        ]);

        // Limpia la bandera de reseña, permitiendo que el siguiente pedido active el modal.
        if (isset($_SESSION['producto_pendiente_reseña'])) {
            unset($_SESSION['producto_pendiente_reseña']);
        }

        // 6. Redirigir al usuario al índice con un mensaje de éxito
        header('Location: index.php?success=reseña_pendiente');
        exit();
    } catch (\PDOException $e) {
        error_log("Error al guardar reseña: " . $e->getMessage());
        header('Location: index.php?error=db_error_reseña');
        exit();
    }
} else {
    // Si alguien accede directamente, lo redirigimos
    header('Location: index.php');
    exit();
}
?>