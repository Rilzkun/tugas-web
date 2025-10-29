# CRUD Mahasiswa (PHP Native)

## Deskripsi
Aplikasi sederhana untuk mengelola data mahasiswa menggunakan **PHP Native** dan **MySQL**.  
Mendukung operasi **Create, Read, Update, Delete (CRUD)** lengkap dengan pencarian dan pagination.  
Desain minimalis dengan CSS modern.

---

## Fitur
- Tambah data mahasiswa (Create) dengan validasi server-side
- Lihat daftar mahasiswa (Read) dengan pencarian keyword
- Detail mahasiswa per item (Read Detail)
- Edit data mahasiswa (Update)
- Hapus mahasiswa dengan konfirmasi (Delete)
- Pagination, 5 data per halaman
- Sanitasi input dan prepared statement untuk keamanan

---

## Kebutuhan Sistem
- PHP 8.0 atau lebih tinggi
- MySQL 
- Web server lokal: Laragon


---

## Instalasi & Konfigurasi
1. Clone repository atau download ZIP project:
   ```bash
   git clone <repository-url>

2. Import database MySQL:

Buat database crud_mahasiswa dan jalankan skrip SQL:

```sql
CREATE TABLE mahasiswa (
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(64) NOT NULL,
email VARCHAR(64) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

3. Konfigurasi koneksi database di config.php:
```php

<?php
$host = 'localhost';
$db   = 'crud_mahasiswa';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal.");
}
?>

```

4. Jalankan project di browser:
http://localhost/crud_mahasiswa


5. Struktur Folder
/crud_mahasiswa/
─ config.php       # Koneksi database
─ index.php        # Daftar mahasiswa + search + pagination
─ create.php       # Tambah mahasiswa
─ detail.php       # Detail mahasiswa
─ edit.php         # Edit mahasiswa
─ delete.php       # Hapus mahasiswa
─ style.css        # Styling aplikasi
─ README.md        # Dokumentasi
