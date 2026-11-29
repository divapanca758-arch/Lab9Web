# Lab9Web - Praktikum 9: PHP Modular

Repository ini berisi hasil Praktikum 9 mata kuliah Pemrograman Web: modularisasi program PHP memakai template bersama, function/helper, struktur direktori terpisah, dan routing sederhana berbasis parameter URL. Hasil akhirnya adalah aplikasi CRUD pengguna yang seluruh halamannya diakses lewat satu router (`index.php`).

## Identitas

| Keterangan | Isi |
|---|---|
| Nama | Diva Oktiana Panca Ramadani |
| NIM | 312510313 |
| Mata kuliah | Pemrograman Web |

## Tujuan Praktikum

1. Memahami konsep dan manfaat modularisasi program.
2. Membedakan include, require, include_once, dan require_once.
3. Membuat template header dan footer yang dipakai bersama.
4. Membuat function PHP dengan parameter dan nilai kembalian, lalu memisahkannya ke file helper.
5. Menyusun struktur direktori aplikasi secara modular.
6. Membuat router dengan whitelist rute dan halaman 404.
7. Menerapkan modularisasi dan routing pada aplikasi CRUD database.

## Fitur Aplikasi

- Template layout bersama (header, navigasi, footer) dengan menu aktif.
- Router tunggal dengan whitelist rute dan halaman 404 (status HTTP 404).
- CRUD pengguna: lihat, tambah, ubah, hapus.
- Validasi input di server dan query aman memakai PDO prepared statement.
- Penghapusan hanya lewat metode POST dengan perlindungan CSRF.
- Pesan sukses/gagal (flash message) setelah setiap operasi.
- Opsional: URL ringkas dengan .htaccess.

## Kebutuhan Perangkat

| Perangkat | Keterangan |
|---|---|
| Web server | Apache (XAMPP atau Laragon) |
| PHP | Versi 8.0 atau lebih baru |
| Database | MySQL/MariaDB |
| Editor | Visual Studio Code |
| Browser | Chrome, Firefox, atau Edge |
| Git | Untuk commit dan push ke GitHub |

## Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL dari XAMPP/Laragon.
2. Salin folder `Lab9Web` ke docroot web server (XAMPP: `C:\xampp\htdocs`).
3. Buka `http://localhost/phpmyadmin`, lalu import file `project/database.sql` (database `db_latihan`, tabel `users`).
4. Buka `project/config/config.php`, lalu pastikan nilai `BASE_URL` sesuai lokasi folder, misalnya `/Lab9Web/project/`.
5. Buka `project/config/database.php`, lalu sesuaikan `host`, `db`, `user`, dan `pass` jika berbeda.
6. Buka aplikasi di browser: `http://localhost/Lab9Web/project/`.
7. Latihan lain dapat dibuka di:
   - `http://localhost/Lab9Web/01-include/uji-include.php`
   - `http://localhost/Lab9Web/02-template/home.php`
   - `http://localhost/Lab9Web/03-function/latihan-function.php`

## Struktur Direktori
# Lab9Web - Praktikum 9: PHP Modular

Repository ini berisi hasil Praktikum 9 mata kuliah Pemrograman Web: modularisasi program PHP memakai template bersama, function/helper, struktur direktori terpisah, dan routing sederhana berbasis parameter URL. Hasil akhirnya adalah aplikasi CRUD pengguna yang seluruh halamannya diakses lewat satu router (`index.php`).

## Identitas

| Keterangan | Isi |
|---|---|
| Nama | (isi nama lengkap) |
| NIM | (isi NIM) |
| Kelas | (isi kelas) |
| Mata kuliah | Pemrograman Web |
| Dosen | (isi nama dosen) |

## Tujuan Praktikum

1. Memahami konsep dan manfaat modularisasi program.
2. Membedakan include, require, include_once, dan require_once.
3. Membuat template header dan footer yang dipakai bersama.
4. Membuat function PHP dengan parameter dan nilai kembalian, lalu memisahkannya ke file helper.
5. Menyusun struktur direktori aplikasi secara modular.
6. Membuat router dengan whitelist rute dan halaman 404.
7. Menerapkan modularisasi dan routing pada aplikasi CRUD database.

## Fitur Aplikasi

- Template layout bersama (header, navigasi, footer) dengan menu aktif.
- Router tunggal dengan whitelist rute dan halaman 404 (status HTTP 404).
- CRUD pengguna: lihat, tambah, ubah, hapus.
- Validasi input di server dan query aman memakai PDO prepared statement.
- Penghapusan hanya lewat metode POST dengan perlindungan CSRF.
- Pesan sukses/gagal (flash message) setelah setiap operasi.
- Opsional: URL ringkas dengan .htaccess.

## Kebutuhan Perangkat

| Perangkat | Keterangan |
|---|---|
| Web server | Apache (XAMPP atau Laragon) |
| PHP | Versi 8.0 atau lebih baru |
| Database | MySQL/MariaDB |
| Editor | Visual Studio Code |
| Browser | Chrome, Firefox, atau Edge |
| Git | Untuk commit dan push ke GitHub |

## Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL dari XAMPP/Laragon.
2. Salin folder `Lab9Web` ke docroot web server (XAMPP: `C:\xampp\htdocs`).
3. Buka `http://localhost/phpmyadmin`, lalu import file `project/database.sql` (database `db_latihan`, tabel `users`).
4. Buka `project/config/config.php`, lalu pastikan nilai `BASE_URL` sesuai lokasi folder, misalnya `/Lab9Web/project/`.
5. Buka `project/config/database.php`, lalu sesuaikan `host`, `db`, `user`, dan `pass` jika berbeda.
6. Buka aplikasi di browser: `http://localhost/Lab9Web/project/`.
7. Latihan lain dapat dibuka di:
   - `http://localhost/Lab9Web/01-include/uji-include.php`
   - `http://localhost/Lab9Web/02-template/home.php`
   - `http://localhost/Lab9Web/03-function/latihan-function.php`

## Struktur Direktori

```
Lab9Web/
├── README.md
├── 01-include/            Percobaan include dan require
├── 02-template/           Latihan 1: template multi-halaman
├── 03-function/           Latihan function dan helpers.php
└── project/               Aplikasi CRUD modular (Latihan 2, 3, 4)
    ├── index.php          Titik masuk aplikasi dan router
    ├── .htaccess          Aturan URL ringkas (opsional)
    ├── database.sql       Skema dan data awal database
    ├── config/            Konfigurasi (config.php, database.php)
    ├── helpers/           Function umum (functions.php)
    ├── views/             Header, footer, dashboard, halaman 404
    ├── modules/user/      Halaman list, add, edit, delete
    └── assets/            File statis (css, js)
```

Tanggung jawab tiap bagian:

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Memuat konfigurasi, memeriksa rute, lalu menyusun header + konten + footer |
| `config/` | Konstanta aplikasi dan satu-satunya koneksi database |
| `helpers/functions.php` | Function umum: escaping, format, validasi, redirect, flash, CSRF |
| `views/` | Tampilan yang dipakai bersama |
| `modules/user/` | Logika dan tampilan fitur pengguna |
| `assets/` | CSS, JavaScript, gambar |

## Daftar Rute

Semua halaman diakses lewat `index.php?page=<rute>`. Rute yang tidak terdaftar menampilkan halaman 404.

| Rute | File | Metode | Keterangan |
|---|---|---|---|
| dashboard | views/dashboard.php | GET | Beranda (rute bawaan) |
| user/list | modules/user/list.php | GET | Daftar pengguna |
| user/add | modules/user/add.php | GET, POST | Form dan proses tambah |
| user/edit | modules/user/edit.php | GET, POST | Form dan proses ubah (`&id=`) |
| user/delete | modules/user/delete.php | POST | Hapus data (butuh token CSRF) |
| (lainnya) | views/404.php | - | Halaman tidak ditemukan |

## Cara Kerja Router

1. Browser meminta `index.php?page=user/list`.
2. `index.php` memuat config, koneksi database, dan helper.
3. Nilai `page` dicek: harus berupa string dan harus ada di daftar `$routes` (whitelist).
4. Jika valid, file modul dari daftar rute dipakai. Jika tidak, status 404 dikirim dan halaman 404 ditampilkan.
5. Router memuat `views/header.php`, file konten, lalu `views/footer.php`.

Input URL tidak pernah digabung langsung menjadi path file sehingga aman dari path traversal.

## Fungsi Helper (helpers/functions.php)

| Function | Kegunaan |
|---|---|
| `e()` | Escape output HTML (anti XSS) |
| `formatRupiah()` | Format angka menjadi Rp 1.000 |
| `hitungDiskon()` | Hitung nilai diskon dari harga dan persen |
| `validasiEmail()` | Validasi format email |
| `ringkasTeks()` | Potong teks panjang dengan titik-titik |
| `url()`, `redirect()` | Membuat tautan dan berpindah halaman lewat router |
| `navAktif()` | Menandai menu yang sedang dibuka |
| `setFlash()`, `tampilFlash()` | Pesan sukses/gagal |
| `csrfToken()`, `csrfField()`, `csrfValid()` | Perlindungan CSRF |

## Pengujian

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Buka `index.php` | Dashboard tampil | Berhasil |
| 2 | Buka `?page=user/list` | Daftar pengguna tampil | Berhasil |
| 3 | Tambah data valid | Data tersimpan, muncul pesan sukses | Berhasil |
| 4 | Tambah data dengan email salah | Muncul pesan error | Berhasil |
| 5 | Ubah data | Data berubah | Berhasil |
| 6 | Hapus data | Data terhapus lewat POST | Berhasil |
| 7 | Buka `?page=user/delete` lewat URL | Tidak menghapus data | Berhasil |
| 8 | Buka `?page=admin/rahasia` | Halaman 404 | Berhasil |
| 9 | Buka `?page=` dan `?page[]=x` | Halaman 404, tanpa error PHP | Berhasil |

(Ubah kolom Status sesuai hasil pengujian Anda sendiri.)

## Screenshot

1. Struktur direktori di VS Code
2. Template (header dan footer)
3. Function/helper dan hasilnya di browser
4. Router: dashboard, list, add, edit
5. Halaman 404
6. Hasil pengujian CRUD (tambah, ubah, hapus, pesan sukses)

Simpan gambar di folder `screenshots/` lalu tampilkan dengan sintaks `![keterangan](screenshots/nama-file.png)`.

## Langkah Praktikum (Ringkasan)

1. Menguji include dan require (folder 01-include).
2. Membuat template header/footer dan tiga halaman (folder 02-template).
3. Membuat function dan memindahkannya ke helpers (folder 03-function).
4. Menyiapkan database `db_latihan` dan tabel `users`.
5. Menyusun direktori project, config, helpers, dan views.
6. Membuat router dengan whitelist dan halaman 404.
7. Membuat modul CRUD pengguna.
8. Menambahkan .htaccess (opsional) dan menguji seluruh fitur.

## Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| (tulis kendala nyata Anda) | (penyebab) | (cara mengatasi) |
| CSS tidak tampil | `BASE_URL` belum sesuai folder | Samakan `BASE_URL` dengan lokasi project |
| Headers already sent | Ada output sebelum `header()` | Pakai `ob_start()` di awal `index.php` |

## Pengembangan Lanjutan

- Autentikasi login dan pembatasan akses modul.
- Pagination dan pencarian pada daftar pengguna.
- URL ringkas penuh dengan .htaccess.

## Catatan Keamanan

- Router memakai whitelist, bukan input URL langsung.
- Semua output dilewatkan ke `e()` untuk mencegah XSS.
- Query memakai prepared statement.
- Operasi hapus memakai POST dan token CSRF.
- Detail error database tidak ditampilkan ke pengguna.

Tanggung jawab tiap bagian:

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Memuat konfigurasi, memeriksa rute, lalu menyusun header + konten + footer |
| `config/` | Konstanta aplikasi dan satu-satunya koneksi database |
| `helpers/functions.php` | Function umum: escaping, format, validasi, redirect, flash, CSRF |
| `views/` | Tampilan yang dipakai bersama |
| `modules/user/` | Logika dan tampilan fitur pengguna |
| `assets/` | CSS, JavaScript, gambar |

## Daftar Rute

Semua halaman diakses lewat `index.php?page=<rute>`. Rute yang tidak terdaftar menampilkan halaman 404.

| Rute | File | Metode | Keterangan |
|---|---|---|---|
| dashboard | views/dashboard.php | GET | Beranda (rute bawaan) |
| user/list | modules/user/list.php | GET | Daftar pengguna |
| user/add | modules/user/add.php | GET, POST | Form dan proses tambah |
| user/edit | modules/user/edit.php | GET, POST | Form dan proses ubah (`&id=`) |
| user/delete | modules/user/delete.php | POST | Hapus data (butuh token CSRF) |
| (lainnya) | views/404.php | - | Halaman tidak ditemukan |

## Cara Kerja Router

1. Browser meminta `index.php?page=user/list`.
2. `index.php` memuat config, koneksi database, dan helper.
3. Nilai `page` dicek: harus berupa string dan harus ada di daftar `$routes` (whitelist).
4. Jika valid, file modul dari daftar rute dipakai. Jika tidak, status 404 dikirim dan halaman 404 ditampilkan.
5. Router memuat `views/header.php`, file konten, lalu `views/footer.php`.

Input URL tidak pernah digabung langsung menjadi path file sehingga aman dari path traversal.

## Fungsi Helper (helpers/functions.php)

| Function | Kegunaan |
|---|---|
| `e()` | Escape output HTML (anti XSS) |
| `formatRupiah()` | Format angka menjadi Rp 1.000 |
| `hitungDiskon()` | Hitung nilai diskon dari harga dan persen |
| `validasiEmail()` | Validasi format email |
| `ringkasTeks()` | Potong teks panjang dengan titik-titik |
| `url()`, `redirect()` | Membuat tautan dan berpindah halaman lewat router |
| `navAktif()` | Menandai menu yang sedang dibuka |
| `setFlash()`, `tampilFlash()` | Pesan sukses/gagal |
| `csrfToken()`, `csrfField()`, `csrfValid()` | Perlindungan CSRF |

## Pengujian

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Buka `index.php` | Dashboard tampil | Berhasil |
| 2 | Buka `?page=user/list` | Daftar pengguna tampil | Berhasil |
| 3 | Tambah data valid | Data tersimpan, muncul pesan sukses | Berhasil |
| 4 | Tambah data dengan email salah | Muncul pesan error | Berhasil |
| 5 | Ubah data | Data berubah | Berhasil |
| 6 | Hapus data | Data terhapus lewat POST | Berhasil |
| 7 | Buka `?page=user/delete` lewat URL | Tidak menghapus data | Berhasil |
| 8 | Buka `?page=admin/rahasia` | Halaman 404 | Berhasil |
| 9 | Buka `?page=` dan `?page[]=x` | Halaman 404, tanpa error PHP | Berhasil |

(Ubah kolom Status sesuai hasil pengujian Anda sendiri.)

## Screenshot

1. Struktur direktori di VS Code
2. Template (header dan footer)
3. Function/helper dan hasilnya di browser
4. Router: dashboard, list, add, edit
5. Halaman 404
6. Hasil pengujian CRUD (tambah, ubah, hapus, pesan sukses)

Simpan gambar di folder `screenshots/` lalu tampilkan dengan sintaks `![keterangan](screenshots/nama-file.png)`.

## Langkah Praktikum (Ringkasan)

1. Menguji include dan require (folder 01-include).
2. Membuat template header/footer dan tiga halaman (folder 02-template).
3. Membuat function dan memindahkannya ke helpers (folder 03-function).
4. Menyiapkan database `db_latihan` dan tabel `users`.
5. Menyusun direktori project, config, helpers, dan views.
6. Membuat router dengan whitelist dan halaman 404.
7. Membuat modul CRUD pengguna.
8. Menambahkan .htaccess (opsional) dan menguji seluruh fitur.

## Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| (tulis kendala nyata Anda) | (penyebab) | (cara mengatasi) |
| CSS tidak tampil | `BASE_URL` belum sesuai folder | Samakan `BASE_URL` dengan lokasi project |
| Headers already sent | Ada output sebelum `header()` | Pakai `ob_start()` di awal `index.php` |

## Pengembangan Lanjutan

- Autentikasi login dan pembatasan akses modul.
- Pagination dan pencarian pada daftar pengguna.
- URL ringkas penuh dengan .htaccess.

## Catatan Keamanan

- Router memakai whitelist, bukan input URL langsung.
- Semua output dilewatkan ke `e()` untuk mencegah XSS.
- Query memakai prepared statement.
- Operasi hapus memakai POST dan token CSRF.
- Detail error database tidak ditampilkan ke pengguna.
