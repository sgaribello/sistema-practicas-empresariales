<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Vacante
 */
class Vacante {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Crear nueva vacante (RF03)
     */
    public function crear($datos) {
        try {
            $sql = "INSERT INTO vacantes 
                    (id_empresa, titulo, descripcion, requisitos, funciones, perfil_requerido, 
                     habilidades_requeridas, nivel_formacion, area_conocimiento, horario, 
                     duracion_meses, tipo_modalidad, ciudad, salario_ofrecido, cupos_disponibles, 
                     fecha_publicacion, fecha_cierre) 
                    VALUES (:id_empresa, :titulo, :descripcion, :requisitos, :funciones, :perfil, 
                            :habilidades, :nivel, :area, :horario, :duracion, :modalidad, :ciudad, 
                            :salario, :cupos, :fecha_pub, :fecha_cierre)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_empresa' => $datos['id_empresa'],
                ':titulo' => $datos['titulo'],
                ':descripcion' => $datos['descripcion'],
                ':requisitos' => $datos['requisitos'] ?? null,
                ':funciones' => $datos['funciones'] ?? null,
                ':perfil' => $datos['perfil_requerido'] ?? null,
                ':habilidades' => isset($datos['habilidades_requeridas']) ? json_encode($datos['habilidades_requeridas']) : null,
                ':nivel' => $datos['nivel_formacion'] ?? null,
                ':area' => $datos['area_conocimiento'] ?? null,
                ':horario' => $datos['horario'] ?? null,
                ':duracion' => $datos['duracion_meses'] ?? 6,
                ':modalidad' => $datos['tipo_modalidad'] ?? 'presencial',
                ':ciudad' => $datos['ciudad'] ?? null,
                ':salario' => $datos['salario_ofrecido'] ?? 0,
                ':cupos' => $datos['cupos_disponibles'] ?? 1,
                ':fecha_pub' => $datos['fecha_publicacion'] ?? date('Y-m-d'),
                ':fecha_cierre' => $datos['fecha_cierre'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error al crear vacante: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener vacante por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT v.*, e.razon_social, e.ciudad as ciudad_empresa, e.sector_economico,
                       COUNT(p.id_postulacion) as total_postulaciones
                FROM vacantes v
                INNER JOIN empresas e ON v.id_empresa = e.id_empresa
                LEFT JOIN postulaciones p ON v.id_vacante = p.id_vacante
                WHERE v.id_vacante = :id
                GROUP BY v.id_vacante";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Listar vacantes disponibles
     */
    public function listarDisponibles($filtros = [], $page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        $where = ["v.estado = 'activa'", "v.aprobacion_coordinacion = TRUE"];
        $params = [];
        
        if (isset($filtros['ciudad'])) {
            $where[] = "v.ciudad LIKE :ciudad";
            $params[':ciudad'] = '%' . $filtros['ciudad'] . '%';
        }
        
        if (isset($filtros['area'])) {
            $where[] = "v.area_conocimiento LIKE :area";
            $params[':area'] = '%' . $filtros['area'] . '%';
        }
        
        if (isset($filtros['modalidad'])) {
            $where[] = "v.tipo_modalidad = :modalidad";
            $params[':modalidad'] = $filtros['modalidad'];
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT v.*, e.razon_social, e.sector_economico,
                       COUNT(p.id_postulacion) as total_postulaciones
                FROM vacantes v
                INNER JOIN empresas e ON v.id_empresa = e.id_empresa
                LEFT JOIN postulaciones p ON v.id_vacante = p.id_vacante
                WHERE $whereClause
                GROUP BY v.id_vacante
                ORDER BY v.fecha_publicacion DESC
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
    
    /**
     * Actualizar vacante
     */
    public function actualizar($id, $datos) {
        $campos = [];
        $params = [':id' => $id];
        
        $camposPermitidos = ['titulo', 'descripcion', 'requisitos', 'funciones', 'perfil_requerido',
                            'nivel_formacion', 'area_conocimiento', 'horario', 'duracion_meses',
                            'tipo_modalidad', 'ciudad', 'salario_ofrecido', 'cupos_disponibles',
                            'fecha_cierre', 'estado'];
        
        foreach ($camposPermitidos as $campo) {
            if (isset($datos[$campo])) {
                $campos[] = "$campo = :$campo";
                $params[":$campo"] = $datos[$campo];
            }
        }
        
        if (isset($datos['habilidades_requeridas'])) {
            $campos[] = "habilidades_requeridas = :habilidades";
            $params[':habilidades'] = json_encode($datos['habilidades_requeridas']);
        }
        
        if (empty($campos)) {
            return false;
        }
        
        $sql = "UPDATE vacantes SET " . implode(', ', $campos) . " WHERE id_vacante = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Aprobar vacante (coordinación)
     */
    public function aprobar($id) {
        $sql = "UPDATE vacantes 
                SET aprobacion_coordinacion = TRUE, 
                    fecha_aprobacion = NOW(),
                    estado = 'activa'
                WHERE id_vacante = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Cerrar vacante
     */
    public function cerrar($id) {
        $sql = "UPDATE vacantes SET estado = 'cerrada' WHERE id_vacante = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Obtener postulaciones de una vacante
     */
    public function obtenerPostulaciones($idVacante) {
        $sql = "SELECT p.*, e.codigo_estudiante, u.nombre, u.apellido, u.email, u.telefono,
                       e.carrera, e.semestre, e.promedio_acumulado
                FROM postulaciones p
                INNER JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
                WHERE p.id_vacante = :id_vacante
                ORDER BY p.fecha_postulacion DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_vacante' => $idVacante]);
        
        return $stmt->fetchAll();
    }
}
