CREATE DATABASE IF NOT EXISTS typejuggling;

USE typejuggling;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash CHAR(32) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(80) NOT NULL
);

INSERT IGNORE INTO users (username, password_hash, role)
VALUES
    ('rocky', MD5('minicooper'), 'user'),
    ('operator', MD5('warehouse2026'), 'operator'),
    ('admin', MD5('admin123'), 'admin');

INSERT INTO products (name, description, category)
VALUES
    ('Northstar Keyboard', 'Mechanical keyboard for office deployments.', 'Input'),
    ('Atlas Mouse', 'Precision wireless mouse for service desks.', 'Input'),
    ('Helios Monitor', '27-inch display for operations workstations.', 'Displays'),
    ('Vector Dock', 'USB-C docking station for field equipment.', 'Accessories');
