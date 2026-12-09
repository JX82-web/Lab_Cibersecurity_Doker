CREATE DATABASE IF NOT EXISTS typejuggling;
USE typejuggling;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(32) NOT NULL UNIQUE,
    password_hash CHAR(32) NOT NULL,
    role VARCHAR(16) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(64) NOT NULL
);

INSERT INTO users (username, password_hash, role) VALUES
    ('admin', '0192023a7bbd73250516f069df18b500', 'admin'),
    ('roky', '18557721bf63a5598a4494af8e1c9e98', 'user'),
    ('operator', 'cea7a8aacb81ef306ffb9d90ff5af1f0', 'operator')
ON DUPLICATE KEY UPDATE
    password_hash = VALUES(password_hash),
    role = VALUES(role);

INSERT INTO products (name, description, category) VALUES
    ('Northstar Relay Module', 'Industrial relay controller for warehouse automation.', 'Automation'),
    ('Warehouse Sensor Kit', 'Environmental sensor package for logistics operations.', 'Sensors'),
    ('Cold Chain Gateway', 'Gateway for monitoring temperature-sensitive shipments.', 'Logistics'),
    ('Maintenance Interface', 'Service interface used by authorized maintenance staff.', 'Maintenance');
