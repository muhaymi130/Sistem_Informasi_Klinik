🧠 Sistem Informasi Klinik Kesehatan Mental

Dibangun dengan CodeIgniter 4, aplikasi ini dirancang untuk mengelola layanan klinik kesehatan mental mulai dari pendaftaran pasien, manajemen jadwal, rekam medis, hingga laporan administrasi.

<img width="2559" height="1247" alt="image" src="https://github.com/user-attachments/assets/cddd8c33-6d68-4e51-aa74-b16790f8eccc" />


✨ Fitur Utama
👨‍💻 Admin

Manajemen user (Admin, Petugas, Pasien)

Mengatur jadwal dokter/psikolog

Laporan keuangan dan kunjungan

Hak akses penuh terhadap semua fitur

👩‍⚕️ Petugas

Registrasi pasien baru

Input jadwal konsultasi pasien

Mencatat pembayaran layanan

Membantu dokter/psikolog mengelola rekam medis

🧑 Pasien

Registrasi akun secara online

Melihat jadwal konsultasi

Melihat riwayat konsultasi & rekam medis

Melakukan pendaftaran konsultasi

🛠️ Tech Stack

Framework: CodeIgniter 4 (PHP 8+)

Database: MySQL / MariaDB

Frontend: Bootstrap 5 / Tailwind CSS (opsional)

Auth: CI4 Shield / Custom Auth

📋 Prasyarat

PHP >= 8.0

Composer

MySQL / MariaDB

Git

🚀 Instalasi

Clone repository:

git clone https://github.com/username/ci4-mental-clinic.git
cd ci4-mental-clinic


Install dependency:

composer install


Salin file konfigurasi:

cp env .env


Sesuaikan database di file .env:

database.default.hostname = localhost
database.default.database = klinik_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi


Migrasi & seeding database:

php spark migrate
php spark db:seed DatabaseSeeder


Jalankan server development:

php spark serve


Buka di browser: http://localhost:8080

👤 Role Default (contoh)

Admin

Username: admin

Password: admin

Petugas

Username: petugas

Password: petugas

Pasien

Registrasi akun sendiri melalui halaman pasien

📖 Struktur Folder Penting

app/Controllers → Logika utama (Admin, Petugas, Pasien)

app/Models → Query database

app/Views → Halaman (HTML, template, dll.)

public/ → Asset publik (CSS, JS, gambar)

📝 Lisensi

MIT License – bebas digunakan & dikembangkan.
