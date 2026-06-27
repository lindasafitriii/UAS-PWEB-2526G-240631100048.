# Sistem Inventaris Barang

## Nama
Linda Safitri Andriani

## NIM
(240631100048)

## Judul Aplikasi
Sistem Inventaris Barang Berbasis Web

## Deskripsi Singkat
Sistem Inventaris Barang merupakan aplikasi berbasis web yang digunakan untuk mengelola data inventaris barang. Aplikasi ini memiliki fitur untuk menambahkan data barang, menampilkan daftar barang, mengubah data barang, dan menghapus data barang. Data disimpan menggunakan database MySQL sehingga pengelolaan inventaris menjadi lebih mudah dan terorganisir.

## Screenshot Aplikasi

## Struktur Database

**Nama Database:** `db_inventaris`

**Tabel:** `barang`

| Field | Tipe Data |
|-------|-----------|
| id | INT (Primary Key, Auto Increment) |
| nama_barang | VARCHAR(100) |
| kategori | VARCHAR(50) |
| jumlah | INT |
| kondisi | VARCHAR(50) |
| lokasi | VARCHAR(11) |

## Cara Menjalankan Aplikasi

1. Install XAMPP.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Salin folder project ke dalam folder `htdocs`.
4. Buka phpMyAdmin.
5. Buat database dengan nama `db_inventaris`.
6. Import file `database.sql` ke dalam database.
7. Buka browser dan akses:
   ```
   http://localhost/nama_folder_project
   ```
8. Aplikasi siap digunakan.

## Teknologi yang Digunakan

- HTML
- CSS
- PHP
- MySQL
- XAMPP
- Visual Studio Code