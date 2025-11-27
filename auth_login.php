<?php
session_start();
require 'config/db.php'; // Tu archivo de conexión

header('Content-Type: application/json'); // Respondemos siempre en JSON

$response = ['success' => false, 'message' => 'Error desconocido'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos del Fetch de Javascript
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Por favor completa todos los campos']);
        exit;
    }

    try {
        // 1. Buscar usuario por email
        $stmt = $pdo->prepare("SELECT id, nombre_completo, password_hash, rol FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $username]);
        $user = $stmt->fetch();

        // 2. Verificar si existe y si la contraseña coincide
        // NOTA: password_verify compara el texto plano con el hash encriptado de la BD
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // 3. ¡Éxito! Creamos la sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre_completo'];
            $_SESSION['user_role'] = $user['rol'];

            // --- LÓGICA DE REDIRECCIÓN INTELIGENTE ---
            $destino = 'index.php'; // Por defecto, a la tienda

            // Si es parte del equipo (Admin o Staff), va a la cocina
            if ($user['rol'] === 'admin' || $user['rol'] === 'staff') {
                $destino = 'dashboard.php'; // O dashboard.php, lo que prefieras admin_pedidos.php
            } 
            
            // (Opcional) Si venía del checkout, podríamos mandarlo de vuelta allá.
            // Por ahora lo dejamos simple: Clientes al Home.

            $response = [
                'success' => true, 
                'message' => '¡Qué gusto verte de nuevo!',
                'redirect' => $destino 
            ];



        } else {
            $response = ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
        }

    } catch (Exception $e) {
        $response = ['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()];
    }
}

echo json_encode($response);
?>