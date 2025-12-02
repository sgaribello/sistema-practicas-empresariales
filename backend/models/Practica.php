<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Practica
 */
class Practica {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Crear nueva práctica
     */
    public function crear($datos) {
        try {
            $sql = "INSERT INTO practicas 
                    (id_estudiante, id_empresa, id_vacante, id_tutor_empresarial, id_docente_asesor,
                     tipo_practica, fecha_inicio, fecha_fin, duracion_semanas, horas_semanales,
                     objetivos, actividades_desarrollar) 
                    VALUES (:id_estudiante, :id_empresa, :id_vacante, :id_tutor, :id_docente,
                            :tipo, :fecha_inicio, :fecha_fin, :duracion, :horas,
                            :objetivos, :actividades)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_estudiante' => $datos['id_estudiante'],
                ':id_empresa' => $datos['id_empresa'],
                ':id_vacante' => $datos['id_vacante'] ?? null,
                ':id_tutor' => $datos['id_tutor_empresarial'] ?? null,
                ':id_docente' => $datos['id_docente_asesor'] ?? null,
                ':tipo' => $datos['tipo_practica'] ?? 'obligatoria',
                ':fecha_inicio' => $datos['fecha_inicio'],
                ':fecha_fin' => $datos['fecha_fin'],
                ':duracion' => $datos['duracion_semanas'] ?? null,
                ':horas' => $datos['horas_semanales'] ?? 40,
                ':objetivos' => $datos['objetivos'] ?? null,
                ':actividades' => $datos['actividades_desarrollar'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error al crear práctica: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener práctica por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT p.*,
                       e.razon_social as empresa_nombre, e.ciudad as empresa_ciudad,
                       est.codigo_estudiante, u.nombre as estudiante_nombre, u.apellido as estudiante_apellido,
                       t.id_usuario as tutor_usuario_id, ut.nombre as tutor_nombre, ut.apellido as tutor_apellido,
                       d.id_usuario as docente_usuario_id, ud.nombre as docente_nombre, ud.apellido as docente_apellido
                FROM practicas p
                INNER JOIN empresas e ON p.id_empresa = e.id_empresa
                INNER JOIN estudiantes est ON p.id_estudiante = est.id_estudiante
                INNER JOIN usuarios u ON est.id_usuario = u.id_usuario
                LEFT JOIN tutores_empresariales t ON p.id_tutor_empresarial = t.id_tutor
                LEFT JOIN usuarios ut ON t.id_usuario = ut.id_usuario
                LEFT JOIN docentes_asesores d ON p.id_docente_asesor = d.id_docente
                LEFT JOIN usuarios ud ON d.id_usuario = ud.id_usuario
                WHERE p.id_practica = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtener prácticas de un estudiante
     */
    public function obtenerPorEstudiante($idEstudiante) {
        $sql = "SELECT p.*, e.razon_social as empresa_nombre, e.ciudad
                FROM practicas p
                INNER JOIN empresas e ON p.id_empresa = e.id_empresa
                WHERE p.id_estudiante = :id_estudiante
                ORDER BY p.fecha_inicio DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_estudiante' => $idEstudiante]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Cambiar estado de práctica
     */
    public function cambiarEstado($id, $estado) {
        $sql = "UPDATE practicas SET estado = :estado WHERE id_practica = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([':id' => $id, ':estado' => $estado]);
    }
    
    /**
     * Listar prácticas con filtros
     */
    public function listar($filtros = [], $page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (isset($filtros['estado'])) {
            $where[] = "p.estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }
        
        if (isset($filtros['id_docente'])) {
            $where[] = "p.id_docente_asesor = :id_docente";
            $params[':id_docente'] = $filtros['id_docente'];
        }
        
        if (isset($filtros['id_empresa'])) {
            $where[] = "p.id_empresa = :id_empresa";
            $params[':id_empresa'] = $filtros['id_empresa'];
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $sql = "SELECT p.*, e.razon_social as empresa_nombre,
                       u.nombre as estudiante_nombre, u.apellido as estudiante_apellido
                FROM practicas p
                INNER JOIN empresas e ON p.id_empresa = e.id_empresa
                INNER JOIN estudiantes est ON p.id_estudiante = est.id_estudiante
                INNER JOIN usuarios u ON est.id_usuario = u.id_usuario
                $whereClause
                ORDER BY p.fecha_creacion DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}
