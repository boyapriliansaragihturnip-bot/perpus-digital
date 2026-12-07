# Sistem Informasi Perpustakaan (Laravel & MySQL)

Aplikasi Web Manajemen Perpustakaan berbasis **Laravel**, **MySQL**, **Bootstrap 5**, dan **Vanilla JavaScript** dengan dukungan multi-role (**Admin**, **Petugas**, dan **Anggota**).

## Fitur Utama
- **Autentikasi & Otorisasi Multi-Role:** Login, logout, enkripsi password, dan proteksi rute berdasarkan peran (`admin`, `petugas`, `anggota`).
- **Dashboard Dinamis:** Statistik koleksi buku, eksemplar fisik, anggota, peminjaman aktif, pengembalian, dan sisa denda belum lunas.
- **Manajemen Katalog & Master Data:** CRUD Buku (termasuk unggah cover), Penulis, Kategori, Penerbit, dan Berkas Digital (PDF, EPUB, MOBI, TXT).
- **Manajemen Rak & Eksemplar:** Pengelolaan lokasi rak dan kode unik eksemplar fisik (`copy_code`) dengan sinkronisasi stok otomatis.
- **Manajemen Anggota:** Pendaftaran anggota baru beserta akun login, nomor kartu anggota otomatis, dan pengaturan batas maksimal peminjaman.
- **Sirkulasi Peminjaman & Pengembalian:** Peminjaman multi-eksemplar, pemeriksaan kondisi buku kembali (`dikembalikan baik`, `dikembalikan rusak`, `dinyatakan hilang`), dan perhitungan keterlambatan otomatis.
- **Manajemen Denda:** Pencatatan otomatis denda keterlambatan, buku rusak, dan buku hilang beserta fitur pembayaran sebagian/lunas.
- **Laporan Siap Cetak:** Laporan Buku, Anggota, Peminjaman, Pengembalian, dan Denda lengkap dengan filter periode tanggal dan fitur cetak PDF.

## Cara Menjalankan Aplikasi
1. Pastikan **Laragon / XAMPP** (Apache & MySQL) sudah aktif.
2. Buat database baru di phpMyAdmin dengan nama `db_perpustakaan`.
3. Sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_perpustakaan
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file

   -

### 7. Penjelasan kode dengan bahasa sederhana
* `php artisan optimize:clear`: Membersihkan seluruh cache konfigurasi, rute, dan tampilan Blade agar perubahan terbaru langsung terbaca oleh Laravel.
* `README.md`: Berkas panduan standar pada proyek pengembangan perangkat lunak sehingga siapapun yang membuka folder proyek Anda (termasuk dosen penguji atau rekan tim) langsung mengetahui cara instalasi, konfigurasi `.env`, dan akun login default-nya.

---

### 8. Cara menjalankan dan menguji kode
1. Buka Terminal di `C:\laragon\www\perpustakaan`.
2. Jalankan `php artisan optimize:clear` lalu `php artisan serve`.
3. Buka `[http://127.0.0.1:8000](http://127.0.0.1:8000)` di browser dan pastikan seluruh menu dapat diakses sesuai role masing-masing tanpa error.

---

### 9. Hasil yang seharusnya muncul
Aplikasi Web Perpustakaan berjalan stabil, bersih, responsif, dan seluruh fitur dari manajemen master data, sirkulasi peminjaman-pengembalian, denda otomatis, hingga cetak laporan berfungsi sepenuhnya.

---

Selamat atas selesainya proyek aplikasi perpustakaan Anda! Jika di kemudian hari Anda ingin menambahkan fitur lanjutan seperti cetak kartu anggota, pemindaian barcode kamera, atau export Excel, silakan beri tahu saya kapan saja.