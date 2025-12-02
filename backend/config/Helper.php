<?php
/**
 * Clase Helper - Funciones auxiliares del sistema
 */
class Helper {
    
    /**
     * Validar email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    /**
     * Sanitizar string
     */
    public static function sanitizeString($string) {
        return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Hashear contraseña
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verificar contraseña
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Generar token aleatorio
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Validar longitud de contraseña
     */
    public static function validatePassword($password) {
        return strlen($password) >= PASSWORD_MIN_LENGTH;
    }
    
    /**
     * Formatear fecha
     */
    public static function formatDate($date, $format = 'd/m/Y') {
        return date($format, strtotime($date));
    }
    
    /**
     * Enviar respuesta JSON
     */
    public static function sendResponse($success, $message, $data = null, $code = 200) {
        http_response_code($code);
        $response = [
            'success' => $success,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }
    
    /**
     * Validar archivo subido
     */
    public static function validateUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'message' => 'Error al subir el archivo.'];
        }
        
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            return ['valid' => false, 'message' => 'El archivo excede el tamaño máximo permitido (5MB).'];
        }
        
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            return ['valid' => false, 'message' => 'Tipo de archivo no permitido.'];
        }
        
        return ['valid' => true, 'extension' => $extension];
    }
    
    /**
     * Registrar en log de auditoría
     */
    public static function logAuditoria($userId, $accion, $tabla, $idRegistro = null, $datosAnteriores = null, $datosNuevos = null) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "INSERT INTO logs_auditoria 
                    (id_usuario, accion, tabla_afectada, id_registro, datos_anteriores, datos_nuevos, ip_address, user_agent) 
                    VALUES (:user_id, :accion, :tabla, :id_registro, :datos_anteriores, :datos_nuevos, :ip, :user_agent)";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':accion' => $accion,
                ':tabla' => $tabla,
                ':id_registro' => $idRegistro,
                ':datos_anteriores' => $datosAnteriores ? json_encode($datosAnteriores) : null,
                ':datos_nuevos' => $datosNuevos ? json_encode($datosNuevos) : null,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
