<?php
// backend/registro_google.php
require_once 'config.php';

// Obtener datos JSON del request
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['credential'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Credencial de Google no proporcionada'
    ]);
    exit;
}

$credential = $data['credential'];
$tipo_usuario = isset($data['tipo_usuario']) ? $data['tipo_usuario'] : 'cliente';

try {
    // Verificar el token de Google
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . $credential;
    $response = file_get_contents($url);
    $google_data = json_decode($response, true);
    
    if (!isset($google_data['email'])) {
        throw new Exception('Token de Google inválido');
    }
    
    // Verificar que el token es para nuestra aplicación
    if ($google_data['aud'] !== GOOGLE_CLIENT_ID) {
        throw new Exception('Token no válido para esta aplicación');
    }
    
    $email = $google_data['email'];
    $nombre = $google_data['name'] ?? '';
    $google_id = $google_data['sub'];
    
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception('Error de conexión a la base de datos');
    }
    
    // Verificar si el usuario ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? OR google_id = ?");
    $stmt->execute([$email, $google_id]);
    
    if ($stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'El usuario ya está registrado. Por favor inicie sesión.'
        ]);
        exit;
    }
    
    // Iniciar transacción
    $conn->beginTransaction();
    
    // Insertar nuevo usuario
    $stmt = $conn->prepare("
        INSERT INTO usuarios (
            nombre, email, google_id, tipo_usuario, fecha_registro, activo
        ) VALUES (?, ?, ?, ?, NOW(), 1)
    ");
    
    $stmt->execute([$nombre, $email, $google_id, $tipo_usuario]);
    $usuario_id = $conn->lastInsertId();
    
    // Commit transacción
    $conn->commit();
    
    // Crear sesión
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['email'] = $email;
    $_SESSION['tipo_usuario'] = $tipo_usuario;
    
    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado exitosamente',
        'usuario_id' => $usuario_id,
        'rol' => $tipo_usuario,
        'redirect' => $tipo_usuario === 'artista' ? 'artista_dashboard.html' : 'cliente_dashboard.html'
    ]);
    
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    error_log("Error en registro con Google: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error al registrar usuario con Google: ' . $e->getMessage()
    ]);
}
?>