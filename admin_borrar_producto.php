<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // A. Primero obtenemos el nombre de la imagen para borrarla del disco
        $stmt = $pdo->prepare("SELECT imagen_principal FROM productos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $producto = $stmt->fetch();

        if ($producto) {
            // Borrar archivo físico si existe
            $ruta_imagen = 'uploads/' . $producto['imagen_principal'];
            if (file_exists($ruta_imagen) && !empty($producto['imagen_principal'])) {
                unlink($ruta_imagen); // <--- Esto borra el archivo
            }

            // B. Ahora sí, borramos de la base de datos
            $stmtDelete = $pdo->prepare("DELETE FROM productos WHERE id = :id");
            $stmtDelete->execute(['id' => $id]);
        }

        // Redirigir con mensaje
        header('Location: admin_productos.php?msg=borrado');
        exit;

    } catch (PDOException $e) {
        die("Error al borrar: " . $e->getMessage());
    }
} else {
    header('Location: admin_productos.php');
}
?>