# Panduan Instalasi Sistem PPDB

## Langkah-langkah Instalasi

1. **Buat Database**
   - Buka phpMyAdmin di browser Anda (biasanya http://localhost/phpmyadmin)
   - Buat database baru dengan nama `ppdb_db`

2. **Import Struktur Database**
   - Pilih database `ppdb_db` yang telah dibuat
   - Klik tab "Import" di menu atas
   - Klik "Choose File" dan pilih file `database.sql` dari folder ini
   - Scroll ke bawah dan klik "Go"

3. **Verifikasi Instalasi**
   - Setelah import selesai, Anda akan melihat dua tabel: `students` dan `admins`
   - Tabel `admins` sudah berisi user default:
     - Username: `admin`
     - Password: `admin123`

4. **Akses Sistem**
   - Buka browser dan akses: http://localhost/Web_PPDB/
   - Untuk login admin: http://localhost/Web_PPDB/admin_login.php

## Troubleshooting

Jika mengalami masalah:
1. Pastikan XAMPP sudah berjalan (Apache dan MySQL)
2. Pastikan database `ppdb_db` sudah dibuat
3. Pastikan file `database.sql` sudah diimport dengan benar