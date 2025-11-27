<?php

session_start();
require 'config/db.php';

// Validación básica
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Recibir datos del usuario
$usuario_id = $_SESSION['user_id'];
$producto_id = $_POST['producto_id'];
$cantidad = $_POST['cantidad'];
$tipo_entrega = $_POST['tipo_entrega'];

// Operador ternario: Si es delivery, toma la dirección, si no, es NULL
$direccion = ($tipo_entrega === 'delivery') ? $_POST['direccion_envio'] : null;

$metodo_pago = $_POST['metodo_pago'];
$notas = $_POST['notas'];

// --- AQUÍ ESTÁ LA CORRECCIÓN CLAVE ---
// 1. Recibimos fecha y hora por separado (porque así se llaman en el checkout.php)
$fecha_dia = $_POST['fecha_dia'];           // Ej: "2025-11-21"
$hora_seleccionada = $_POST['hora_seleccionada']; // Ej: "14:00" ó "10:00 - 12:00"
// 2. Limpiamos la hora (si es rango "10:00 - 12:00", nos quedamos con los primeros 5 caracteres "10:00")
$hora_limpia = substr($hora_seleccionada, 0, 5);

// 3. Creamos la fecha final compatible con MySQL (YYYY-MM-DD HH:MM:SS)
$fecha_entrega_final = $fecha_dia . ' ' . $hora_limpia . ':00';

// Si es delivery, agregamos el rango completo a las notas para que el chef sepa
if ($tipo_entrega === 'delivery') {
    $notas .= " | Horario preferido: " . $hora_seleccionada;
}
// ---------------------------------------
// Validar Stock y Precio
$stmt = $pdo->prepare("SELECT precio, stock FROM productos WHERE id = :id");
$stmt->execute(['id' => $producto_id]);
$prod_db = $stmt->fetch();

if (!$prod_db || $prod_db['stock'] < $cantidad) {
    die("Error: Stock insuficiente o producto no encontrado.");
}

$precio_unitario = $prod_db['precio'];
$total = $precio_unitario * $cantidad;
$codigo_pedido = 'PED-' . strtoupper(uniqid());

try {
    $pdo->beginTransaction();

    // Insertar Pedido
    // Fíjate que en el execute usamos ':fecha' => $fecha_entrega_final
    $sql_pedido = "INSERT INTO pedidos (usuario_id, codigo_pedido, total, estado, tipo_entrega, direccion_envio, metodo_pago, fecha_entrega, notas_cliente) 
                   VALUES (:uid, :cod, :total, 'pendiente', :tipo, :dir, :pago, :fecha, :notas)";

    $stmt = $pdo->prepare($sql_pedido);
    $stmt->execute([
        ':uid' => $usuario_id,
        ':cod' => $codigo_pedido,
        ':total' => $total,
        ':tipo' => $tipo_entrega,
        ':dir' => $direccion,
        ':pago' => $metodo_pago,
        ':fecha' => $fecha_entrega_final, // <--- Aquí usamos la fecha combinada
        ':notas' => $notas
    ]);

    $pedido_id = $pdo->lastInsertId();

    // Insertar Detalle
    $sql_detalle = "INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal) 
                    VALUES (:pid, :prod_id, :cant, :precio, :subtotal)";

    $stmt = $pdo->prepare($sql_detalle);
    $stmt->execute([
        ':pid' => $pedido_id,
        ':prod_id' => $producto_id,
        ':cant' => $cantidad,
        ':precio' => $precio_unitario,
        ':subtotal' => $total
    ]);

    // Actualizar Stock
    $sql_stock = "UPDATE productos SET stock = stock - :cant WHERE id = :id";
    $stmt = $pdo->prepare($sql_stock);
    $stmt->execute([':cant' => $cantidad, ':id' => $producto_id]);

    $pdo->commit();

    // Mensaje de Éxito
    header("Location: confirmacion.php?codigo=$codigo_pedido&producto_id=$producto_id");
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die("Error en el sistema: " . $e->getMessage());
}
?>