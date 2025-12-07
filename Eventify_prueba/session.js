// session.js - Funciones de sesión compartidas
const SESSION_KEY = 'eventify_usuario';

// Obtener usuario actual
function getCurrentUser() {
    const data = localStorage.getItem(SESSION_KEY);
    return data ? JSON.parse(data) : null;
}

// Verificar si hay sesión
function isLoggedIn() {
    return getCurrentUser() !== null;
}

// Verificar tipo de usuario
function isArtista() {
    const user = getCurrentUser();
    return user && user.tipo_usuario === 'artista';
}

function isAdmin() {
    const user = getCurrentUser();
    return user && user.tipo_usuario === 'administrador';
}

function isCliente() {
    const user = getCurrentUser();
    return user && (!user.tipo_usuario || user.tipo_usuario === 'cliente');
}

// Cerrar sesión
function logout() {
    localStorage.removeItem(SESSION_KEY);
    window.location.href = 'index.html';
}

// Redirigir si no está logueado
function requireAuth(requiredType = null) {
    const user = getCurrentUser();
    
    if (!user) {
        alert('Debes iniciar sesión');
        window.location.href = 'login.html';
        return false;
    }
    
    if (requiredType && user.tipo_usuario !== requiredType) {
        alert(`Esta página es solo para ${requiredType}s`);
        window.location.href = user.tipo_usuario === 'artista' ? 'artista_dashboard.html' : 'cliente_dashboard.html';
        return false;
    }
    
    return true;
}