// usuarios_mock.js - Datos de prueba SIN base de datos
const usuariosDemo = [
    {
        id: 1,
        email: 'admin@eventify.com',
        password: 'admin123', // En producción NUNCA guardes así
        nombre: 'Administrador Demo',
        tipo_usuario: 'administrador',
        activo: true
    },
    {
        id: 2,
        email: 'cliente@test.com',
        password: 'cliente123',
        nombre: 'Cliente Demo',
        tipo_usuario: 'cliente',
        activo: true
    },
    {
        id: 3,
        email: 'artista@test.com',
        password: 'artista123',
        nombre: 'Artista Demo',
        tipo_usuario: 'artista',
        activo: true
    }
];

// Función para login tradicional
function loginTradicional(email, password) {
    const usuario = usuariosDemo.find(u => 
        u.email === email && u.password === password
    );
    
    if (usuario) {
        // Guardar en localStorage
        localStorage.setItem('usuario_tradicional', JSON.stringify({
            id: usuario.id,
            email: usuario.email,
            nombre: usuario.nombre,
            tipo_usuario: usuario.tipo_usuario
        }));
        
        return {
            success: true,
            usuario: usuario
        };
    }
    
    return {
        success: false,
        message: 'Credenciales incorrectas'
    };
}