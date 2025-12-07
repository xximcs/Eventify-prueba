<?php
// backend/verificar_sesion.php
require_once 'config.php';

// Verificar si hay una sesión activa
if (isset($_SESSION['usuario_id'])) {
    echo json_encode([
        'success' => true,
        'usuario_id' => $_SESSION['usuario_id'],
        'nombre' => $_SESSION['nombre'],
        'email' => $_SESSION['email'],
        'tipo_usuario' => $_SESSION['tipo_usuario']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No hay sesión activa'
    ]);
}
?>