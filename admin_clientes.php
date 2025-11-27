<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

// 2. Obtener Usuarios
try {
    $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    $usuarios = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* --- ESTILOS (Mismos que el resto del Admin) --- */
        :root { --primary: #9e2a2b; --primary-dark: #540b0e; --accent: #e09f3e; --bg-light: #fff8f0; --text: #3e2723; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-light); color: var(--text); display: flex; min-height: 100vh; }

        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 20px; position: fixed; height: 100%; }
        .brand { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; margin-bottom: 40px; color: var(--accent); }
        .menu-item { display: block; padding: 15px; color: rgba(255,255,255,0.8); text-decoration: none; margin-bottom: 5px; border-radius: 10px; transition: 0.3s; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,0.15); color: white; border-left: 4px solid var(--accent); }
        
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }

        h1 { font-family: 'Playfair Display', serif; color: var(--primary); margin-bottom: 30px; }

        .table-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--primary); color: white; padding: 15px; text-align: left; font-weight: 500; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background-color: #fffbf7; }

        /* Badges de Rol */
        .role-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
        .role-admin { background: #2d3436; color: white; }
        .role-staff { background: #6c5ce7; color: white; }
        .role-cliente { background: #e0f2f1; color: #00695c; }

        /* Botones Acción */
        .btn-icon { text-decoration: none; padding: 8px; border-radius: 5px; font-size: 1.1rem; transition: 0.2s; display: inline-block; }
        .btn-edit:hover { background: #e3f2fd; }
        .btn-del:hover { background: #ffebee; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <a href="index.php" target="_blank" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px; width: 100%;">
                <span>🧁</span> Pastelería
            </a>
        </div>
        <nav>
            <a href="dashboard.php" class="menu-item">Inicio / Resumen</a>
            <a href="admin_productos.php" class="menu-item">📦 Mis Productos</a>
            <a href="admin_pedidos.php" class="menu-item">📋 Pedidos</a>
            <a href="admin_clientes.php" class="menu-item active">👥 Clientes</a>
            <a href="admin_testimonios.php" class="menu-item">🌟 Reseñas</a>
            <a href="#" class="menu-item" style="margin-top: 50px;">⚙️ Configuración</a>
            <a href="logout.php" class="menu-item">🚪 Cerrar Sesión</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Directorio de Usuarios</h1>

        <?php if(isset($_GET['msg'])): ?>
            <div id="alertBox" style="padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: bold; text-align: center; transition: opacity 0.5s ease;">
                <?php 
                    if($_GET['msg'] == 'actualizado') echo '<div style="background:#e3f2fd; color:#1565c0; border:1px solid #bbdefb; padding:10px; border-radius:8px;">✏️ Usuario actualizado.</div>';
                    if($_GET['msg'] == 'borrado') echo '<div style="background:#ffebee; color:#c62828; border:1px solid #ffcdd2; padding:10px; border-radius:8px;">🗑️ Usuario eliminado.</div>';
                    if($_GET['msg'] == 'error_fk') echo '<div style="background:#fff3e0; color:#e65100; border:1px solid #ffe0b2; padding:10px; border-radius:8px;">⚠️ No se puede borrar: Este usuario tiene pedidos registrados.</div>';
                ?>
            </div>
            <script>setTimeout(()=>{document.getElementById('alertBox').style.opacity='0';setTimeout(()=>{document.getElementById('alertBox').remove();window.history.replaceState(null,null,window.location.pathname);},500);},5000);</script>
        <?php endif; ?>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Contacto</th>
                        <th>Rol</th>
                        <th>Registrado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $u): ?>
                        <tr>
                            <td>#<?php echo $u['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($u['nombre_completo']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($u['email']); ?><br>
                                <small style="color:#888;"><?php echo htmlspecialchars($u['telefono']); ?></small>
                            </td>
                            <td>
                                <span class="role-badge role-<?php echo $u['rol']; ?>">
                                    <?php echo ucfirst($u['rol']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($u['fecha_registro'])); ?></td>
                            <td>
                                <a href="admin_editar_cliente.php?id=<?php echo $u['id']; ?>" class="btn-icon btn-edit" title="Editar">✏️</a>
                                
                                <?php if($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="admin_borrar_cliente.php?id=<?php echo $u['id']; ?>" 
                                       class="btn-icon btn-del" 
                                       style="color: #c62828;" 
                                       title="Borrar"
                                       onclick="return confirm('¿Seguro? Si tiene pedidos, no se podrá borrar.');">🗑️</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>