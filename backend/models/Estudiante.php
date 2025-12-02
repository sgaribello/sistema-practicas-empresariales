<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Estudiante
 */
class Estudiante {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Crear perfil de estudiante (RF01)
     */
    public function crear($datos) {
        try {
            $sql = "INSERT INTO estudiantes 
                    (id_usuario, codigo_estudiante, carrera, nivel_academico, semestre, promedio_acumulado, creditos_completados) 
                    VALUES (:id_usuario, :codigo, :carrera, :nivel, :semestre, :promedio, :creditos)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_usuario' => $datos['id_usuario'],
                ':codigo' => $datos['codigo_estudiante'],
                ':carrera' => $datos['carrera'],
                ':nivel' => $datos['nivel_academico'] ?? 'pregrado',
                ':semestre' => $datos['semestre'] ?? null,
                ':promedio' => $datos['promedio_acumulado'] ?? null,
                ':creditos' => $datos['creditos_completados'] ?? 0
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error al crear estudiante: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener estudiante por ID de usuario
     */
    public function obtenerPorUsuario($idUsuario) {
        $sql = "SELECT e.*, u.email, u.nombre, u.apellido, u.telefono, u.estado
                FROM estudiantes e
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
                WHERE e.id_usuario = :id_usuario";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_usuario' => $idUsuario]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtener estudiante por código
     */
    public function obtenerPorCodigo($codigo) {
        $sql = "SELECT e.*, u.email, u.nombre, u.apellido, u.telefono
                FROM estudiantes e
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
                WHERE e.codigo_estudiante = :codigo";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => $codigo]);
        
        return $stmt->fetch();
    }
    
    /**
     * Actualizar perfil de estudiante
     */
    public function actualizar($idEstudiante, $datos) {
        $campos = [];
        $params = [':id' => $idEstudiante];
        
        $camposPermitidos = ['carrera', 'nivel_academico', 'semestre', 'promedio_acumulado', 
                            'creditos_completados', 'hoja_vida_url', 'foto_url'];
        
        foreach ($camposPermitidos as $campo) {
            if (isset($datos[$campo])) {
                $campos[] = "$campo = :$campo";
                $params[":$campo"] = $datos[$campo];
            }
        }
        
        if (empty($campos)) {
            return false;
        }
        
        $sql = "UPDATE estudiantes SET " . implode(', ', $campos) . " WHERE id_estudiante = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Listar todos los estudiantes
     */
    public function listarTodos($page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT e.*, u.nombre, u.apellido, u.email, u.telefono, u.estado
                FROM estudiantes e
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
                ORDER BY e.fecha_registro DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener postulaciones de un estudiante
     */
    public function obtenerPostulaciones($idEstudiante) {
        $sql = "SELECT p.*, v.titulo as vacante_titulo, v.descripcion as vacante_descripcion,
                       e.razon_social as empresa_nombre, e.ciudad
                FROM postulaciones p
                INNER JOIN vacantes v ON p.id_vacante = v.id_vacante
                INNER JOIN empresas e ON v.id_empresa = e.id_empresa
                WHERE p.id_estudiante = :id_estudiante
                ORDER BY p.fecha_postulacion DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_estudiante' => $idEstudiante]);
        
        return $stmt->fetchAll();
    }
}
