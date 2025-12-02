<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Controlador de Estudiantes
 */
class EstudianteController {
    private $estudianteModel;
    
    public function __construct() {
        $this->estudianteModel = new Estudiante();
    }
    
    /**
     * Obtener perfil del estudiante actual
     */
    public function obtenerPerfil() {
        AuthMiddleware::checkAuth();
        
        try {
            $currentUser = AuthMiddleware::getCurrentUser();
            $estudiante = $this->estudianteModel->obtenerPorUsuario($currentUser['id']);
            
            if (!$estudiante) {
                Helper::sendResponse(false, 'Perfil de estudiante no encontrado', null, 404);
            }
            
            // Eliminar datos sensibles
            unset($estudiante['password_hash']);
            
            Helper::sendResponse(true, 'Perfil obtenido', ['estudiante' => $estudiante]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al obtener perfil: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Actualizar perfil del estudiante
     */
    public function actualizarPerfil() {
        AuthMiddleware::checkAuth();
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $currentUser = AuthMiddleware::getCurrentUser();
            
            $estudiante = $this->estudianteModel->obtenerPorUsuario($currentUser['id']);
            
            if (!$estudiante) {
                Helper::sendResponse(false, 'Estudiante no encontrado', null, 404);
            }
            
            // Actualizar estudiante
            $this->estudianteModel->actualizar($estudiante['id_estudiante'], $data);
            
            // Actualizar usuario
            $usuarioModel = new Usuario();
            $usuarioModel->actualizar($currentUser['id'], [
                'nombre' => $data['nombre'] ?? null,
                'apellido' => $data['apellido'] ?? null,
                'telefono' => $data['telefono'] ?? null
            ]);
            
            // Log de auditoría
            Helper::logAuditoria($currentUser['id'], 'update_profile', 'estudiantes', $estudiante['id_estudiante']);
            
            Helper::sendResponse(true, 'Perfil actualizado exitosamente');
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al actualizar perfil: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Obtener postulaciones del estudiante
     */
    public function obtenerPostulaciones() {
        AuthMiddleware::checkAuth();
        
        try {
            $currentUser = AuthMiddleware::getCurrentUser();
            $estudiante = $this->estudianteModel->obtenerPorUsuario($currentUser['id']);
            
            if (!$estudiante) {
                Helper::sendResponse(false, 'Estudiante no encontrado', null, 404);
            }
            
            $postulaciones = $this->estudianteModel->obtenerPostulaciones($estudiante['id_estudiante']);
            
            Helper::sendResponse(true, 'Postulaciones obtenidas', ['postulaciones' => $postulaciones]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al obtener postulaciones: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Postular a una vacante (RF04)
     */
    public function postularVacante() {
        AuthMiddleware::checkAuth();
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $currentUser = AuthMiddleware::getCurrentUser();
            
            if (empty($data['id_vacante'])) {
                Helper::sendResponse(false, 'ID de vacante requerido', null, 400);
            }
            
            $estudiante = $this->estudianteModel->obtenerPorUsuario($currentUser['id']);
            
            if (!$estudiante) {
                Helper::sendResponse(false, 'Estudiante no encontrado', null, 404);
            }
            
            // Crear postulación
            $postulacionModel = new Postulacion();
            $postulacionId = $postulacionModel->crear([
                'id_estudiante' => $estudiante['id_estudiante'],
                'id_vacante' => $data['id_vacante'],
                'carta_presentacion' => $data['carta_presentacion'] ?? null
            ]);
            
            // Log de auditoría
            Helper::logAuditoria($currentUser['id'], 'postular_vacante', 'postulaciones', $postulacionId);
            
            Helper::sendResponse(true, 'Postulación enviada exitosamente', [
                'postulacion_id' => $postulacionId
            ], 201);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, $e->getMessage(), null, 400);
        }
    }
}

// Manejo de la solicitud
$controller = new EstudianteController();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    if ($action === 'perfil') {
        $controller->obtenerPerfil();
    } elseif ($action === 'postulaciones') {
        $controller->obtenerPostulaciones();
    } else {
        Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} elseif ($method === 'PUT' || $method === 'POST') {
    if ($action === 'perfil' || $action === 'actualizar') {
        $controller->actualizarPerfil();
    } elseif ($action === 'postular') {
        $controller->postularVacante();
    } else {
        Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} else {
    Helper::sendResponse(false, 'Método no permitido', null, 405);
}
