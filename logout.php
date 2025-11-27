<?php
// 1. Iniciamos la sesión (para saber cuál destruir)
session_start();

// 2. Destruimos todas las variables de sesión ($_SESSION['user_id'], etc.)
$_SESSION = array();

// 3. Si se desea destruir la sesión completamente, borre también la cookie de sesión.
// Esto destruirá la sesión, y no la información de la sesión.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finalmente, destruimos la sesión.
session_destroy();

// 5. Redirigimos al Login con un mensaje (opcional) o directo
// Te enviaré al login para que veas que ya no puedes entrar al admin sin clave
header("Location: login.php");
exit;
?>