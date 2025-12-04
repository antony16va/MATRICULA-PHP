CREATE DATABASE IF NOT EXISTS sistema_matricula;
USE sistema_matricula;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    tipo ENUM('estudiante', 'docente', 'admin') NOT NULL DEFAULT 'estudiante',
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_tipo (tipo)
);

CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    creditos INT NOT NULL,
    horas_semanales INT NOT NULL,
    docente_id INT,
    cupo_maximo INT NOT NULL DEFAULT 30,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (docente_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado),
    INDEX idx_docente (docente_id)
);

CREATE TABLE IF NOT EXISTS matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    curso_id INT NOT NULL,
    fecha_matricula DATE NOT NULL,
    estado ENUM('activo', 'cancelado', 'completado') NOT NULL DEFAULT 'activo',
    nota_final DECIMAL(4,2) DEFAULT NULL,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_matricula (estudiante_id, curso_id, estado),
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_curso (curso_id),
    INDEX idx_estado (estado)
);

INSERT INTO usuarios (username, email, password, nombre, apellido, tipo) VALUES
('admin', 'admin@unfv.edu.pe', '$2a$12$UiiXJtbc27Qdp1w/g.SkMeYADQAXQ1rXq6L6JxmnBWd1SeVNvDMmq', 'Administrador', 'Sistema', 'admin'),
('docente', 'docente@unfv.edu.pe', '$2a$12$UiiXJtbc27Qdp1w/g.SkMeYADQAXQ1rXq6L6JxmnBWd1SeVNvDMmq', 'Giancarlo', 'Castillo', 'docente'),
('alumno', 'estudiante@unfv.edu.pe', '$2a$12$UiiXJtbc27Qdp1w/g.SkMeYADQAXQ1rXq6L6JxmnBWd1SeVNvDMmq', 'Jhony', 'Borbor', 'estudiante');
