<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Postulacion
 */
class Postulacion {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Crear nueva postulación (RF04)
     */
    public function crear($datos) {
        try {
            // Verificar que la vacante existe y está activa
            $sqlVacante = "SELECT estado, cupos_disponibles FROM vacantes WHERE id_vacante = :id_vacante";
            $stmtVacante = $this->db->prepare($sqlVacante);
            $stmtVacante->execute([':id_vacante' => $datos['id_vacante']]);
            $vacante = $stmtVacante->fetch();
            
            if (!$vacante) {
                throw new Exception("La vacante no existe.");
            }
            
            if ($vacante['estado'] !== 'activa') {
                throw new Exception("La vacante no está disponible.");
            }
            
            if ($vacante['cupos_disponibles'] <= 0) {
                throw new Exception("No hay cupos disponibles para esta vacante.");
            }
            
            // Verificar que el estudiante no tenga ya una postulación activa a esta vacante
            $sql = "INSERT INTO postulaciones 
                    (id_estudiante, id_vacante, carta_presentacion) 
                    VALUES (:id_estudiante, :id_vacante, :carta)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id_estudiante' => $datos['id_estudiante'],
                ':id_vacante' => $datos['id_vacante'],
                ':carta' => $datos['carta_presentacion'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                throw new Exception("Ya tienes una postulación activa para esta vacante.");
            }
            throw new Exception("Error al crear postulación: " . $e->getMessage());
        }
    }
    
    /**
     * Cambiar estado de postulación
     */
    public function cambiarEstado($id, $estado, $comentarios = null, $revisadoPor = null) {
        $sql = "UPDATE postulaciones 
                SET estado = :estado, 
                    comentarios_coordinador = :comentarios,
                    fecha_revision = NOW(),
                    revisado_por = :revisado_por
                WHERE id_postulacion = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':estado' => $estado,
            ':comentarios' => $comentarios,
            ':revisado_por' => $revisadoPor
        ]);
    }
    
    /**
     * Obtener postulación por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT p.*, 
                       v.titulo as vacante_titulo, v.descripcion as vacante_descripcion,
                       e.razon_social as empresa_nombre,
                       est.codigo_estudiante, u.nombre, u.apellido, u.email
                FROM postulaciones p
                INNER JOIN vacantes v ON p.id_vacante = v.id_vacante
                INNER JOIN empresas e ON v.id_empresa = e.id_empresa
                INNER JOIN estudiantes est ON p.id_estudiante = est.id_estudiante
                INNER JOIN usuarios u ON est.id_usuario = u.id_usuario
                WHERE p.id_postulacion = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
}
