<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Controlador de Vacantes
 */
class VacanteController {
    private $vacanteModel;
    
    public function __construct() {
        $this->vacanteModel = new Vacante();
    }
    
    /**
     * Listar vacantes disponibles (RF03)
     */
    public function listar() {
        try {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : ITEMS_PER_PAGE;
            
            $filtros = [];
            if (isset($_GET['ciudad'])) $filtros['ciudad'] = $_GET['ciudad'];
            if (isset($_GET['area'])) $filtros['area'] = $_GET['area'];
            if (isset($_GET['modalidad'])) $filtros['modalidad'] = $_GET['modalidad'];
            
            $vacantes = $this->vacanteModel->listarDisponibles($filtros, $page, $limit);
            
            Helper::sendResponse(true, 'Vacantes obtenidas', ['vacantes' => $vacantes]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al obtener vacantes: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Obtener detalle de vacante
     */
    public function obtenerDetalle() {
        try {
            if (!isset($_GET['id'])) {
                Helper::sendResponse(false, 'ID de vacante requerido', null, 400);
            }
            
            $vacante = $this->vacanteModel->obtenerPorId($_GET['id']);
            
            if (!$vacante) {
                Helper::sendResponse(false, 'Vacante no encontrada', null, 404);
            }
            
            Helper::sendResponse(true, 'Vacante obtenida', ['vacante' => $vacante]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al obtener vacante: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Crear nueva vacante
     */
    public function crear() {
        AuthMiddleware::checkRole(['Empresa', 'Coordinador', 'Administrador']);
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar datos requeridos
            $required = ['id_empresa', 'titulo', 'descripcion'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    Helper::sendResponse(false, "El campo $field es requerido", null, 400);
                }
            }
            
            $vacanteId = $this->vacanteModel->crear($data);
            
            // Log de auditoría
            $currentUser = AuthMiddleware::getCurrentUser();
            Helper::logAuditoria($currentUser['id'], 'crear_vacante', 'vacantes', $vacanteId);
            
            Helper::sendResponse(true, 'Vacante creada exitosamente', [
                'vacante_id' => $vacanteId
            ], 201);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al crear vacante: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Actualizar vacante
     */
    public function actualizar() {
        AuthMiddleware::checkRole(['Empresa', 'Coordinador', 'Administrador']);
        
        try {
            if (!isset($_GET['id'])) {
                Helper::sendResponse(false, 'ID de vacante requerido', null, 400);
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            $this->vacanteModel->actualizar($_GET['id'], $data);
            
            // Log de auditoría
            $currentUser = AuthMiddleware::getCurrentUser();
            Helper::logAuditoria($currentUser['id'], 'actualizar_vacante', 'vacantes', $_GET['id']);
            
            Helper::sendResponse(true, 'Vacante actualizada exitosamente');
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al actualizar vacante: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Aprobar vacante (Coordinador)
     */
    public function aprobar() {
        AuthMiddleware::checkRole(['Coordinador', 'Administrador']);
        
        try {
            if (!isset($_GET['id'])) {
                Helper::sendResponse(false, 'ID de vacante requerido', null, 400);
            }
            
            $this->vacanteModel->aprobar($_GET['id']);
            
            // Log de auditoría
            $currentUser = AuthMiddleware::getCurrentUser();
            Helper::logAuditoria($currentUser['id'], 'aprobar_vacante', 'vacantes', $_GET['id']);
            
            Helper::sendResponse(true, 'Vacante aprobada exitosamente');
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al aprobar vacante: ' . $e->getMessage(), null, 500);
        }
    }
    
    /**
     * Obtener postulaciones de una vacante
     */
    public function obtenerPostulaciones() {
        AuthMiddleware::checkRole(['Empresa', 'Coordinador', 'Administrador']);
        
        try {
            if (!isset($_GET['id'])) {
                Helper::sendResponse(false, 'ID de vacante requerido', null, 400);
            }
            
            $postulaciones = $this->vacanteModel->obtenerPostulaciones($_GET['id']);
            
            Helper::sendResponse(true, 'Postulaciones obtenidas', ['postulaciones' => $postulaciones]);
            
        } catch (Exception $e) {
            Helper::sendResponse(false, 'Error al obtener postulaciones: ' . $e->getMessage(), null, 500);
        }
    }
}

// Manejo de la solicitud
$controller = new VacanteController();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    if ($action === 'listar' || $action === '') {
        $controller->listar();
    } elseif ($action === 'detalle') {
        $controller->obtenerDetalle();
    } elseif ($action === 'postulaciones') {
        $controller->obtenerPostulaciones();
    } else {
        Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} elseif ($method === 'POST') {
    if ($action === 'crear') {
        $controller->crear();
    } elseif ($action === 'aprobar') {
        $controller->aprobar();
    } else {
        Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} elseif ($method === 'PUT') {
    if ($action === 'actualizar') {
        $controller->actualizar();
    } else {
        Helper::sendResponse(false, 'Acción no válida', null, 400);
    }
} else {
    Helper::sendResponse(false, 'Método no permitido', null, 405);
}
