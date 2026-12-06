# Lab10Web — PHP OOP dan Framework Modular

Praktikum 10 mata kuliah **Pemrograman Web**: class & object, class library (Form dan Database), serta aplikasi manajemen artikel (CRUD) dengan struktur modular, front controller, routing whitelist, halaman 404, dan URL rewrite `.htaccess`.

| | |
|---|---|
| **Nama** | Nurfaiz Pradibto Nugroho |
| **NIM** | 312510172 |
| **Kelas** | I253C |
| **Dosen** | Agung Nugroho S.Kom, M.Kom |
| **Program Studi** | Teknik Informatika, Universitas Pelita Bangsa |

## Deskripsi Project
Project terdiri dari dua bagian:

1. **Latihan dasar OOP** — class `Mobil`, `Mahasiswa`, dan `Produk`; class library `Form` dan `Database`; serta halaman uji untuk Form dan Database.
2. **Aplikasi modular (tugas integrasi)** — CRUD artikel yang memakai class `Form` dan `Database`, dijalankan melalui satu pintu masuk (`index.php`) dengan template bersama dan routing whitelist.

Fitur utama:
- Class `Form` dinamis: `text`, `password`, `textarea`, `select`, `radio`, `checkbox`, dan `date`, lengkap dengan atribut `required`, nilai default, pengisian ulang data, dan pesan error per field.
- Class `Database` berbasis MySQLi dengan **prepared statement** untuk mencegah SQL injection.
- Semua output di-escape dengan `htmlspecialchars` untuk mencegah XSS.
- Router memakai **whitelist**; route yang tidak terdaftar menghasilkan **404**.
- Penghapusan data hanya lewat metode **POST** dengan konfirmasi.

## Kebutuhan Perangkat
- PHP 8.x dan Apache (XAMPP v3.3.0 / Laragon)
- MySQL/MariaDB (+ phpMyAdmin)
- Visual Studio Code dan browser
- Apache `mod_rewrite` aktif dan `AllowOverride All`

![XAMPP Control Panel](images/img-1.png)
*Gambar 1. Apache dan MySQL berjalan di XAMPP Control Panel.*

## Instalasi
1. Salin folder project ke docroot web server dengan nama **`lab10_php_oop`**  
   (XAMPP: `C:\xampp\htdocs\lab10_php_oop`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu impor `database.sql` (tab **Impor**) atau tempel isinya di tab **SQL**. Ini membuat database `latihan_oop` beserta tabel `users` dan `artikel`.
4. Sesuaikan `config.php` bila kredensial MySQL berbeda.
5. Bila nama folder bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess` dan `BASE_URL` di `index.php`.
6. Buka `http://localhost/lab10_php_oop/artikel/index`.

## Konfigurasi Database
`config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

Struktur tabel (`database.sql`):

| Tabel | Kolom |
|---|---|
| `users` | `id`, `nama`, `email` (UNIQUE) |
| `artikel` | `id`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at` |

![Daftar tabel di phpMyAdmin](images/img-8.png)
*Gambar 2. Database `latihan_oop` berisi tabel `artikel` dan `users`.*

![Tabel artikel](images/img-9.png)
![Tabel users](images/img-10.png)
*Gambar 3–4. Tabel `artikel` dan `users` (masih kosong saat pertama dibuat).*

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                 (front controller + router)
├── database.sql
├── mobil.php, mahasiswa.php, produk.php        (latihan class & object)
├── form_input.php, terima.php                  (latihan Form)
├── test_db.php, form_user.php                  (latihan Database & integrasi)
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   └── artikel/
│       ├── _form.php
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── docs/images/              (tangkapan layar untuk README)
```

![Struktur direktori di VS Code](images/img-13.png)
*Gambar 5. Struktur direktori project di Visual Studio Code.*

![Folder class](images/img-5.png)
*Gambar 6. Class library: `Database.php` dan `Form.php` di folder `class/`.*

## Daftar Route
| URL | Fungsi |
|---|---|
| `/lab10_php_oop/` atau `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Form tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=N` | Form ubah artikel |
| `/lab10_php_oop/artikel/hapus` | Hapus artikel (hanya POST) |
| route lain | Halaman 404 |

Halaman latihan (file langsung, tidak lewat router):

| URL | Fungsi |
|---|---|
| `/lab10_php_oop/mobil.php` | Class Mobil |
| `/lab10_php_oop/mahasiswa.php` | Latihan 1 — class Mahasiswa |
| `/lab10_php_oop/form_input.php` | Latihan 2 — class Form |
| `/lab10_php_oop/test_db.php` | Latihan 3 — class Database |
| `/lab10_php_oop/form_user.php` | Integrasi Form + Database |
| `/lab10_php_oop/produk.php` | Pengayaan A — class Produk |

## Hasil Pengerjaan

### 1. Class dan Object — `mobil.php`
Class `Mobil` memiliki property `private` (`warna`, `merk`, `harga`), constructor dengan nilai default, serta method `gantiWarna()` dan `tampilkanInfo()`. `$mobilA` dan `$mobilB` adalah dua object independen.

![Kode class Mobil](images/img-2.png)
*Gambar 7. Kode class Mobil di VS Code.*

![Hasil mobil.php](images/img-3.png)
*Gambar 8. Output `mobil.php`: warna `$mobilA` berubah menjadi Merah, `$mobilB` tidak terpengaruh.*

### 2. Latihan 1 — `mahasiswa.php`
Tiga object `Mahasiswa` dibuat dengan data berbeda. Setelah program studi `$m2` diubah, `$m1` dan `$m3` tetap sama, yang membuktikan object bersifat independen.

![Hasil mahasiswa.php](images/img-4.png)
*Gambar 9. Data mahasiswa sebelum dan sesudah `ubahProgramStudi()` pada `$m2`.*

### 3. Latihan 2 — Class Form (`form_input.php` dan `terima.php`)
Form menampilkan semua jenis input (text, password, date, radio, select, checkbox, textarea). Data dikirim ke `terima.php` dan ditampilkan kembali dengan escaping HTML; checkbox menerima lebih dari satu nilai (`hobi[]`).

![Form input mahasiswa](images/img-5.png)
*Gambar 10. Form yang dihasilkan class `Form`.*

![Data yang diterima](images/img-7.png)
*Gambar 11. Halaman `terima.php`; password tidak ditampilkan, hobi terbaca sebagai "Coding, Traveling".*

### 4. Latihan 3 — Class Database (`test_db.php`)
Koneksi diuji lewat `try/catch`. Halaman ini juga menyediakan form tambah user dan tombol hapus yang memakai prepared statement.

![Hasil test_db.php](images/img-11.png)
*Gambar 12. Koneksi database berhasil, data user tersimpan dan tampil di daftar.*

### 5. Integrasi Form + Database (`form_user.php`)
Form dibuat dengan class `Form`, data divalidasi (nama wajib, email valid), lalu disimpan lewat `Database::insertUser()`.

![Hasil form_user.php](images/img-12.png)
*Gambar 13. Pesan "Data berhasil disimpan."*

### 6. Aplikasi Modular — CRUD Artikel
Alur request: Browser → Apache (`.htaccess`) → `index.php` (router, whitelist) → `template/header.php` → `module/artikel/*` (memakai `Form` dan `Database`) → `template/footer.php` → HTML ke browser.

**Read — daftar artikel** (`/artikel/index`)

![Daftar artikel kosong](images/img-14.png)
*Gambar 14. Daftar artikel saat data masih kosong.*

**Create — tambah artikel** (`/artikel/tambah`)

![Form tambah artikel](images/img-15.png)
*Gambar 15. Form tambah artikel (judul, kategori, status, tag, isi) dari class `Form`.*

![Daftar setelah tambah](images/img-16.png)
*Gambar 16. Setelah disimpan: redirect ke daftar dengan pesan "Artikel berhasil ditambahkan."*

**Update — ubah artikel** (`/artikel/ubah?id=1`)

![Form ubah artikel](images/img-17.png)
*Gambar 17. Form ubah terisi otomatis dengan data dari database.*

![Daftar setelah ubah](images/img-18.png)
*Gambar 18. Pesan "Artikel berhasil diperbarui." dan data berubah di daftar.*

**Delete — hapus artikel** (`/artikel/hapus`, POST)

![Konfirmasi hapus](images/img-19.png)
*Gambar 19. Dialog konfirmasi sebelum menghapus.*

![Hapus berhasil](images/img-20.png)
*Gambar 20. Pesan "Artikel berhasil dihapus." dan daftar kembali kosong.*

**Halaman 404 (route tidak terdaftar)**

![Halaman 404](images/img-21.png)
*Gambar 21. URL `/lab10_php_oop/artikel/admin.php` tidak ada di whitelist, sehingga router menampilkan 404.*

### 7. Pengayaan A — class Produk (`produk.php`)
Class `Produk` dengan `ubahHarga()` dan `tambahStok()`. Harga turun dari Rp 450.000 menjadi Rp 425.000 dan stok naik dari 10 menjadi 15.

![Hasil produk.php](images/img-22.png)
*Gambar 22. Output `produk.php` sebelum dan sesudah perubahan.*

## Langkah Pengujian
| No | Skenario | URL / Langkah | Hasil yang diharapkan | Bukti |
|---|---|---|---|---|
| 1 | Daftar artikel | `/artikel/index` | Tabel artikel tampil | Gambar 14 |
| 2 | Tambah artikel valid | `/artikel/tambah`, isi semua field, Simpan | Redirect ke daftar + pesan berhasil | Gambar 15–16 |
| 3 | Ubah artikel | Klik **Ubah**, ganti judul, Perbarui | Data berubah di daftar | Gambar 17–18 |
| 4 | Hapus artikel | Klik **Hapus**, konfirmasi | Artikel hilang dari daftar | Gambar 19–20 |
| 5 | Route tidak terdaftar | `/artikel/admin.php` | Halaman 404 | Gambar 21 |
| 6 | Validasi form kosong | Kosongkan judul/isi (nonaktifkan `required` di DevTools) | Pesan error tampil, input tetap terisi | belum didokumentasikan |
| 7 | Karakter khusus | Judul `O'Reilly "Test" <b>` | Tersimpan dan tampil apa adanya | belum didokumentasikan |
| 8 | Id tidak ada | `/artikel/ubah?id=9999` | "Artikel tidak ditemukan" (404) | belum didokumentasikan |
| 9 | Hapus lewat URL | Buka `/artikel/hapus` langsung | Ditolak (405) | belum didokumentasikan |

## Kendala dan Solusi
| Kendala | Penyebab | Solusi |
|---|---|---|
| Halaman 404 saat membuka `form.php`, `tes_db.php`, `form.user.php` | Nama file di URL salah ketik; `.htaccess` meneruskan URL yang tidak ada ke router | Gunakan nama file persis: `form_input.php`, `test_db.php`, `form_user.php` |
| Database `latihan_oop` tidak punya tabel | Hanya database yang dibuat, perintah `CREATE TABLE` belum dijalankan | Jalankan/impor `database.sql` di database `latihan_oop` |
| "Data gagal disimpan" | Email sudah ada (kolom `email` UNIQUE) atau struktur tabel tidak cocok | Gunakan email lain; samakan struktur tabel dengan `database.sql` |
| Redirect gagal (`headers already sent`) | Ada output sebelum `header()` | Gunakan `ob_start()` di `index.php` |
| `.htaccess` tidak bekerja | `mod_rewrite` / `AllowOverride` / `RewriteBase` salah | Aktifkan `mod_rewrite`, set `AllowOverride All`, sesuaikan `RewriteBase` |

## Catatan
- Jangan meng-commit kredensial database produksi. Konfigurasi `root` tanpa password hanya untuk latihan lokal.
- Modul kategori (Pengayaan D) tidak diimplementasikan; langkah pembuatannya ada di laporan.
