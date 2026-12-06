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
Class `Mobil` memiliki property `warna`, `merk`, dan `harga` dengan visibility `private`. Object dibuat dengan operator `new` dan perubahan data dilakukan lewat method `gantiWarna()`, sedangkan `tampilkanInfo()` menampilkan data. Dua object (`$mobilA` dan `$mobilB`) terbukti independen: mengubah warna satu object tidak memengaruhi object lainnya.

![Class Mobil](screenshots/class-mobil.png)

### 2. Class Form
Class `Form` menyimpan daftar field dan menghasilkan form HTML melalui `addField()` dan `displayForm()`. Tipe field yang didukung: text, password, textarea, select, radio, dan checkbox. Nilai yang dicetak di-escape agar aman dari XSS.

![Class Form](screenshots/class-form.png)

### 3. Penggunaan Form
Object `Form` dibuat, field ditambahkan (nama, email, password, jenis kelamin, agama, hobi, alamat), lalu form ditampilkan di halaman. Semua jenis input diuji, termasuk checkbox yang dapat mengirim lebih dari satu nilai.

![Penggunaan Form](screenshots/penggunaan-form.png)

### 4. Koneksi Database
Class `Database` membaca konfigurasi dari `config.php` dan membuka koneksi MySQLi. Koneksi berhasil ditandai dengan pesan "Koneksi database berhasil". Operasi insert dan delete memakai prepared statement untuk mencegah SQL injection.

![Koneksi Database](screenshots/koneksi-database.png)

### 5. Struktur Direktori
Project dibagi menjadi `class/` (class library), `module/` (fitur per modul), `template/` (layout bersama), serta `index.php`, `config.php`, dan `.htaccess` di root.

![Struktur Direktori](screenshots/struktur-direktori.png)

### 6. Template
Template terdiri dari `header.php`, `sidebar.php`, dan `footer.php` yang membungkus konten setiap modul sehingga tampilan seragam di semua halaman.

![Template](screenshots/template.png)

### 7. Routing
`index.php` berfungsi sebagai front controller yang membaca path URL, mencocokkannya dengan whitelist route, lalu memuat modul yang sesuai. URL yang tidak terdaftar menampilkan halaman 404. `.htaccess` meneruskan URL bersih ke `index.php`.

![Routing](screenshots/routing.png)

### 8. Hasil Pengujian CRUD
Seluruh operasi diuji: tambah data, tampil data, ubah data, dan hapus data, termasuk input berisi tanda kutip dan karakter khusus. Navigasi antar halaman serta route tidak valid (404) juga berjalan sesuai harapan.

![Hasil Pengujian CRUD](screenshots/pengujian-crud.png)

> Simpan screenshot di folder `screenshots/` dengan nama file seperti di atas.
