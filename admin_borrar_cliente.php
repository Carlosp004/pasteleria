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

    // Evitar suicidio digital (Borrarse a uno mismo)
    if ($id == $_SESSION['user_id']) {
        die("No puedes borrar tu propia cuenta mientras estás logueado.");
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        // Si funcionó
        header('Location: admin_clientes.php?msg=borrado');
        exit;

    } catch (PDOException $e) {
        // Código 23000 = Violación de llave foránea (Tiene pedidos)
        if ($e->getCode() == '23000') {
            header('Location: admin_clientes.php?msg=error_fk');
            exit;
        } else {
            die("Error DB: " . $e->getMessage());
        }
    }
}
?>