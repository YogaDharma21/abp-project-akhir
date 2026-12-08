CREATE DATABASE IF NOT EXISTS db_ci3_rbac;
USE db_ci3_rbac;

CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS menus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(50) NOT NULL,
  url VARCHAR(50) NOT NULL,
  icon VARCHAR(50) NOT NULL,
  is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS role_access_menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  menu_id INT NOT NULL
);

INSERT INTO roles (id, role_name) VALUES
(1, 'Administrator'),
(2, 'Operator');

INSERT INTO menus (id, title, url, icon, is_active) VALUES
(1, 'Dashboard', 'dashboard', 'ni ni-tv-2 text-primary', 1),
(2, 'Manajemen Role', 'roles', 'ni ni-key-25 text-info', 1),
(3, 'Manajemen User', 'users', 'ni ni-circle-08 text-warning', 1),
(4, 'Profil Saya', 'profile', 'ni ni-single-02 text-dark', 1),
(5, 'Manajemen Menu', 'menus', 'ni ni-bullet-list-67 text-success', 1);

INSERT INTO role_access_menu (role_id, menu_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 1), (2, 4);
