CREATE DATABASE IF NOT EXISTS db_ci3_rbac;
USE db_ci3_rbac;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS role_access_menu;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS divisions;
DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(50) NOT NULL
);

CREATE TABLE divisions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  division_id INT NULL,
  work_status ENUM('Sangat Baik','Baik','Perlu Perhatian') NOT NULL DEFAULT 'Baik',
  is_active TINYINT(1) DEFAULT 1,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id),
  CONSTRAINT fk_users_division FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL
);

CREATE TABLE menus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(50) NOT NULL,
  url VARCHAR(50) NOT NULL,
  icon VARCHAR(50) NOT NULL,
  section VARCHAR(40) NOT NULL DEFAULT 'Proyek',
  is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE role_access_menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  menu_id INT NOT NULL,
  CONSTRAINT fk_ram_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_ram_menu FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE
);

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  division_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  status ENUM('belum_mulai','proses','selesai') NOT NULL DEFAULT 'belum_mulai',
  start_date DATE,
  end_date DATE,
  created_by INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_projects_division FOREIGN KEY (division_id) REFERENCES divisions(id),
  CONSTRAINT fk_projects_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  assigned_to INT NULL,
  depends_on_task_id INT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  status ENUM('backlog','todo','in_progress','done') NOT NULL DEFAULT 'backlog',
  start_at DATETIME,
  due_date DATETIME,
  completed_at DATETIME NULL,
  position INT NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tasks_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  CONSTRAINT fk_tasks_assignee FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_tasks_dep FOREIGN KEY (depends_on_task_id) REFERENCES tasks(id) ON DELETE SET NULL
);

INSERT INTO roles (id, role_name) VALUES
(1, 'Administrator'),
(2, 'Project Manager'),
(3, 'Staff');

INSERT INTO divisions (id, name, description) VALUES
(1, 'Divisi Desain UI/UX', 'Perancangan antarmuka, riset pengalaman pengguna, dan sistem desain produk.'),
(2, 'Divisi Engineering', 'Pengembangan aplikasi, integrasi API internal, dan keandalan sistem.'),
(3, 'Divisi Marketing & Ops', 'Eksekusi kampanye digital, distribusi konten, dan operasional bisnis.');

INSERT INTO users (id, name, email, password, role_id, division_id, work_status, is_active) VALUES
(1, 'Raka Pratama', 'admin@mail.com', '$2y$10$Jdnm9GDDf16xyrceR2Mc7OdT7xBB.p47Xzrjlb4JxvH8KKFtpGi7G', 1, 2, 'Sangat Baik', 1),
(2, 'Sinta Dewi', 'operator@mail.com', '$2y$10$Y3ivtmplgni0yCBSahyPyuxnFURPbWt09A3q/3NQSTIjVzW91nwlm', 2, 2, 'Sangat Baik', 1),
(3, 'Dimas Putra', 'staff@mail.com', '$2y$10$sA6pwvW/AGtTCL72pk/1FORvRPZ/bvwZUIz6zSSoBxAabE1oHRA1y', 3, 2, 'Perlu Perhatian', 1),
(4, 'Nadia Kusuma', 'nadia@mail.com', '$2y$10$sA6pwvW/AGtTCL72pk/1FORvRPZ/bvwZUIz6zSSoBxAabE1oHRA1y', 3, 1, 'Sangat Baik', 1),
(5, 'Fajar Hidayat', 'fajar@mail.com', '$2y$10$sA6pwvW/AGtTCL72pk/1FORvRPZ/bvwZUIz6zSSoBxAabE1oHRA1y', 3, 2, 'Baik', 1),
(6, 'Bima Wijaya', 'bima@mail.com', '$2y$10$sA6pwvW/AGtTCL72pk/1FORvRPZ/bvwZUIz6zSSoBxAabE1oHRA1y', 3, 3, 'Baik', 1);

INSERT INTO menus (id, title, url, icon, section, is_active) VALUES
(1, 'Dashboard', 'dashboard', '', 'Proyek', 1),
(2, 'Daftar Proyek', 'projects', '', 'Proyek', 1),
(3, 'Kanban Board', 'projects/board', '', 'Proyek', 1),
(4, 'Divisi & Tim', 'teams', '', 'Tim & Kinerja', 1),
(5, 'Evaluasi Tim', 'evaluations', '', 'Tim & Kinerja', 1),
(6, 'Manajemen Role', 'roles', '', 'Administrasi', 1),
(7, 'Manajemen User', 'users', '', 'Administrasi', 1),
(8, 'Manajemen Menu', 'menus', '', 'Administrasi', 1),
(9, 'Profil Saya', 'profile', '', 'Akun', 1);

INSERT INTO role_access_menu (role_id, menu_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8), (1, 9),
(2, 1), (2, 2), (2, 3), (2, 4), (2, 5), (2, 9),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5), (3, 9);

INSERT INTO projects (id, division_id, name, description, status, start_date, end_date, created_by) VALUES
(1, 1, 'Redesign Portal Karyawan Internal', 'Pembaruan antarmuka portal internal karyawan untuk akses lintas divisi.', 'selesai', '2026-10-01', '2026-11-10', 2),
(2, 2, 'Integrasi API Presensi & Payroll', 'Sinkronisasi otomatis data mesin presensi harian ke modul kalkulasi payroll bulanan.', 'proses', '2026-11-15', '2026-12-28', 2),
(3, 3, 'Kampanye Peluncuran Produk Q4', 'Koordinasi aset kreatif, distribusi media sosial, dan evaluasi konversi peluncuran Q4.', 'proses', '2026-11-20', '2026-12-30', 2),
(4, 2, 'Automasi Laporan KPI Divisi', 'Otomasi agregasi capaian tugas dan ekspor laporan KPI bulanan untuk manajemen.', 'belum_mulai', '2026-12-20', '2027-01-31', 1);

INSERT INTO tasks (id, project_id, assigned_to, depends_on_task_id, title, description, status, start_at, due_date, completed_at, position) VALUES
(1, 1, 4, NULL, 'Riset UX & Wireframe Portal', 'Audit kebutuhan navigasi karyawan dan susun wireframe alur utama.', 'done', '2026-10-02 09:00:00', '2026-10-15 17:00:00', '2026-10-14 15:30:00', 1),
(2, 1, 4, 1, 'Desain Sistem Komponen Argon', 'Standarisasi komponen kartu, badge status, dan tabel responsif.', 'done', '2026-10-16 09:00:00', '2026-10-30 17:00:00', '2026-10-29 16:00:00', 2),
(3, 1, 5, 2, 'Implementasi Layout & UAT', 'Integrasi template ke modul CI3 serta uji coba bersama perwakilan divisi.', 'done', '2026-10-31 09:00:00', '2026-11-10 17:00:00', '2026-11-09 14:20:00', 3),
(4, 2, 5, NULL, 'Skema Database & Endpoint Auth', 'Rancang tabel log presensi dan token autentikasi layanan internal.', 'done', '2026-11-15 09:00:00', '2026-11-25 17:00:00', '2026-11-24 16:45:00', 1),
(5, 2, 3, 4, 'Sinkronisasi Log Mesin Presensi', 'Bangun worker penarik data absensi harian dan validasi duplikasi.', 'in_progress', '2026-11-26 09:00:00', '2026-12-05 17:00:00', NULL, 1),
(6, 2, 3, 5, 'Kalkulasi Lembur & Potongan', 'Hitung jam lembur serta keterlambatan sesuai aturan HR perusahaan.', 'todo', '2026-12-06 09:00:00', '2026-12-08 17:00:00', NULL, 1),
(7, 2, 2, 6, 'Pengujian End-to-End Payroll', 'Verifikasi hasil rekap payroll bersama tim finance sebelum rilis produksi.', 'backlog', '2026-12-16 09:00:00', '2026-12-26 17:00:00', NULL, 1),
(8, 3, 4, NULL, 'Produksi Aset Visual Promosi', 'Buat key visual, banner web, dan materi presentasi peluncuran Q4.', 'done', '2026-11-20 09:00:00', '2026-11-30 17:00:00', '2026-11-29 11:00:00', 1),
(9, 3, 6, 8, 'Distribusi Konten Media Sosial', 'Jadwalkan publikasi harian dan monitor interaksi audiens.', 'in_progress', '2026-12-01 09:00:00', '2026-12-18 17:00:00', NULL, 1),
(10, 3, 6, 9, 'Evaluasi Metrik Konversi Q4', 'Susun laporan CTR, leads masuk, dan efektivitas kanal promosi.', 'todo', '2026-12-19 09:00:00', '2026-12-28 17:00:00', NULL, 1),
(11, 4, 5, NULL, 'Perancangan Query Agregasi KPI', 'Optimasi query ringkasan performa tugas per divisi dan individu.', 'backlog', '2026-12-20 09:00:00', '2027-01-05 17:00:00', NULL, 1),
(12, 4, 3, 11, 'Ekspor Laporan PDF & Excel', 'Implementasi generator dokumen evaluasi bulanan siap unduh.', 'backlog', '2027-01-06 09:00:00', '2027-01-25 17:00:00', NULL, 2);
