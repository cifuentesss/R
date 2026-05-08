<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
require_once __DIR__ . '/auth.php';

/**
 * Establece un mensaje de notificación temporal en sesión.
 *
 * @param string $type Tipo de mensaje (success|error).
 * @param string $message Mensaje descriptivo para el usuario.
 * @return void
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Recupera y elimina el mensaje temporal de sesión.
 *
 * @return array|null El mensaje si existe o null si no hay ninguno.
 */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    if (isset($_SESSION['flash'])) {
        unset($_SESSION['flash']);
    }
    return $flash;
}

/**
 * Genera el HTML del mensaje flash para mostrarlo en pantalla.
 *
 * @return string HTML seguro del mensaje o cadena vacía si no hay mensaje.
 */
function renderFlash(): string
{
    $flash = getFlash();
    if (!$flash) {
        return '';
    }

    $class = $flash['type'] === 'error' ? 'alert error' : 'alert success';
    return sprintf('<div class="%s">%s</div>', $class, htmlspecialchars($flash['message']));
}

/**
 * Obtiene un valor anterior de formulario para mantener campos rellenados.
 *
 * @param string $name Nombre del campo de formulario.
 * @param mixed $default Valor por defecto si no existe el campo.
 * @return string Valor seguro para salida en HTML.
 */
function old(string $name, $default = '')
{
    if (isset($_POST[$name])) {
        return htmlspecialchars($_POST[$name]);
    }
    return htmlspecialchars($default);
}

/**
 * Valida el token CSRF enviado por formulario.
 *
 * @return bool True si el token es válido.
 */
function validateCsrf(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/**
 * Marca la opción seleccionada en un select HTML.
 *
 * @param mixed $value Valor de la opción actual.
 * @param mixed $selected Valor seleccionado esperado.
 * @return string Retorna 'selected' cuando coinciden.
 */
function selectedOption($value, $selected): string
{
    return ((string) $value === (string) $selected) ? 'selected' : '';
}

