<?php
// backend/login.php
require_once 'config.php';

// Obtener datos JSON del request
$data = json_decode(file_get_contents('php://input'), true);

// Validar datos recibidos
if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Email y contraseña son requeridos'
    ]);
    exit;
}

$email = trim($data['email']);
$password = $data['password'];

// Validaciones básicas
if (empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Email y contraseña son requeridos'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Email inválido'
    ]);
    exit;
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Error de conexión a la base de datos');
    }
    
    // Buscar usuario por email
    $stmt = $conn->prepare("
        SELECT id, nombre, email, password, tipo_usuario, activo
        FROM usuarios
        WHERE email = ?
    ");
    
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        echo json_encode([
            'success' => false,
            'message' => 'Credenciales incorrectas'
        ]);
        exit;
    }
    
    // Verificar si el usuario está activo
    if ($usuario['activo'] != 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Usuario inactivo. Contacte al administrador'
        ]);
        exit;
    }
    
    // Verificar contraseña
    if (!password_verify($password, $usuario['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Credenciales incorrectas'
        ]);
        exit;
    }
    
    // Actualizar último acceso
    $stmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
    $stmt->execute([$usuario['id']]);
    
    // Crear sesión
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];
    
    echo json_encode([
        'success' => true,
        'message' => 'Inicio de sesión exitoso',
        'usuario' => [
            'id' => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'email' => $usuario['email']
        ],
        'rol' => $usuario['tipo_usuario']
    ]);
    
} catch (Exception $e) {
    error_log("Error en login: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error al iniciar sesión'
    ]);
}
?>