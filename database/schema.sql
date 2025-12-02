-- ============================================================
-- SISTEMA DE GESTIÓN DE PRÁCTICAS EMPRESARIALES
-- Script de Base de Datos para XAMPP/MySQL
-- ============================================================

-- Crear base de datos
DROP DATABASE IF EXISTS practicas_empresariales;
CREATE DATABASE practicas_empresariales CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE practicas_empresariales;

-- ============================================================
-- TABLA: Roles
-- ============================================================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    permisos JSON,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Usuarios (Sistema general de autenticación)
-- ============================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    estado ENUM('activo', 'inactivo', 'suspendido') DEFAULT 'activo',
    ultimo_acceso TIMESTAMP NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Estudiantes (RF01)
-- ============================================================
CREATE TABLE estudiantes (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    codigo_estudiante VARCHAR(50) NOT NULL UNIQUE,
    carrera VARCHAR(100) NOT NULL,
    nivel_academico ENUM('pregrado', 'posgrado', 'tecnico') DEFAULT 'pregrado',
    semestre INT,
    promedio_acumulado DECIMAL(3,2),
    creditos_completados INT DEFAULT 0,
    hoja_vida_url VARCHAR(255),
    foto_url VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Empresas (RF02)
-- ============================================================
CREATE TABLE empresas (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(200) NOT NULL,
    nit VARCHAR(50) NOT NULL UNIQUE,
    sector_economico VARCHAR(100),
    direccion TEXT,
    ciudad VARCHAR(100),
    pais VARCHAR(100) DEFAULT 'Colombia',
    telefono VARCHAR(20),
    email_contacto VARCHAR(100),
    sitio_web VARCHAR(255),
    nombre_representante VARCHAR(150),
    cargo_representante VARCHAR(100),
    telefono_representante VARCHAR(20),
    estado ENUM('aprobada', 'pendiente', 'rechazada', 'suspendida') DEFAULT 'pendiente',
    verificacion_coordinacion BOOLEAN DEFAULT FALSE,
    fecha_verificacion TIMESTAMP NULL,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Vacantes (RF03)
-- ============================================================
CREATE TABLE vacantes (
    id_vacante INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    requisitos TEXT,
    funciones TEXT,
    perfil_requerido TEXT,
    habilidades_requeridas JSON,
    nivel_formacion VARCHAR(100),
    area_conocimiento VARCHAR(100),
    horario VARCHAR(100),
    duracion_meses INT,
    tipo_modalidad ENUM('presencial', 'remoto', 'hibrido') DEFAULT 'presencial',
    ciudad VARCHAR(100),
    salario_ofrecido DECIMAL(10,2) DEFAULT 0,
    estado ENUM('activa', 'cerrada', 'pausada') DEFAULT 'activa',
    cupos_disponibles INT DEFAULT 1,
    fecha_publicacion DATE,
    fecha_cierre DATE,
    aprobacion_coordinacion BOOLEAN DEFAULT FALSE,
    fecha_aprobacion TIMESTAMP NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Postulaciones (RF04)
-- ============================================================
CREATE TABLE postulaciones (
    id_postulacion INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_vacante INT NOT NULL,
    fecha_postulacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'en_revision', 'preseleccionado', 'rechazada', 'aceptada') DEFAULT 'pendiente',
    carta_presentacion TEXT,
    comentarios_coordinador TEXT,
    fecha_revision TIMESTAMP NULL,
    revisado_por INT NULL,
    UNIQUE KEY postulacion_unica (id_estudiante, id_vacante),
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_vacante) REFERENCES vacantes(id_vacante) ON DELETE CASCADE,
    FOREIGN KEY (revisado_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Tutores Empresariales (RF05)
-- ============================================================
CREATE TABLE tutores_empresariales (
    id_tutor INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_usuario INT NOT NULL UNIQUE,
    cargo VARCHAR(100),
    area_experiencia VARCHAR(150),
    anos_experiencia INT,
    formacion_academica TEXT,
    certificaciones TEXT,
    fecha_vinculacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Docentes Asesores (RF06)
-- ============================================================
CREATE TABLE docentes_asesores (
    id_docente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    codigo_docente VARCHAR(50) NOT NULL UNIQUE,
    departamento VARCHAR(100),
    area_especialidad VARCHAR(150),
    nivel_formacion VARCHAR(100),
    anos_experiencia INT,
    capacidad_maxima_estudiantes INT DEFAULT 10,
    estudiantes_actuales INT DEFAULT 0,
    disponibilidad BOOLEAN DEFAULT TRUE,
    fecha_vinculacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Prácticas (Proceso principal)
-- ============================================================
CREATE TABLE practicas (
    id_practica INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_empresa INT NOT NULL,
    id_vacante INT,
    id_tutor_empresarial INT,
    id_docente_asesor INT,
    tipo_practica ENUM('obligatoria', 'voluntaria', 'proyecto_grado') DEFAULT 'obligatoria',
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    duracion_semanas INT,
    horas_semanales INT DEFAULT 40,
    estado ENUM('planificada', 'en_curso', 'finalizada', 'cancelada', 'cerrada') DEFAULT 'planificada',
    aprobacion_docente BOOLEAN DEFAULT FALSE,
    fecha_aprobacion_docente TIMESTAMP NULL,
    objetivos TEXT,
    actividades_desarrollar TEXT,
    cronograma JSON,
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_empresa) REFERENCES empresas(id_empresa) ON DELETE CASCADE,
    FOREIGN KEY (id_vacante) REFERENCES vacantes(id_vacante) ON DELETE SET NULL,
    FOREIGN KEY (id_tutor_empresarial) REFERENCES tutores_empresariales(id_tutor) ON DELETE SET NULL,
    FOREIGN KEY (id_docente_asesor) REFERENCES docentes_asesores(id_docente) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Planificación de Prácticas (RF07)
-- ============================================================
CREATE TABLE planificacion_practica (
    id_planificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    objetivos_generales TEXT,
    objetivos_especificos TEXT,
    actividades JSON,
    cronograma_detallado JSON,
    competencias_desarrollar TEXT,
    metodologia TEXT,
    recursos_necesarios TEXT,
    aprobacion_docente BOOLEAN DEFAULT FALSE,
    comentarios_docente TEXT,
    fecha_aprobacion TIMESTAMP NULL,
    version INT DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Evidencias (RF08)
-- ============================================================
CREATE TABLE evidencias (
    id_evidencia INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    tipo_evidencia ENUM('informe', 'registro_actividad', 'fotografia', 'video', 'documento', 'bitacora') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    url_archivo VARCHAR(255),
    nombre_archivo VARCHAR(255),
    tamano_archivo BIGINT,
    formato_archivo VARCHAR(50),
    fecha_actividad DATE,
    fecha_carga TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    cargado_por INT,
    estado ENUM('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
    comentarios TEXT,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (cargado_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Seguimiento Académico (RF09)
-- ============================================================
CREATE TABLE seguimiento_academico (
    id_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    id_docente INT NOT NULL,
    fecha_seguimiento DATE NOT NULL,
    tipo_seguimiento ENUM('virtual', 'presencial', 'telefonica') DEFAULT 'virtual',
    observaciones TEXT,
    logros_alcanzados TEXT,
    dificultades_encontradas TEXT,
    recomendaciones TEXT,
    compromisos_estudiante TEXT,
    proxima_reunion DATE,
    asistencia_estudiante BOOLEAN DEFAULT TRUE,
    duracion_minutos INT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (id_docente) REFERENCES docentes_asesores(id_docente) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Seguimiento Empresarial (RF10)
-- ============================================================
CREATE TABLE seguimiento_empresarial (
    id_seguimiento_empresarial INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    id_tutor INT NOT NULL,
    fecha_seguimiento DATE NOT NULL,
    desempeno_general ENUM('excelente', 'bueno', 'aceptable', 'deficiente') DEFAULT 'bueno',
    puntualidad_asistencia ENUM('excelente', 'bueno', 'aceptable', 'deficiente') DEFAULT 'bueno',
    calidad_trabajo ENUM('excelente', 'bueno', 'aceptable', 'deficiente') DEFAULT 'bueno',
    actitud_profesional ENUM('excelente', 'bueno', 'aceptable', 'deficiente') DEFAULT 'bueno',
    trabajo_equipo ENUM('excelente', 'bueno', 'aceptable', 'deficiente') DEFAULT 'bueno',
    observaciones TEXT,
    logros_periodo TEXT,
    areas_mejora TEXT,
    recomendaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (id_tutor) REFERENCES tutores_empresariales(id_tutor) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Evaluaciones de Desempeño (RF11)
-- ============================================================
CREATE TABLE evaluaciones_desempeno (
    id_evaluacion INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    tipo_evaluador ENUM('docente_asesor', 'tutor_empresarial', 'autoevaluacion') NOT NULL,
    id_evaluador INT NOT NULL,
    periodo_evaluacion VARCHAR(50),
    fecha_evaluacion DATE NOT NULL,
    -- Criterios de evaluación (escala 1-5)
    conocimientos_tecnicos DECIMAL(2,1),
    aplicacion_conocimientos DECIMAL(2,1),
    capacidad_analisis DECIMAL(2,1),
    creatividad_innovacion DECIMAL(2,1),
    comunicacion_oral DECIMAL(2,1),
    comunicacion_escrita DECIMAL(2,1),
    trabajo_equipo DECIMAL(2,1),
    liderazgo DECIMAL(2,1),
    responsabilidad DECIMAL(2,1),
    puntualidad DECIMAL(2,1),
    etica_profesional DECIMAL(2,1),
    adaptabilidad DECIMAL(2,1),
    nota_final DECIMAL(3,2),
    observaciones TEXT,
    fortalezas TEXT,
    aspectos_mejorar TEXT,
    recomendaciones TEXT,
    calificacion_cualitativa ENUM('excelente', 'sobresaliente', 'aceptable', 'insuficiente'),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (id_evaluador) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Encuestas de Satisfacción (RF12)
-- ============================================================
CREATE TABLE encuestas_satisfaccion (
    id_encuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    tipo_encuesta ENUM('estudiante', 'tutor_empresarial', 'empresa') NOT NULL,
    id_respondiente INT NOT NULL,
    fecha_respuesta DATE NOT NULL,
    -- Preguntas de satisfacción (escala 1-5)
    calidad_proceso DECIMAL(2,1),
    cumplimiento_objetivos DECIMAL(2,1),
    apoyo_institucional DECIMAL(2,1),
    comunicacion_efectiva DECIMAL(2,1),
    recursos_disponibles DECIMAL(2,1),
    supervision_adecuada DECIMAL(2,1),
    aprendizaje_logrado DECIMAL(2,1),
    aplicabilidad_conocimientos DECIMAL(2,1),
    ambiente_trabajo DECIMAL(2,1),
    recomendaria_proceso DECIMAL(2,1),
    satisfaccion_general DECIMAL(2,1),
    comentarios TEXT,
    sugerencias_mejora TEXT,
    aspectos_positivos TEXT,
    aspectos_negativos TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (id_respondiente) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Certificados (RF13)
-- ============================================================
CREATE TABLE certificados (
    id_certificado INT AUTO_INCREMENT PRIMARY KEY,
    id_practica INT NOT NULL,
    tipo_certificado ENUM('finalizacion', 'aprobacion', 'desempeno_destacado') DEFAULT 'finalizacion',
    numero_certificado VARCHAR(100) NOT NULL UNIQUE,
    fecha_emision DATE NOT NULL,
    fecha_validez_hasta DATE,
    contenido_certificado TEXT,
    nota_final DECIMAL(3,2),
    horas_completadas INT,
    validado_por INT,
    firma_digital VARCHAR(255),
    url_documento VARCHAR(255),
    codigo_verificacion VARCHAR(100) UNIQUE,
    estado ENUM('vigente', 'revocado', 'vencido') DEFAULT 'vigente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE,
    FOREIGN KEY (validado_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Documentación (RF16)
-- ============================================================
CREATE TABLE documentacion (
    id_documento INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento ENUM('hoja_vida', 'carta_presentacion', 'informe', 'certificado', 'evidencia', 'acuerdo', 'otro') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    categoria VARCHAR(100),
    id_relacionado INT,
    tipo_relacion VARCHAR(50),
    url_archivo VARCHAR(255),
    nombre_archivo VARCHAR(255),
    tamano_archivo BIGINT,
    formato_archivo VARCHAR(50),
    version INT DEFAULT 1,
    estado ENUM('borrador', 'revision', 'aprobado', 'archivado') DEFAULT 'borrador',
    subido_por INT,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (subido_por) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Competencias (RF17)
-- ============================================================
CREATE TABLE competencias (
    id_competencia INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    categoria ENUM('tecnica', 'blanda', 'especifica', 'transversal') NOT NULL,
    area_conocimiento VARCHAR(100),
    nivel_requerido ENUM('basico', 'intermedio', 'avanzado', 'experto') DEFAULT 'intermedio',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Competencias por Estudiante (RF17)
-- ============================================================
CREATE TABLE competencias_estudiante (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_competencia INT NOT NULL,
    nivel_actual ENUM('basico', 'intermedio', 'avanzado', 'experto') DEFAULT 'basico',
    nivel_logro INT DEFAULT 0,
    id_practica INT,
    fecha_adquisicion DATE,
    observaciones TEXT,
    UNIQUE KEY competencia_estudiante_unica (id_estudiante, id_competencia),
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_competencia) REFERENCES competencias(id_competencia) ON DELETE CASCADE,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Acceso a Información General (RF18)
-- ============================================================
CREATE TABLE informacion_general (
    id_informacion INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    tipo_informacion ENUM('guia', 'manual', 'formato', 'normativa', 'faq', 'noticia', 'anuncio') NOT NULL,
    contenido TEXT,
    resumen TEXT,
    categoria VARCHAR(100),
    url_archivo VARCHAR(255),
    imagen_destacada VARCHAR(255),
    autor INT,
    visibilidad ENUM('publica', 'estudiantes', 'empresas', 'docentes', 'coordinacion') DEFAULT 'publica',
    estado ENUM('borrador', 'publicado', 'archivado') DEFAULT 'publicado',
    etiquetas JSON,
    vistas INT DEFAULT 0,
    fecha_publicacion DATE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (autor) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Seguimiento de Egresados (RF19)
-- ============================================================
CREATE TABLE seguimiento_egresados (
    id_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_estudiante INT NOT NULL,
    id_practica INT NOT NULL,
    fecha_seguimiento DATE NOT NULL,
    meses_despues_practica INT,
    situacion_laboral ENUM('empleado_empresa_practica', 'empleado_otra_empresa', 'independiente', 'desempleado', 'estudiando', 'otro') NOT NULL,
    empresa_actual VARCHAR(200),
    cargo_actual VARCHAR(100),
    area_trabajo VARCHAR(100),
    salario_aproximado DECIMAL(10,2),
    satisfaccion_formacion DECIMAL(2,1),
    aplicabilidad_aprendizajes DECIMAL(2,1),
    recomendaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id_estudiante) ON DELETE CASCADE,
    FOREIGN KEY (id_practica) REFERENCES practicas(id_practica) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Programas Académicos (RF20)
-- ============================================================
CREATE TABLE programas_academicos (
    id_programa INT AUTO_INCREMENT PRIMARY KEY,
    nombre_programa VARCHAR(200) NOT NULL,
    codigo_programa VARCHAR(50) UNIQUE,
    nivel ENUM('tecnico', 'pregrado', 'especializacion', 'maestria', 'doctorado') NOT NULL,
    facultad VARCHAR(100),
    departamento VARCHAR(100),
    duracion_semestres INT,
    creditos_totales INT,
    modalidad ENUM('presencial', 'virtual', 'hibrida') DEFAULT 'presencial',
    plan_estudios JSON,
    requisitos_practica TEXT,
    horas_practica_requeridas INT,
    coordinador INT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coordinador) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Notificaciones
-- ============================================================
CREATE TABLE notificaciones (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_notificacion VARCHAR(50) NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    url_accion VARCHAR(255),
    leida BOOLEAN DEFAULT FALSE,
    fecha_lectura TIMESTAMP NULL,
    prioridad ENUM('baja', 'media', 'alta', 'urgente') DEFAULT 'media',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Logs de Auditoría
-- ============================================================
CREATE TABLE logs_auditoria (
    id_log BIGINT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    accion VARCHAR(100) NOT NULL,
    tabla_afectada VARCHAR(100),
    id_registro INT,
    datos_anteriores JSON,
    datos_nuevos JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    fecha_accion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: Configuración del Sistema
-- ============================================================
CREATE TABLE configuracion_sistema (
    id_config INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT,
    descripcion TEXT,
    categoria VARCHAR(50),
    tipo_dato ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- ============================================================
CREATE INDEX idx_usuario_email ON usuarios(email);
CREATE INDEX idx_usuario_rol ON usuarios(id_rol);
CREATE INDEX idx_estudiante_codigo ON estudiantes(codigo_estudiante);
CREATE INDEX idx_empresa_nit ON empresas(nit);
CREATE INDEX idx_empresa_estado ON empresas(estado);
CREATE INDEX idx_vacante_empresa ON vacantes(id_empresa);
CREATE INDEX idx_vacante_estado ON vacantes(estado);
CREATE INDEX idx_postulacion_estudiante ON postulaciones(id_estudiante);
CREATE INDEX idx_postulacion_vacante ON postulaciones(id_vacante);
CREATE INDEX idx_practica_estudiante ON practicas(id_estudiante);
CREATE INDEX idx_practica_empresa ON practicas(id_empresa);
CREATE INDEX idx_practica_estado ON practicas(estado);
CREATE INDEX idx_seguimiento_practica ON seguimiento_academico(id_practica);
CREATE INDEX idx_evaluacion_practica ON evaluaciones_desempeno(id_practica);
CREATE INDEX idx_notificacion_usuario ON notificaciones(id_usuario, leida);
CREATE INDEX idx_logs_usuario ON logs_auditoria(id_usuario);
CREATE INDEX idx_logs_fecha ON logs_auditoria(fecha_accion);

-- ============================================================
-- DATOS INICIALES - ROLES
-- ============================================================
INSERT INTO roles (nombre_rol, descripcion, permisos) VALUES
('Administrador', 'Acceso completo al sistema', '{"all": true}'),
('Coordinador', 'Gestión de prácticas y aprobaciones', '{"practicas": true, "empresas": true, "vacantes": true, "estudiantes": true}'),
('Docente Asesor', 'Seguimiento y evaluación de estudiantes', '{"seguimiento": true, "evaluacion": true, "estudiantes_asignados": true}'),
('Tutor Empresarial', 'Supervisión de prácticas en empresa', '{"seguimiento_empresarial": true, "evaluacion": true}'),
('Estudiante', 'Gestión de práctica propia', '{"mi_practica": true, "postulaciones": true, "evidencias": true}'),
('Empresa', 'Gestión de vacantes y practicantes', '{"vacantes": true, "practicantes": true, "seguimiento": true}');

-- ============================================================
-- DATOS INICIALES - USUARIOS ADMINISTRADOR
-- ============================================================
INSERT INTO usuarios (email, password_hash, id_rol, nombre, apellido, telefono) VALUES
('admin@practicas.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'Administrador', 'Sistema', '3001234567'),
('coordinador@practicas.edu.co', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'María José', 'Rodríguez', '3009876543');
-- Contraseña por defecto: password123

-- ============================================================
-- DATOS INICIALES - COMPETENCIAS
-- ============================================================
INSERT INTO competencias (nombre, descripcion, categoria, area_conocimiento, nivel_requerido) VALUES
('Trabajo en Equipo', 'Capacidad para colaborar efectivamente con otros', 'blanda', 'Habilidades Interpersonales', 'intermedio'),
('Comunicación Efectiva', 'Habilidad para expresar ideas claramente', 'blanda', 'Comunicación', 'intermedio'),
('Resolución de Problemas', 'Capacidad para identificar y resolver problemas', 'blanda', 'Pensamiento Crítico', 'intermedio'),
('Programación en PHP', 'Desarrollo de aplicaciones web con PHP', 'tecnica', 'Desarrollo Web', 'intermedio'),
('Gestión de Bases de Datos', 'Diseño y administración de bases de datos', 'tecnica', 'Bases de Datos', 'intermedio'),
('Análisis de Datos', 'Interpretación y análisis de información', 'tecnica', 'Análisis', 'basico'),
('Liderazgo', 'Capacidad para guiar y motivar equipos', 'blanda', 'Liderazgo', 'basico'),
('Adaptabilidad', 'Flexibilidad ante cambios y nuevas situaciones', 'blanda', 'Adaptación', 'intermedio');

-- ============================================================
-- DATOS INICIALES - CONFIGURACIÓN
-- ============================================================
INSERT INTO configuracion_sistema (clave, valor, descripcion, categoria, tipo_dato) VALUES
('sistema_nombre', 'Sistema de Gestión de Prácticas Empresariales', 'Nombre del sistema', 'general', 'string'),
('universidad_nombre', 'Universidad Ejemplo', 'Nombre de la institución', 'general', 'string'),
('practicas_duracion_minima', '12', 'Duración mínima de prácticas en semanas', 'practicas', 'number'),
('practicas_duracion_maxima', '24', 'Duración máxima de prácticas en semanas', 'practicas', 'number'),
('practicas_horas_minimas', '320', 'Horas mínimas requeridas', 'practicas', 'number'),
('estudiante_postulaciones_max', '5', 'Máximo de postulaciones simultáneas', 'estudiantes', 'number'),
('docente_estudiantes_max', '10', 'Máximo de estudiantes por docente', 'docentes', 'number'),
('notificaciones_email', 'true', 'Activar notificaciones por email', 'notificaciones', 'boolean'),
('mantenimiento_modo', 'false', 'Modo mantenimiento activo', 'sistema', 'boolean');

-- ============================================================
-- DATOS DE EJEMPLO - EMPRESAS
-- ============================================================
INSERT INTO empresas (razon_social, nit, sector_economico, direccion, ciudad, telefono, email_contacto, nombre_representante, estado, verificacion_coordinacion) VALUES
('TechSolutions SAS', '900123456-1', 'Tecnología', 'Calle 100 # 20-30', 'Bogotá', '6012345678', 'rrhh@techsolutions.com', 'Carlos Martínez', 'aprobada', TRUE),
('InnovaDigital Ltda', '800987654-2', 'Desarrollo Software', 'Carrera 15 # 85-40', 'Medellín', '6049876543', 'contacto@innovadigital.com', 'Ana Gómez', 'aprobada', TRUE),
('DataAnalytics Corp', '700456789-3', 'Análisis de Datos', 'Av. El Dorado # 50-60', 'Bogotá', '6015551234', 'info@dataanalytics.com', 'Luis Fernández', 'pendiente', FALSE);

-- ============================================================
-- DATOS DE EJEMPLO - VACANTES
-- ============================================================
INSERT INTO vacantes (id_empresa, titulo, descripcion, requisitos, perfil_requerido, nivel_formacion, area_conocimiento, horario, duracion_meses, ciudad, cupos_disponibles, fecha_publicacion, fecha_cierre, estado, aprobacion_coordinacion) VALUES
(1, 'Desarrollador Web Junior', 'Desarrollo de aplicaciones web con tecnologías modernas', 'PHP, MySQL, HTML, CSS, JavaScript básico', 'Estudiante de Ingeniería de Sistemas o afines', 'Pregrado', 'Desarrollo Web', 'Lunes a Viernes 8am-5pm', 6, 'Bogotá', 2, '2025-01-05', '2025-02-15', 'activa', TRUE),
(2, 'Analista de Datos', 'Análisis y visualización de datos empresariales', 'Excel avanzado, SQL, conocimientos en Python', 'Estudiante de Ingeniería Industrial o Sistemas', 'Pregrado', 'Análisis de Datos', 'Lunes a Viernes 9am-6pm', 5, 'Medellín', 1, '2025-01-10', '2025-02-20', 'activa', TRUE);

-- ============================================================
-- INFORMACIÓN GENERAL
-- ============================================================
INSERT INTO informacion_general (titulo, tipo_informacion, contenido, resumen, categoria, visibilidad, estado, fecha_publicacion) VALUES
('Guía para Estudiantes', 'guia', 'Pasos para iniciar tu práctica empresarial...', 'Información completa sobre el proceso de prácticas', 'Estudiantes', 'estudiantes', 'publicado', '2025-01-01'),
('Manual para Empresas', 'manual', 'Cómo registrar vacantes y gestionar practicantes...', 'Guía completa para empresas aliadas', 'Empresas', 'empresas', 'publicado', '2025-01-01'),
('Formatos Requeridos', 'formato', 'Descarga todos los formatos necesarios...', 'Formatos oficiales del proceso', 'Documentación', 'publica', 'publicado', '2025-01-01');

-- ============================================================
-- FIN DEL SCRIPT
-- ============================================================
