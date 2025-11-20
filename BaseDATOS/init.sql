-- Script para inicializar la base de datos de usuarios
-- Conectar a la base de datos usuarios_db
\c usuarios_db;

-- Crear la tabla usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE NOT NULL
);

-- Crear índices para mejorar las búsquedas
CREATE INDEX IF NOT EXISTS idx_usuarios_nombre ON usuarios(nombre);
CREATE INDEX IF NOT EXISTS idx_usuarios_apellido ON usuarios(apellido);
CREATE INDEX IF NOT EXISTS idx_usuarios_fecha_nacimiento ON usuarios(fecha_nacimiento);

-- Insertar algunos datos de ejemplo solo si la tabla está vacía
INSERT INTO usuarios (nombre, apellido, fecha_nacimiento)
SELECT nombre, apellido, fecha_nacimiento::date FROM (VALUES
    ('Juan', 'Pérez', '1990-05-15'),
    ('María', 'González', '1985-12-03'),
    ('Carlos', 'López', '1992-08-20'),
    ('Ana', 'Martínez', '1988-02-14'),
    ('Pedro', 'Rodríguez', '1995-11-30'),
    ('Lulu', 'Quijano', '1995-11-30')
) AS v(nombre, apellido, fecha_nacimiento)
WHERE NOT EXISTS (SELECT 1 FROM usuarios);

-- Mostrar los datos
SELECT * FROM usuarios;