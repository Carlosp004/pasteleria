<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: admin_clientes.php'); exit; }

// Obtener datos actuales
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute(['id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) die("Usuario no encontrado");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $rol = $_POST['rol'];
    $nueva_pass = $_POST['password'];

    try {
        if (!empty($nueva_pass)) {
            // SI escribió algo en password, la actualizamos
            $hash = password_hash($nueva_pass, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre_completo=:nom, email=:email, telefono=:tel, rol=:rol, password_hash=:pass WHERE id=:id";
            $params = [':nom'=>$nombre, ':email'=>$email, ':tel'=>$telefono, ':rol'=>$rol, ':pass'=>$hash, ':id'=>$id];
        } else {
            // SI NO escribió password, mantenemos la vieja
            $sql = "UPDATE usuarios SET nombre_completo=:nom, email=:email, telefono=:tel, rol=:rol WHERE id=:id";
            $params = [':nom'=>$nombre, ':email'=>$email, ':tel'=>$telefono, ':rol'=>$rol, ':id'=>$id];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        header('Location: admin_clientes.php?msg=actualizado');
        exit;

    } catch (PDOException $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Estilos consistentes */
        :root { --primary: #9e2a2b; --primary-dark: #540b0e; --bg-light: #fff8f0; --text: #3e2723; }
        * { box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: var(--bg-light); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        
        .form-card { background: white; padding: 40px; border-radius: 15px; width: 100%; max-width: 500px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        h1 { font-family: 'Playfair Display', serif; color: var(--primary); margin-top: 0; }
        
        label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--text); }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        
        .btn-save { background: var(--primary); color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; }
        .btn-save:hover { background: var(--primary-dark); }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

    <div class="form-card">
        <h1>Editar Usuario</h1>
        <?php if($error) echo "<p style='color:red'>$error</p>"; ?>

        <form method="POST">
            <label>Nombre Completo</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>">

            <label>Rol (Permisos)</label>
            <select name="rol">
                <option value="cliente" <?php echo $usuario['rol']=='cliente'?'selected':''; ?>>Cliente</option>
                <option value="staff" <?php echo $usuario['rol']=='staff'?'selected':''; ?>>Staff (Cocina)</option>
                <option value="admin" <?php echo $usuario['rol']=='admin'?'selected':''; ?>>Administrador</option>
            </select>

            <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                <label style="color: #666; font-size: 0.9rem;">Cambiar Contraseña (Opcional)</label>
                <input type="password" name="password" placeholder="Dejar vacío para no cambiar" style="margin-bottom: 0;">
            </div>

            <button type="submit" class="btn-save">Guardar Cambios</button>
            <a href="admin_clientes.php" class="btn-cancel">Cancelar</a>
        </form>
    </div>

</body>
</html>