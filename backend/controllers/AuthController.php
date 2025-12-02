<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Controlador de Autenticación
 */
class AuthController {
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
    }
    
    /**
     * Iniciar sesión
     */
    public function login() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar datos
            if (empty($data['email']) || empty($data['password'])) {
                Helper::sendResponse(false, 'Email y contraseña son requeridos', null, 400);
            }
            
            // Validar email
            if (!Helper::validateEmail($data['email'])) {
                Helper::sendResponse(false, 'Email inválido', null, 400);
            }
            
            // Buscar usuario
            $usuario = $this->usuarioModel->obtenerPorEmail($data['email']);
            
            if (!$usuario) {
                Helper::sendResponse(false, 'Credenciales incorrectas', null, 401);
            }
            
            // Verificar contraseña
            if (!Helper::verifyPassword($data['password'], $usuario['password_hash'])) {
                Helper::sendResponse(false, 'Credenciales incorrectas', null, 401);
            }
            
            // Verificar estado del usuario
            if ($usuario['estado'] !== 'activo') {
                Helper::sendResponse(false, 'Usuario inactivo. Contacte al administrador.', null, 403);
            }
            
            // Iniciar sesión
            session_start();
            $_SESSION['user_id'] = $usuario['id_usuario'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['apellido'] = $usuario['apellido'];
            $_SESSION['rol_id'] = $usuario['id_rol'];
            $_SESSION['rol_nombre'] = $usuario['nombre_rol'];
            $_SESSION['last_activity'] = time();
            
            // Actualizar último acceso
            $this->usuarioModel->actualizarUltimoAcceso($usuario['id_usuario']);
            
            // Log de auditoría
            Helper::logAuditoria($usuario['id_usuario'], 'login', 'usuarios', $usuario['id_usuario']);
            
            // Respuesta exitosa
            Helper::sendResponse(true, 'Inicio de sesión exitoso', [
                'usuario' => [
                    'id' => $usuario['id_usuario'],
                    'email' => $usuario['email'],
                    'nombre' => $usuario['nombre'],
                    'apellido' => $usuario['apellido'],
                    'rol' => $usuario['nombre_rol']
                ]
            ]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al iniciar sesión: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        session_start();
        
        if (isset($_SESSION['user_id'])) {
            Helper::logAuditoria($_SESSION['user_id'], 'logout', 'usuarios', $_SESSION['user_id']);
        }
        
        session_unset();
        session_destroy();
        
        Helper::sendResponse(true, 'Sesión cerrada exitosamente');
    }
    
    /**
     * Registrar nuevo usuario
     */
    public function register() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar datos requeridos
            $required = ['email', 'password', 'nombre', 'apellido', 'tipo_usuario'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    Helper::sendResponse(false, "El campo $field es requerido", null, 400);
                }
            }
            
            // Validar email
            if (!Helper::validateEmail($data['email'])) {
                Helper::sendResponse(false, 'Email inválido', null, 400);
            }
            
            // Validar contraseña
            if (!Helper::validatePassword($data['password'])) {
                Helper::sendResponse(false, 'La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres', null, 400);
            }
            
            // Verificar si el email ya existe
            if ($this->usuarioModel->obtenerPorEmail($data['email'])) {
                Helper::sendResponse(false, 'El email ya está registrado', null, 409);
            }
            
            // Determinar rol según tipo de usuario
            $roleMap = [
                'estudiante' => 5,
                'empresa' => 6,
                'docente' => 3
            ];
            
            $rolId = $roleMap[$data['tipo_usuario']] ?? 5;
            
            // Crear usuario
            $userId = $this->usuarioModel->crear([
                'email' => $data['email'],
                'password' => $data['password'],
                'id_rol' => $rolId,
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'telefono' => $data['telefono'] ?? null
            ]);
            
            // Si es estudiante, crear perfil de estudiante
            if ($data['tipo_usuario'] === 'estudiante' && isset($data['codigo_estudiante'])) {
                $estudianteModel = new Estudiante();
                $estudianteModel->crear([
                    'id_usuario' => $userId,
                    'codigo_estudiante' => $data['codigo_estudiante'],
                    'carrera' => $data['carrera'] ?? '',
                    'nivel_academico' => $data['nivel_academico'] ?? 'pregrado',
                    'semestre' => $data['semestre'] ?? null
                ]);
            }
            
            // Log de auditoría
            Helper::logAuditoria($userId, 'register', 'usuarios', $userId, null, ['email' => $data['email']]);
            
            Helper::sendResponse(true, 'Usuario registrado exitosamente', [
                'user_id' => $userId
            ], 201);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al registrar usuario: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Verificar sesión actual
     */
    public function checkSession() {
        session_start();
        
        if (!isset($_SESSION['user_id'])) {
            Helper::sendResponse(false, 'No hay sesión activa', null, 401);
        }
        
        // Verificar tiempo de sesión
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            session_unset();
            session_destroy();
            Helper::sendResponse(false, 'Sesión expirada', null, 401);
        }
        
        $_SESSION['last_activity'] = time();
        
        Helper::sendResponse(true, 'Sesión activa', [
            'usuario' => [
                'id' => $_SESSION['user_id'],
                'email' => $_SESSION['email'],
                'nombre' => $_SESSION['nombre'],
                'apellido' => $_SESSION['apellido'],
                'rol' => $_SESSION['rol_nombre']
            ]
        ]);
    }
    
    /**
     * Cambiar contraseña
     */
    public function changePassword() {
        AuthMiddleware::checkAuth();
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $currentUser = AuthMiddleware::getCurrentUser();
            
            if (empty($data['current_password']) || empty($data['new_password'])) {
                Helper::sendResponse(false, 'Contraseñas requeridas', null, 400);
            }
            
            // Obtener usuario actual
            $usuario = $this->usuarioModel->obtenerPorId($currentUser['id']);
            
            // Verificar contraseña actual
            if (!Helper::verifyPassword($data['current_password'], $usuario['password_hash'])) {
                Helper::sendResponse(false, 'Contraseña actual incorrecta', null, 401);
            }
            
            // Validar nueva contraseña
            if (!Helper::validatePassword($data['new_password'])) {
                Helper::sendResponse(false, 'La nueva contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres', null, 400);
            }
            
            // Cambiar contraseña
            $this->usuarioModel->cambiarPassword($currentUser['id'], $data['new_password']);
            
            // Log de auditoría
            Helper::logAuditoria($currentUser['id'], 'change_password', 'usuarios', $currentUser['id']);
            
            Helper::sendResponse(true, 'Contraseña actualizada exitosamente');
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al cambiar contraseña: ' . $e->getMessage(), null, 500);
        }
    }
}

// Manejo de la solicitud
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AuthController();
    
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'login':
            $controller->login();
            break;
        case 'register':
            $controller->register();
            break;
        case 'logout':
            $controller->logout();
            break;
        case 'change-password':
            $controller->changePassword();
            break;
        default:
            Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'check') {
    $controller = new AuthController();
    $controller->checkSession();
} else {
    Helper::sendResponse(false, 'Método no permitido', null, 405);
}
