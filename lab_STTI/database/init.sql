CREATE DATABASE IF NOT EXISTS stti_db;
USE stti_db;
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS migrations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username,email,password,role) VALUES
('guest','guest@stti.local','f05833449a89a965cf5a729d22cdf227cca97f7d780eb10eb4533affd37eddf5','user'),
('sector','sector@stti.local','433820daee95a82ddba8bccd4e6dcb50abbee2b175197fe852c617c97219ca42','user'),
('admin','admin@stti.local','d93c042d97718a522746b1cf3f9413b1da7d68f4a45d16c2be26bb217b99dfbb','admin');

CREATE TABLE migrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL,
  name VARCHAR(120) NOT NULL,
  status VARCHAR(30) NOT NULL,
  owner VARCHAR(80) NOT NULL,
  description TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO migrations (code,name,status,owner,description) VALUES
('NB-MIG-2026-04','Northbridge application migration','ACTIVE','michael','Legacy application transition package retained for compatibility.'),
('NB-MIG-2026-03','Identity archive consolidation','COMPLETED','sandra','Historical identity and access records.'),
('NB-MIG-2026-02','Reporting cluster relocation','ARCHIVED','david','Closed migration with retained operational artifacts.');

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  audience VARCHAR(20) NOT NULL,
  title VARCHAR(120) NOT NULL,
  body TEXT NOT NULL,
  level VARCHAR(20) NOT NULL DEFAULT 'info',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO notifications (audience,title,body,level) VALUES
('all','Maintenance window','Scheduled platform maintenance is complete.','info'),
('user','Migration review','Two migration packages are waiting for review.','warning'),
('admin','Legacy export service','The legacy export endpoint remains enabled for migration compatibility.','warning');

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  action VARCHAR(80),
  details VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO audit_logs (username,action,details) VALUES
('system','bootstrap','STTI operations database initialized'),
('michael','migration','NB-MIG-2026-04 marked retained');
