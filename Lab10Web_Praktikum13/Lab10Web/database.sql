CREATE DATABASE IF NOT EXISTS db_lab10web
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_lab10web;

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, isi) VALUES
('Pengenalan Pemrograman Web', 'Dasar-dasar HTML, CSS, dan JavaScript untuk membangun halaman web modern.'),
('Struktur Data Array pada PHP', 'Cara mengelola kumpulan data menggunakan indexed dan associative array.'),
('Koneksi Database dengan MySQLi', 'Langkah aman menghubungkan aplikasi PHP ke MySQL menggunakan MySQLi.'),
('Keamanan dengan Prepared Statement', 'Mencegah serangan SQL Injection pada query database PHP.'),
('Memahami Konsep Session dan Cookie', 'Manajemen autentikasi pengguna dan penyimpanan status login.'),
('Pengantar REST API Sederhana', 'Membuat endpoint PHP yang mengembalikan respons dalam format JSON.'),
('Fetch API pada JavaScript Modern', 'Mengirim permintaan HTTP secara asynchronous tanpa memuat ulang halaman.'),
('Teknik Debounce pada Pencarian', 'Menunda eksekusi request agar server tidak terbebani saat pengguna mengetik cepat.'),
('Pagination Server-Side dengan LIMIT dan OFFSET', 'Membagi data besar menjadi beberapa halaman agar performa tetap ringan.'),
('Testing Fungsional Aplikasi Web', 'Menyusun test case, hasil yang diharapkan, dan verifikasi PASS/FAIL.'),
('Debugging Menggunakan Chrome DevTools', 'Memeriksa tab Console dan Network untuk melacak error frontend maupun API.'),
('Audit Performa dengan Lighthouse', 'Mengukur kecepatan muat halaman, jumlah request, dan peluang optimasi.'),
('Evaluasi Usability Aplikasi Web', 'Mengamati skenario tugas pengguna untuk meningkatkan kenyamanan navigasi.'),
('Pencegahan XSS dengan textContent', 'Menampilkan data dari server secara aman agar tidak dieksekusi sebagai skrip.'),
('Manajemen Error pada Aplikasi PHP', 'Menggunakan try-catch dan error_log tanpa membocorkan detail ke pengguna.');
