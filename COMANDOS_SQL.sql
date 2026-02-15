-- ==================================================
-- COMANDOS SQL ÚTILES PARA EL SISTEMA DE USUARIOS
-- ==================================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS laravel_users;
USE laravel_users;

-- ==================================================
-- VER ESTRUCTURA DE TABLAS
-- ==================================================

-- Ver todos los usuarios
SELECT id, name, email, created_at, updated_at FROM users;

-- Ver usuarios con información de fechas formateadas
SELECT 
    id,
    name,
    email,
    DATE_FORMAT(created_at, '%d/%m/%Y %H:%i:%s') as 'Registrado',
    DATE_FORMAT(updated_at, '%d/%m/%Y %H:%i:%s') as 'Actualizado'
FROM users;

-- Contar total de usuarios
SELECT COUNT(*) as 'Total Usuarios' FROM users;

-- ==================================================
-- CREAR USUARIOS MANUALMENTE
-- ==================================================

-- Insertar usuario administrativo (contraseña: password)
INSERT INTO users (name, email, password, created_at, updated_at) 
VALUES (
    'Admin',
    'admin@example.com',
    '$2y$12$qkb4WiS/VQBEzVCt/YZZeO0K1d5UIlZ8.ZBj1mKvJHOqSKKZqVqhq',
    NOW(),
    NOW()
);

-- Insertar usuario de prueba
INSERT INTO users (name, email, password, created_at, updated_at) 
VALUES (
    'Usuario de Prueba',
    'prueba@example.com',
    '$2y$12$qkb4WiS/VQBEzVCt/YZZeO0K1d5UIlZ8.ZBj1mKvJHOqSKKZqVqhq',
    NOW(),
    NOW()
);

-- ==================================================
-- ACTUALIZAR USUARIOS
-- ==================================================

-- Cambiar nombre de un usuario
UPDATE users SET name = 'Nuevo Nombre' WHERE email = 'admin@example.com';

-- Cambiar email de un usuario
UPDATE users SET email = 'newemail@example.com' WHERE id = 1;

-- ==================================================
-- ELIMINAR DATOS
-- ==================================================

-- Eliminar un usuario específico
DELETE FROM users WHERE email = 'prueba@example.com';

-- Eliminar todos los usuarios (¡CUIDADO!)
DELETE FROM users;

-- ==================================================
-- BUSCAR Y FILTRAR
-- ==================================================

-- Buscar usuario por email
SELECT * FROM users WHERE email LIKE '%example%';

-- Buscar usuario por nombre
SELECT * FROM users WHERE name LIKE '%Admin%';

-- Usuarios registrados en el último día
SELECT * FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY);

-- ==================================================
-- INFORMACIÓN DE LA BASE DE DATOS
-- ==================================================

-- Ver todas las tablas
SHOW TABLES;

-- Ver estructura de la tabla users
DESCRIBE users;

-- Ver información del tablespace
SELECT 
    TABLE_NAME,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) as 'Tamaño (MB)'
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE()
ORDER BY (data_length + index_length) DESC;

-- ==================================================
-- OPERACIONES DE MANTENIMIENTO
-- ==================================================

-- Verificar integridad de la tabla
CHECK TABLE users;

-- Reparar tabla si hay corrupción
REPAIR TABLE users;

-- Optimizar tabla
OPTIMIZE TABLE users;

-- ==================================================
-- RESETEAR AUTO_INCREMENT
-- ==================================================

-- Ver el siguiente ID
SELECT AUTO_INCREMENT FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = 'users';

-- Resetear el AUTO_INCREMENT
ALTER TABLE users AUTO_INCREMENT = 1;

-- ==================================================
-- EJEMPLOS DE CONSULTAS COMPLEJAS
-- ==================================================

-- Usuarios registrados por fecha
SELECT 
    DATE(created_at) as 'Fecha',
    COUNT(*) as 'Cantidad'
FROM users
GROUP BY DATE(created_at)
ORDER BY DATE(created_at) DESC;

-- Usuarios ordenados alfabéticamente
SELECT id, name, email 
FROM users 
ORDER BY name ASC;

-- Contar usuarios con mismo dominio de email
SELECT 
    SUBSTRING_INDEX(email, '@', -1) as 'Dominio',
    COUNT(*) as 'Cantidad'
FROM users
GROUP BY SUBSTRING_INDEX(email, '@', -1);

-- ==================================================
-- NOTAS DE SEGURIDAD
-- ==================================================

/*
IMPORTANTE:
1. Las contraseñas están hasheadas con bcrypt ($2y$12$...)
2. No cambies contraseñas usando UPDATE directo en la tabla
3. Usa Laravel para cambiar contraseñas: Hash::make('password')
4. Hash de ejemplo: '$2y$12$qkb4WiS/VQBEzVCt/YZZeO0K1d5UIlZ8.ZBj1mKvJHOqSKKZqVqhq' = 'password'
5. Para insertar un nuevo usuario de forma manual, genera el hash correspondiente
*/
