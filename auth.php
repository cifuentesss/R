<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
require_once __DIR__ . '/db.php';

/**
 * Redirige al usuario a una URL interna.
 *
 * @param string $url URL de destino relativa al sitio.
 * @return void
 */
function redirectTo($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * Indica si el usuario ya inició sesión.
 *
 * @return bool True cuando la sesión contiene datos del usuario.
 */
function isLoggedIn()
{
    return !empty($_SESSION['user']);
}

/**
 * Requiere autenticación activa para acceder a la página.
 *
 * Redirige al formulario de login si no hay sesión activa.
 *
 * @return void
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        redirectTo('login.php');
    }
}

/**
 * Intenta autenticar un usuario con correo y contraseña.
 *
 * @param string $correo Correo del usuario.
 * @param string $password Contraseña en texto plano.
 * @return bool True si la autenticación fue exitosa.
 */
function loginUser($correo, $password)
{
    global $pdo;

    $sql = 'SELECT id_usuario, nombre, correo, rol, estado FROM usuarios WHERE correo = ? AND password = SHA2(?, 256) AND estado = "activo" LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$correo, $password]);
    $user = $stmt->fetch();

    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

/**
 * Cierra la sesión del usuario actual y limpia cookies.
 *
 * @return void
 */
function logoutUser()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Obtiene los datos del usuario actualmente autenticado.
 *
 * @return array|null Información del usuario o null si no hay sesión.
 */
function currentUser()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Determina si el usuario autenticado tiene permisos de administrador.
 *
 * @return bool True si el rol es root o admin.
 */
function isAdmin()
{
    $user = currentUser();
    return $user && in_array($user['rol'], ['root', 'admin'], true);
}

