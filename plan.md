# Plan: Build Admin Page & Fitur Cetak Resi (PHP Native)

## Objective
Membangun sistem Admin (terproteksi login) untuk mengelola data paket/resi (CRUD) dan memonitor histori tracking. Selain itu, membuat fitur **Cetak Resi** yang desain layoutnya 1:1 dengan foto referensi yang diberikan, lengkap dengan barcode otomatis dan stempel lunas.

---

## 1. Pembaruan Database (`update_db.sql`)
Format cetak resi di foto menampilkan beberapa data yang belum ada di tabel `shipments` sebelumnya. Agen harus membuat script SQL untuk:
1. **Membuat tabel `admins`**:
   - `id` INT PK AUTO_INCREMENT
   - `username` VARCHAR(50)
   - `password` VARCHAR(255) (untuk menyimpan hash bcrypt)
   - Insert 1 akun default (misal: admin / admin123).
2. **Menambahkan kolom baru ke tabel `shipments`**:
   - `asal_area` VARCHAR(50) (contoh: "17")
   - `jenis_barang` VARCHAR(100) (contoh: "Shepherd 1 pasang")
   - `keterangan_barang` VARCHAR(255) (contoh: "Anjing peliharaan")
   - `jenis_pembayaran` VARCHAR(50) (contoh: "VIA TRANSFER")
   - `biaya_ongkir` DECIMAL(15,2) (contoh: 340000)
   - `status_pembayaran` VARCHAR(20) DEFAULT 'LUNAS' (opsi: LUNAS / BELUM)

---

## 2. Sistem Login & Keamanan
Buat file untuk autentikasi:
- **`admin_login.php`**: Form login (gunakan style Bootstrap SB Admin 2 agar rapi). Proses cek `username` dan `password_verify()` ke tabel `admins`. Jika sukses, set `$_SESSION['admin_logged_in'] = true`.
- **`admin_logout.php`**: `session_destroy()` dan redirect ke form login.
- Di **setiap** halaman `admin_*.php` lainnya, wajib ada pengecekan session di awal script. Jika belum login, redirect ke `admin_login.php`.

---

## 3. Halaman Dashboard & CRUD (`admin_dashboard.php`)
- Gunakan template SB Admin 2 (file CSS & JS sudah ada di project).
- Buat layout dengan Sidebar di kiri (Menu: Dashboard, Logout) dan Topbar (Info Admin).
- **Konten Utama**: Tampilkan tabel daftar resi yang diambil dari tabel `shipments`.
- Kolom tabel: No Resi, Pengirim, Penerima, Layanan, Status, dan **Aksi**.
- Tombol di atas tabel: `[+ Tambah Resi Baru]` yang mengarah ke `admin_tambah_resi.php`.
- Kolom **Aksi** untuk setiap baris:
  1. ✏️ Edit (ke `admin_edit_resi.php?id=...`)
  2. 📍 Tracking (ke `admin_tracking.php?id=...`)
  3. 🖨️ Cetak (ke `cetak_resi.php?id=...` dengan `target="_blank"`)
  4. 🗑️ Hapus (proses hapus dengan konfirmasi JS).

---

## 4. Halaman Input & Edit Resi
- **`admin_tambah_resi.php` & `admin_edit_resi.php`**:
  Buat form panjang yang mencakup seluruh field dari tabel `shipments` (Pengirim, Penerima, Detail Barang, Harga, dll). Form di-style rapi menggunakan Bootstrap Grid (2 kolom kiri-kanan).
  Gunakan PDO Prepared Statements untuk proses INSERT dan UPDATE.

---

## 5. Halaman Monitoring Tracking (`admin_tracking.php`)
- Halaman ini menerima `id` resi.
- Bagian atas: Tampilkan rangkuman resi (Nomor, Pengirim, Tujuan).
- Bagian tengah: Tabel yang melist semua data dari tabel `tracking_history` untuk `shipment_id` tersebut.
- Bagian bawah: Form untuk **Tambah Histori Baru**:
  - Input `tanggal` (tipe datetime-local)
  - Input `lokasi`
  - Input `keterangan`
  Saat disubmit, data masuk ke `tracking_history` dan otomatis mengupdate kolom `status_terakhir` dan `updated_at` di tabel `shipments`.

---

## 6. Fitur Cetak Resi (`cetak_resi.php`)
**Krusial**: Halaman ini harus didesain **persis** dengan foto referensi. Jangan gunakan template dashboard di halaman ini, gunakan HTML/CSS murni untuk tampilan print.

**Spesifikasi Layout**:
1. **Include Script Barcode**: Gunakan library *JsBarcode* via CDN untuk men-generate barcode secara otomatis dari nomor resi.
   ```html
   <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
   ```
2. **Header Resi**:
   - Kiri: Logo Indah Cargo (gunakan `img/logo_indah.jpg`).
   - Tengah: Teks "INDAH CARGO EXPEDISI" dan link "https://tracknow.cfd/indahcargo/".
   - Kanan: Barcode SVG dan teks Nomor Resi tebal di bawahnya.
   ```html
   <svg id="barcode"></svg>
   <script>JsBarcode("#barcode", "<?= $resi ?>", {format: "CODE128", width: 2, height: 40, displayValue: false});</script>
   ```
3. **Tabel 1 (Info Utama)**:
   Tabel dengan border tipis. Baris header background abu-abu muda.
   Kolom: No Resi | Tanggal/Waktu | Asal | Tujuan | Jumlah Barang.
4. **Tabel 2 (Pengirim & Penerima)**:
   Layout split vertikal (Kiri Pengirim, Kanan Penerima).
   Detailkan `Nama`, `Alamat`, dan `Telepon`. Pastikan spasi indentasi rapi menggunakan tabel di dalam tabel atau div flexbox.
5. **Tabel 3 (Detail Barang & Ongkir)**:
   Header abu-abu muda.
   Kolom: Jenis Barang | Keterangan Barang | Jenis Pembayaran | Biaya Ongkir.
6. **Stempel "LUNAS"**:
   Jika `status_pembayaran` = 'LUNAS', tampilkan elemen HTML dengan teks "LUNAS", border merah, opacity tipis, dan diputar (rotate) di atas area Biaya Ongkir agar menyerupai stempel asli di foto.
7. **Footer**:
   Teks tengah: "Lacak Paket Anda di https://tracknow.cfd/indahcargo/"
8. **Auto-Print**:
   Tambahkan blok JS agar begitu halaman selesai diload, langsung memicu dialog print browser.
   ```javascript
   window.onload = function() { window.print(); }
   ```
9. **CSS Khusus Print (`@media print`)**:
   Atur margin kertas, sembunyikan tombol kembali (jika ada), dan pastikan warna background (abu-abu tabel header) tetap ikut tercetak menggunakan properti `-webkit-print-color-adjust: exact;`.

---
**Instruksi Eksekusi**:
Gunakan framework Bootstrap 5 (atau SB Admin 2 yang sudah ada) untuk halaman Admin. Untuk cetak resi gunakan CSS murni agar presisi tabelnya terjaga seperti di foto. Gunakan PDO untuk semua eksekusi query.
