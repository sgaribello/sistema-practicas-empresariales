<?php
/**
 * Middleware de Autenticación
 */
class AuthMiddleware {
    
    /**
     * Verificar si el usuario está autenticado
     */
    public static function checkAuth() {
        session_start();
        
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'No autenticado. Por favor inicie sesión.'
            ]);
            exit();
        }
        
        // Verificar tiempo de sesión
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            session_unset();
            session_destroy();
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Sesión expirada. Por favor inicie sesión nuevamente.'
            ]);
            exit();
        }
        
        $_SESSION['last_activity'] = time();
        return true;
    }
    
    /**
     * Verificar permisos de rol
     */
    public static function checkRole($rolesPermitidos) {
        self::checkAuth();
        
        if (!in_array($_SESSION['rol_nombre'], $rolesPermitidos)) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'No tiene permisos para acceder a este recurso.'
            ]);
            exit();
        }
        
        return true;
    }
    
    /**
     * Obtener usuario actual
     */
    public static function getCurrentUser() {
        self::checkAuth();
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'nombre' => $_SESSION['nombre'],
            'apellido' => $_SESSION['apellido'],
            'rol_id' => $_SESSION['rol_id'],
            'rol_nombre' => $_SESSION['rol_nombre']
        ];
    }
}
