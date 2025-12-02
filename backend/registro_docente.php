<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validar datos requeridos
    $required = ['email', 'password', 'nombre', 'apellido', 'telefono', 'codigo_docente', 'departamento'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode([
                'success' => false,
                'message' => "El campo $field es requerido"
            ]);
            exit;
        }
    }
    
    try {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            echo json_encode([
                'success' => false,
                'message' => 'El correo electrónico ya está registrado'
            ]);
            exit;
        }
        
        // Verificar si el código de docente ya existe
        $stmt = $conn->prepare("SELECT id_docente FROM docentes WHERE codigo_docente = ?");
        $stmt->execute([$data['codigo_docente']]);
        if ($stmt->fetch()) {
            echo json_encode([
                'success' => false,
                'message' => 'El código de docente ya está registrado'
            ]);
            exit;
        }
        
        // Validar formato de email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            echo json_encode([
                'success' => false,
                'message' => 'El formato del correo electrónico no es válido'
            ]);
            exit;
        }
        
        // Validar longitud de contraseña
        if (strlen($data['password']) < 6) {
            echo json_encode([
                'success' => false,
                'message' => 'La contraseña debe tener al menos 6 caracteres'
            ]);
            exit;
        }
        
        $conn->beginTransaction();
        
        // Insertar usuario con rol de docente (id_rol = 3)
        $password_hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $conn->prepare("
            INSERT INTO usuarios (email, password_hash, id_rol, nombre, apellido, telefono)
            VALUES (?, ?, 3, ?, ?, ?)
        ");
        $stmt->execute([
            $data['email'],
            $password_hash,
            $data['nombre'],
            $data['apellido'],
            $data['telefono']
        ]);
        
        $id_usuario = $conn->lastInsertId();
        
        // Insertar docente
        $stmt = $conn->prepare("
            INSERT INTO docentes (
                id_usuario, 
                codigo_docente, 
                departamento, 
                especialidad
            )
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $id_usuario,
            $data['codigo_docente'],
            $data['departamento'],
            $data['especialidad'] ?? null
        ]);
        
        $conn->commit();
        
        // Crear sesión automáticamente
        $_SESSION['user_id'] = $id_usuario;
        $_SESSION['user_role'] = 3;
        $_SESSION['user_name'] = $data['nombre'] . ' ' . $data['apellido'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Registro exitoso',
            'user' => [
                'id_usuario' => $id_usuario,
                'email' => $data['email'],
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'id_rol' => 3,
                'nombre_rol' => 'Docente'
            ]
        ]);
        
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        echo json_encode([
            'success' => false,
            'message' => 'Error al registrar: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
