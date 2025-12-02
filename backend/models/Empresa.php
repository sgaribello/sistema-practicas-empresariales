<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Empresa
 */
class Empresa {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Registrar nueva empresa (RF02)
     */
    public function crear($datos) {
        try {
            $sql = "INSERT INTO empresas 
                    (razon_social, nit, sector_economico, direccion, ciudad, pais, telefono, 
                     email_contacto, sitio_web, nombre_representante, cargo_representante, telefono_representante) 
                    VALUES (:razon_social, :nit, :sector, :direccion, :ciudad, :pais, :telefono, 
                            :email, :web, :representante, :cargo_rep, :tel_rep)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':razon_social' => $datos['razon_social'],
                ':nit' => $datos['nit'],
                ':sector' => $datos['sector_economico'] ?? null,
                ':direccion' => $datos['direccion'] ?? null,
                ':ciudad' => $datos['ciudad'] ?? null,
                ':pais' => $datos['pais'] ?? 'Colombia',
                ':telefono' => $datos['telefono'] ?? null,
                ':email' => $datos['email_contacto'] ?? null,
                ':web' => $datos['sitio_web'] ?? null,
                ':representante' => $datos['nombre_representante'] ?? null,
                ':cargo_rep' => $datos['cargo_representante'] ?? null,
                ':tel_rep' => $datos['telefono_representante'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error al registrar empresa: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener empresa por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM empresas WHERE id_empresa = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtener empresa por NIT
     */
    public function obtenerPorNit($nit) {
        $sql = "SELECT * FROM empresas WHERE nit = :nit";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':nit' => $nit]);
        
        return $stmt->fetch();
    }
    
    /**
     * Listar empresas
     */
    public function listarTodas($filtros = [], $page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (isset($filtros['estado'])) {
            $where[] = "estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }
        
        if (isset($filtros['verificacion'])) {
            $where[] = "verificacion_coordinacion = :verificacion";
            $params[':verificacion'] = $filtros['verificacion'];
        }
        
        if (isset($filtros['ciudad'])) {
            $where[] = "ciudad LIKE :ciudad";
            $params[':ciudad'] = '%' . $filtros['ciudad'] . '%';
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $sql = "SELECT * FROM empresas $whereClause ORDER BY fecha_registro DESC LIMIT :limit OFFSET :offset";
        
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
     * Actualizar empresa
     */
    public function actualizar($id, $datos) {
        $campos = [];
        $params = [':id' => $id];
        
        $camposPermitidos = ['razon_social', 'sector_economico', 'direccion', 'ciudad', 'pais', 
                            'telefono', 'email_contacto', 'sitio_web', 'nombre_representante', 
                            'cargo_representante', 'telefono_representante', 'observaciones'];
        
        foreach ($camposPermitidos as $campo) {
            if (isset($datos[$campo])) {
                $campos[] = "$campo = :$campo";
                $params[":$campo"] = $datos[$campo];
            }
        }
        
        if (empty($campos)) {
            return false;
        }
        
        $sql = "UPDATE empresas SET " . implode(', ', $campos) . " WHERE id_empresa = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Cambiar estado de empresa
     */
    public function cambiarEstado($id, $estado, $observaciones = null) {
        $sql = "UPDATE empresas 
                SET estado = :estado, 
                    verificacion_coordinacion = :verificacion,
                    fecha_verificacion = NOW(),
                    observaciones = :observaciones
                WHERE id_empresa = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':estado' => $estado,
            ':verificacion' => ($estado === 'aprobada'),
            ':observaciones' => $observaciones
        ]);
    }
    
    /**
     * Obtener vacantes de una empresa
     */
    public function obtenerVacantes($idEmpresa, $soloActivas = false) {
        $whereClause = $soloActivas ? "AND v.estado = 'activa'" : "";
        
        $sql = "SELECT v.*, COUNT(p.id_postulacion) as total_postulaciones
                FROM vacantes v
                LEFT JOIN postulaciones p ON v.id_vacante = p.id_vacante
                WHERE v.id_empresa = :id_empresa $whereClause
                GROUP BY v.id_vacante
                ORDER BY v.fecha_publicacion DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_empresa' => $idEmpresa]);
        
        return $stmt->fetchAll();
    }
}
