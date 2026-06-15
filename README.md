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
| Daftar game | ![Daftar game](screenshots/daftar-game.png) |
| Form tambah game | ![Form tambah game](screenshots/tambah-game.png) |
| Form edit game | ![Form edit game](screenshots/edit-game.png) |
| Tampilan mobile 375px | ![Tampilan mobile 375px](screenshots/mobile.png) |

## Checklist Ketentuan

| Ketentuan | Status |
|---|---|
| Bootstrap Grid, Navbar, Hero Section | Terpenuhi |
| Minimal 3 komponen Bootstrap | Terpenuhi: Button, Alert, Pagination, Navbar |
| CRUD Create, Read, Update, Delete | Terpenuhi untuk admin |
| Role admin dan user | Terpenuhi |
| User log/status dan review game | Terpenuhi |
| Search dan pagination | Terpenuhi |
| JavaScript validation minimal 2 field | Terpenuhi |
| JavaScript confirm hapus dan edit | Terpenuhi |
| Manipulasi DOM | Terpenuhi |
| Minimal 1 penggunaan `addEventListener` selain `onclick` | Terpenuhi |
| Login dengan session | Terpenuhi |
| `password_hash()` dan `password_verify()` | Terpenuhi |
| `config.php` dipisah dari file utama | Terpenuhi |
| Prepared statement | Terpenuhi |
| `htmlspecialchars()` | Terpenuhi |
| Responsive mobile 375px | Terpenuhi |
| Database export struktur dan data contoh | Terpenuhi |

## Keamanan Repository

File berikut tidak ikut dipush karena sudah masuk `.gitignore`:

- `includes/config.php`
- `includes/config.local.php`
- `.env` dan `.env.*`
- file backup, log, temporary, cache, archive lokal, private key, dan upload user

File `database.sql` tetap ikut repository karena menjadi syarat pengumpulan database export.

## Rekomendasi Commit

Gunakan minimal 5 commit bermakna sebelum push ke GitHub.

```bash
git init
git add .
git commit -m "feat: initialize bitfolio project"
git add .
git commit -m "feat: add authentication pages"
git add .
git commit -m "feat: add game crud pages"
git add .
git commit -m "feat: add responsive styling and javascript validation"
git add .
git commit -m "docs: add readme and database export"
```

## Video Demo

Video demo bersifat opsional untuk bonus. Alur demo yang disarankan:

1. Tampilkan landing page dan navbar responsif.
2. Login menggunakan akun user demo.
3. Tampilkan daftar game dari database.
4. Buka detail game, lalu simpan status, rating, dan review.
5. Coba fitur search dan pagination.
6. Logout, lalu login sebagai admin demo.
7. Tambah, edit, dan hapus game sebagai admin.
8. Jelaskan penggunaan role, relasi genre/platform, review, dan status game pada database.
