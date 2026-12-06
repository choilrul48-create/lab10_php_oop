# Lab10Web — PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: penerapan konsep OOP pada PHP, class library (Form dan Database), serta aplikasi modular dengan front controller dan routing.

## Deskripsi Project

Aplikasi CRUD sederhana yang disusun secara modular:

- **Class `Mobil` / `Mahasiswa`** — latihan class, object, property, method, constructor, dan visibility.
- **Class `Form`** — menghasilkan field `text`, `password`, `textarea`, `select`, `radio`, dan `checkbox` secara dinamis.
- **Class `Database`** — koneksi MySQLi dan operasi data menggunakan prepared statement.
- **Front controller & routing** — semua request masuk lewat `index.php` dengan whitelist route dan halaman 404.

## Kebutuhan Perangkat

- PHP 7.4+ dan Apache (XAMPP/Laragon) dengan `mod_rewrite` aktif
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Clone repository ini ke docroot web server (mis. `htdocs/lab10_php_oop`).
2. Jalankan Apache dan MySQL.
3. Pastikan `AllowOverride All` aktif agar `.htaccess` berfungsi.
4. Sesuaikan `RewriteBase` di `.htaccess` dengan nama folder project.

## Konfigurasi Database

1. Buat database dan tabel:

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE
);
```

2. Sesuaikan `config.php`:

```php
$config = [
  "host"     => "localhost",
  "username" => "root",
  "password" => "",
  "db_name"  => "latihan_oop"
];
```

> Jangan mengunggah kredensial database produksi ke repository publik.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php          # front controller / router
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Daftar Route

| URL                              | File                          |
|----------------------------------|-------------------------------|
| `/lab10_php_oop/artikel/index`   | `module/artikel/index.php`    |
| `/lab10_php_oop/artikel/tambah`  | `module/artikel/tambah.php`   |
| `/lab10_php_oop/artikel/ubah`    | `module/artikel/ubah.php`     |
| route lain                       | Halaman 404                   |

## Langkah Pengujian

1. Buka `/lab10_php_oop/artikel/index` — daftar artikel tampil.
2. Buka `/lab10_php_oop/artikel/tambah` — form tampil dan data dapat disimpan.
3. Uji route `artikel/ubah` serta operasi insert, update, dan delete.
4. Uji input dengan tanda kutip dan karakter khusus.
5. Buka `/lab10_php_oop/admin/rahasia` — harus menampilkan 404.

## Kendala dan Solusi

| Kendala | Solusi |
|---------|--------|
| _(isi kendala yang dialami)_ | _(isi solusi yang dilakukan)_ |

## Hasil Praktikum

### 1. Class Mobil

![Tampilan Halaman Web](foto/1.jpg)

![Tampilan Halaman Web](foto/1a.jpg)

### 2. Class Form dan Penggunaan Form

![Tampilan Halaman Web](foto/2.jpg)

![Tampilan Halaman Web](foto/2a.jpg)



### 3. Koneksi Database

![Tampilan Halaman Web](foto/3.jpg)

![Tampilan Halaman Web](foto/3a.jpg)

![Tampilan Halaman Web](foto/3s.jpg)


### 4. Struktur Direktori

![Tampilan Halaman Web](foto/4.jpg)



### 5. Template

![Tampilan Halaman Web](foto/5.jpg)

![Tampilan Halaman Web](foto/5a.jpg)

### 6. Routing

![Tampilan Halaman Web](foto/5s.jpg)

