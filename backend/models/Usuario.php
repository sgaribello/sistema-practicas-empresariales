<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Modelo Usuario
 */
class Usuario {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Crear nuevo usuario
     */
    public function crear($datos) {
        try {
            $sql = "INSERT INTO usuarios (email, password_hash, id_rol, nombre, apellido, telefono) 
                    VALUES (:email, :password, :rol_id, :nombre, :apellido, :telefono)";
            
            $stmt = $this->db->prepare($sql);
            $passwordHash = Helper::hashPassword($datos['password']);
            
            $stmt->execute([
                ':email' => $datos['email'],
                ':password' => $passwordHash,
                ':rol_id' => $datos['id_rol'],
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':telefono' => $datos['telefono'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error al crear usuario: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener usuario por email
     */
    public function obtenerPorEmail($email) {
        $sql = "SELECT u.*, r.nombre_rol, r.permisos 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.email = :email";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch();
    }
    
    /**
     * Obtener usuario por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT u.*, r.nombre_rol, r.permisos 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.id_usuario = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Actualizar usuario
     */
    public function actualizar($id, $datos) {
        $campos = [];
        $params = [':id' => $id];
        
        if (isset($datos['nombre'])) {
            $campos[] = "nombre = :nombre";
            $params[':nombre'] = $datos['nombre'];
        }
        if (isset($datos['apellido'])) {
            $campos[] = "apellido = :apellido";
            $params[':apellido'] = $datos['apellido'];
        }
        if (isset($datos['telefono'])) {
            $campos[] = "telefono = :telefono";
            $params[':telefono'] = $datos['telefono'];
        }
        if (isset($datos['estado'])) {
            $campos[] = "estado = :estado";
            $params[':estado'] = $datos['estado'];
        }
        
        if (empty($campos)) {
            return false;
        }
        
        $sql = "UPDATE usuarios SET " . implode(', ', $campos) . " WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Cambiar contraseña
     */
    public function cambiarPassword($id, $nuevaPassword) {
        $sql = "UPDATE usuarios SET password_hash = :password WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':id' => $id,
            ':password' => Helper::hashPassword($nuevaPassword)
        ]);
    }
    
    /**
     * Actualizar último acceso
     */
    public function actualizarUltimoAcceso($id) {
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Listar todos los usuarios
     */
    public function listarTodos($page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT u.id_usuario, u.email, u.nombre, u.apellido, u.telefono, u.estado, 
                       u.ultimo_acceso, u.fecha_creacion, r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.fecha_creacion DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Contar total de usuarios
     */
    public function contarTotal() {
        $sql = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        
        return $result['total'];
    }
}
