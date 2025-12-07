<?php
// backend/registro.php
require_once 'config.php';

// Obtener datos JSON del request
$data = json_decode(file_get_contents('php://input'), true);

// Validar datos recibidos
if (!isset($data['nombre']) || !isset($data['email']) || !isset($data['password']) || !isset($data['tipo_usuario'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Datos incompletos'
    ]);
    exit;
}

$nombre = trim($data['nombre']);
$email = trim($data['email']);
$password = $data['password'];
$tipo_usuario = $data['tipo_usuario'];

// Validaciones
if (empty($nombre) || empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Todos los campos son requeridos'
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

if (strlen($password) < 6) {
    echo json_encode([
        'success' => false,
        'message' => 'La contraseña debe tener al menos 6 caracteres'
    ]);
    exit;
}

if (!in_array($tipo_usuario, ['cliente', 'artista', 'administrador'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Tipo de usuario inválido'
    ]);
    exit;
}

try {
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Error de conexión a la base de datos');
    }
    
    // Verificar si el email ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'El email ya está registrado'
        ]);
        exit;
    }
    
    // Hashear password
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    // Insertar usuario
    $stmt = $conn->prepare("
        INSERT INTO usuarios (nombre, email, password, tipo_usuario, fecha_registro, activo)
        VALUES (?, ?, ?, ?, NOW(), 1)
    ");
    
    $stmt->execute([$nombre, $email, $password_hash, $tipo_usuario]);
    $usuario_id = $conn->lastInsertId();
    
    // Crear sesión
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['email'] = $email;
    $_SESSION['tipo_usuario'] = $tipo_usuario;
    
    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado exitosamente',
        'usuario_id' => $usuario_id,
        'rol' => $tipo_usuario
    ]);
    
} catch (Exception $e) {
    error_log("Error en registro: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error al registrar usuario: ' . $e->getMessage()
    ]);
}
?>