-- ============================================================
-- CREAR USUARIO ESTUDIANTE DE PRUEBA
-- ============================================================

-- Insertar usuario estudiante (rol 5 = Estudiante)
INSERT INTO usuarios (email, password_hash, id_rol, nombre, apellido, telefono) VALUES
('estudiante@prueba.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 'Juan', 'Pérez', '3001112233');

-- Insertar datos de estudiante
INSERT INTO estudiantes (id_usuario, codigo_estudiante, carrera, nivel_academico, semestre, promedio_acumulado) VALUES
(LAST_INSERT_ID(), 'EST2025001', 'Ingeniería de Sistemas', 'pregrado', 8, 4.2);
