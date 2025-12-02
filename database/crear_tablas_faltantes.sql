-- Crear tabla docentes si no existe
CREATE TABLE IF NOT EXISTS docentes (
    id_docente INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    codigo_docente VARCHAR(50) UNIQUE NOT NULL,
    departamento VARCHAR(100),
    especialidad VARCHAR(100),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

-- Crear tabla empresas si no existe
CREATE TABLE IF NOT EXISTS empresas (
    id_empresa INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    nit VARCHAR(50) UNIQUE NOT NULL,
    razon_social VARCHAR(200) NOT NULL,
    sector VARCHAR(100),
    direccion VARCHAR(200),
    sitio_web VARCHAR(200),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);
