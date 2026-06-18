-- Tabla original
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texto VARCHAR(100)
);

-- NUEVA TABLA: Usuarios
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    email VARCHAR(100)
);

-- Inserts iniciales
INSERT IGNORE INTO clientes (nombre, email) VALUES ('Meylin', 'meylinvelasquez@exam.com');
