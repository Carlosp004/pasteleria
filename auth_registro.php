<?php
session_start();
require 'config/db.php';

header('Content-Type: application/json'); // Respondemos en JSON

$response = ['success' => false, 'message' => 'Error desconocido'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errores = [];

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $errores[] = "Completa los campos obligatorios.";
    }
    if ($password !== $confirm_password) {
        $errores[] = "Las contraseñas no coinciden.";
    }
    if (strlen($password) < 6) {
        $errores[] = "La contraseña es muy corta (mínimo 6).";
    }

    // Verificar email duplicado
    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->rowCount() > 0) {
            $errores[] = "Este correo ya está registrado.";
        }
    }

    if (empty($errores)) {
        try {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nombre_completo, email, password_hash, telefono, rol) 
                    VALUES (:nom, :email, :pass, :tel, 'cliente')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nombre,
                ':email' => $email,
                ':pass' => $pass_hash,
                ':tel' => $telefono
            ]);

            // ¡Éxito!
            $response = [
                'success' => true,
                'message' => 'Cuenta creada correctamente',
                'redirect' => 'login.php?registro=exito'
            ];

        } catch (PDOException $e) {
            $response = ['success' => false, 'message' => 'Error DB: ' . $e->getMessage()];
        }
    } else {
        $response = ['success' => false, 'message' => implode(" ", $errores)];
    }
}

echo json_encode($response);
?>