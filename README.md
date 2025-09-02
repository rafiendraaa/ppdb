# Sistem Pendaftaran Peserta Didik Baru (PPDB)

Sistem ini memungkinkan calon siswa untuk mendaftar secara online dan admin untuk mengelola data pendaftar.

## Fitur

### Untuk Calon Siswa:
- Pendaftaran online dengan formulir lengkap
- Login untuk melihat status pendaftaran
- Melihat detail data pendaftaran

### Untuk Admin:
- Login khusus admin
- Mengelola data pendaftar
- Mencari dan memfilter berdasarkan nama atau NISN
- Mengubah status pendaftaran (pending, diterima, ditolak)
- Mengekspor data ke file CSV

### Keamanan:
- Validasi input
- Enkripsi password
- Token CSRF untuk mencegah penyalahgunaan

## Instalasi

1. **Import Database**
   - Buat database baru dengan nama `ppdb_db`
   - Import file `database.sql` ke database tersebut

2. **Konfigurasi**
   - Sesuaikan pengaturan database di file `config.php` jika diperlukan

3. **Akses Sistem**
   - Halaman utama: `index.php`
   - Login admin: `admin_login.php`
   - Default admin:
     - Username: `admin`
     - Password: `admin123`

## Struktur Database

### Tabel `students`
- `id`: ID unik (auto increment)
- `nisn`: Nomor Induk Siswa Nasional (unik)
- `name`: Nama lengkap
- `gender`: Jenis kelamin (Laki-laki/Perempuan)
- `birth_place`: Tempat lahir
- `birth_date`: Tanggal lahir
- `address`: Alamat
- `school_origin`: Asal sekolah
- `major_choice`: Pilihan jurusan
- `father_name`: Nama ayah
- `mother_name`: Nama ibu
- `parent_income`: Penghasilan orang tua
- `phone`: Nomor telepon
- `email`: Alamat email
- `documents`: Dokumen (untuk pengembangan selanjutnya)
- `registration_date`: Tanggal pendaftaran
- `status`: Status pendaftaran (pending/accepted/rejected)
- `password`: Password (terenkripsi)

### Tabel `admins`
- `id`: ID unik (auto increment)
- `username`: Username admin
- `password`: Password admin (terenkripsi)

## Fitur Keamanan

1. **Validasi Input**: Semua input divalidasi di sisi server
2. **Enkripsi Password**: Menggunakan fungsi `password_hash()` dan `password_verify()`
3. **Token CSRF**: Melindungi dari serangan CSRF
4. **Session Management**: Menggunakan session PHP yang aman

## Pengembangan Selanjutnya

Fitur yang dapat ditambahkan:
- Upload dokumen
- Verifikasi email
- Notifikasi status
- Dashboard statistik untuk admin
- Manajemen jurusan
- Manajemen admin

## Troubleshooting

Jika mengalami masalah:
1. Pastikan database sudah diimport dengan benar
2. Periksa koneksi database di `config.php`
3. Pastikan ekstensi PDO MySQL sudah diaktifkan di PHP