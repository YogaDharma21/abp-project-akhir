# Nusantara Digital - Sistem Manajemen Proyek & Evaluasi Kinerja Tim

Aplikasi internal perusahaan berbasis **CodeIgniter 3**, **Role-Based Access Control (RBAC)**, dan tema **Argon Dashboard Monokrom** (hitam-putih minimal) untuk mengelola proyek lintas divisi, papan tugas Kanban, jadwal dependensi tugas, dan evaluasi kinerja anggota tim.

## Fitur Utama

- **Dashboard & Peta Timeline (`/dashboard`)**
  - Ringkasan jumlah proyek, tugas aktif, tugas selesai, dan ketepatan deadline.
  - Grafik Gantt interaktif (`Hours`, `Day`, `Week`, `Month`) lengkap dengan kurva dependensi SVG antar tugas serta pemilih proyek langsung.
  - 3 kartu ringkasan progres divisi beserta sparkline.
- **Daftar Proyek (`/projects`)**
  - Pengelolaan proyek internal per divisi (tambah & edit via modal popup, filter divisi, progress bar, serta hitungan tugas `Belum`, `Proses`, `Selesai`).
- **Kanban Board 3 Kolom (`/projects/board`)**
  - Papan tugas drag-and-drop dengan 3 status (`To Do`, `In Progress`, `Done`) dan pemilih proyek langsung.
  - Role `Administrator` dan `Project Manager` dapat membuat, mengedit, menghapus, dan memindahkan semua tugas; `Staff` hanya dapat memindahkan tugas yang ditugaskan kepadanya.
- **Divisi & Tim (`/teams`)**
  - CRUD divisi internal via modal popup, penugasan divisi anggota, dan tabel beban tugas aktif per karyawan.
- **Evaluasi Kinerja Tim (`/evaluations`)**
  - Pemantauan jumlah tugas selesai, ketepatan deadline (`Tepat` vs `Telat`), pembaruan status kerja (`Sangat Baik`, `Baik`, `Perlu Perhatian`) oleh `Administrator` / `Project Manager`, serta modal `Lihat Tugas`.
  - Role `Staff` hanya melihat ringkasan kinerja miliknya sendiri (read-only).
- **Manajemen RBAC & Akun (`/roles`, `/users`, `/menus`, `/profile`)**
  - CRUD Role, User, dan Menu Dinamis melalui modal popup, pengaturan hak akses per role langsung dari tabel `Manajemen Menu` maupun matriks `Manajemen Role`, serta halaman `Profil Saya` untuk ganti password dan logout.

## Struktur Role RBAC

| Role | Hak Akses Utama |
|---|---|
| `Administrator` | Akses penuh seluruh modul proyek, divisi, evaluasi, serta manajemen Role, User, dan Menu RBAC |
| `Project Manager` | Kelola divisi, proyek, tugas Kanban, dan ubah status kerja anggota tim |
| `Staff` | Lihat proyek & divisi, geser tugas miliknya di Kanban, dan lihat evaluasi pribadi |

## Teknologi

- **Backend:** PHP 8.3, CodeIgniter 3
- **Database:** MySQL 8 (`db_ci3_rbac`)
- **Frontend:** Argon Dashboard (Bootstrap 5), CSS Monokrom ([minimal-mono.css](assets/css/minimal-mono.css)), SVG Icons, SweetAlert2

## Instalasi Lokal (Laragon)

1. Letakkan proyek di `C:\laragon\www\ci3-rbac-starterkit`.
2. Aktifkan Apache dan MySQL di Laragon.
3. Impor skema dan data awal dari [database_rbac.sql](database_rbac.sql):
   ```powershell
   Get-Content database_rbac.sql | Out-String | cmd /c "mysql -u root"
   ```
4. Pastikan konfigurasi koneksi database di `application/config/database.php` sesuai dengan MySQL lokal (`hostname: localhost`, `username: root`, `database: db_ci3_rbac`).
5. Buka `http://localhost/ci3-rbac-starterkit/` di browser.

## Akun Demo (`db_ci3_rbac`)

| Role | Nama | Email | Password |
|---|---|---|---|
| Administrator | Raka Pratama | `admin@mail.com` | `admin123` |
| Project Manager | Sinta Dewi | `operator@mail.com` | `operator123` |
| Staff | Dimas Putra | `staff@mail.com` | `staff123` |
| Staff | Nadia Kusuma | `nadia@mail.com` | `staff123` |
| Staff | Fajar Hidayat | `fajar@mail.com` | `staff123` |
| Staff | Bima Wijaya | `bima@mail.com` | `staff123` |
