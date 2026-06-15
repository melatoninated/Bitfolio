# Bitfolio

Bitfolio adalah aplikasi web berbasis PHP dan MySQL untuk mencatat, mengelola, dan menampilkan katalog game. Project ini dibuat untuk tugas Praktikum Pemrograman Web 1 dengan fitur CRUD admin, akun user untuk log/review game, autentikasi login, validasi JavaScript, layout responsif Bootstrap, dan koneksi database MySQL.

## Fitur Utama

- Landing page dengan navbar responsif, hero section, dan ringkasan data.
- Login dan register menggunakan session PHP.
- Role-based access: admin mengelola katalog, user melakukan log dan review game.
- Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- CRUD data game untuk admin: tambah, tampil, edit, dan hapus.
- User dapat memilih status game seperti played, playing, wishlist, backlog, dan dropped.
- User dapat memberi rating dan review pada game yang dipilih.
- Relasi many-to-many untuk game, genre, dan platform.
- Halaman daftar game dengan search dan pagination sederhana.
- Validasi form menggunakan JavaScript sebelum submit.
- Konfirmasi edit dan hapus menggunakan JavaScript `confirm()`.
- Manipulasi DOM untuk pesan error inline dan hint pencarian.
- Prepared statement untuk query database.
- Output user menggunakan `htmlspecialchars()`.

## Teknologi

- PHP 8
- MySQL / MariaDB
- Bootstrap 5
- JavaScript
- HTML dan CSS
- XAMPP / Laragon

## Struktur Folder

```text
bitfolio/
|-- assets/
|   |-- css/style.css
|   |-- js/app.js
|   `-- img/
|-- includes/
|   |-- config.example.php
|   |-- functions.php
|   |-- auth.php
|   |-- header.php
|   `-- footer.php
|-- pages/
|   |-- login.php
|   |-- register.php
|   |-- logout.php
|   |-- games.php
|   |-- game_create.php
|   |-- game_edit.php
|   |-- game_delete.php
|   `-- game_detail.php
|-- screenshots/
|-- index.php
|-- database.sql
|-- .gitignore
`-- README.md
```

Catatan: `includes/config.php` tidak ditampilkan pada struktur repository karena berisi konfigurasi lokal dan sudah masuk `.gitignore`. Gunakan `includes/config.example.php` sebagai template.

## Cara Menjalankan

1. Salin folder `bitfolio` ke dalam folder `htdocs` XAMPP atau folder web root Laragon.
2. Jalankan Apache dan MySQL dari XAMPP/Laragon.
3. Buat file konfigurasi lokal:

```bash
cp includes/config.example.php includes/config.php
```

Jika menggunakan Windows PowerShell:

```powershell
Copy-Item includes/config.example.php includes/config.php
```

4. Sesuaikan konfigurasi database di `includes/config.php` jika berbeda dari konfigurasi lokal.
5. Buka phpMyAdmin, lalu import file `database.sql`.
6. Buka aplikasi melalui browser:

```text
http://localhost/bitfolio
```

## Akun Demo

```text
Admin username: naufal
Password: password123

User username: raka
Password: password123
```

Akun user dummy lain seperti `salsa`, `dimas`, dan `alya` juga memakai password yang sama.

## Screenshot

Screenshot tampilan aplikasi disimpan di folder `screenshots/`.

| Halaman | File |
|---|---|
| Beranda | ![Beranda](screenshots/beranda.png) |
| Daftar game | ![Daftar game](screenshots/daftarGame.png) |
| Form tambah game | ![Form tambah game](screenshots/tambahGame.png) |
| Form edit game | ![Form edit game](screenshots/editGame.png) |
| Tampilan mobile 375px | ![Tampilan mobile 375px](screenshots/mobile.png) |

Screenshot tambahan:

| Tampilan | File |
|---|---|
| Beranda - bagian 2 | ![Beranda bagian 2](screenshots/beranda2.png) |
| Beranda - bagian 3 | ![Beranda bagian 3](screenshots/beranda3.png) |
| Beranda - bagian 4 | ![Beranda bagian 4](screenshots/beranda4.png) |

