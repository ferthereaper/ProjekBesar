# Brawijaya Street Food — Web App PHP

Implementasi desain Figma **UI-SizeME** menjadi aplikasi PHP + PostgreSQL (Supabase), mengikuti struktur proyek `WebUMKM`
(`includes/`, `auth/`, `api/`, `assets/`, `sql/`, PDO, session di database).

## Fitur per peran
| Peran | Halaman |
|---|---|
| **Guest / Pembeli** | List Lapak → Menu (+ keranjang) → Checkout → Pembayaran QRIS (hitung mundur 5 menit) |
| **Penjual** | Tab: Stok · Kasir · Daftar Pesanan · Riwayat · Pendapatan (+ kelola menu) |
| **Admin** | Daftar Lapak · Tambah/Edit Lapak |

## Instalasi
Aplikasi ini memakai skema Supabase yang sudah ada: `pengguna`, `pedagang`, `menu`, `pesanan`, `item_pesanan`, `pembayaran` (+ `php_sessions` untuk session).

1. **Database** — pilih salah satu:
   * **Database baru / kosong:** jalankan `sql/schema_postgresql.sql` (membuat enum, 7 tabel, index, dan akun admin awal). Aman dijalankan berulang.
   * **Skema Supabase yang sudah ada:** jalankan `sql/migrasi_supabase.sql` di SQL Editor Supabase. File ini hanya MENAMBAH
     (nilai enum yang dibutuhkan, kolom `pesanan.tgl_selesai`, tabel `php_sessions`, index, dan RLS). Aman dijalankan berulang.
   * Kolom gambar (logo lapak & foto menu): `sql/migrasi_gambar.sql`. Menghapus fitur sewa lama: `sql/hapus_sewa.sql` (**menghapus data `sewa_lapak` permanen**).
2. **Kredensial** — salin `includes/config.local.php.example` → `includes/config.local.php` dan isi,
   *atau* set environment variable: `DB_HOST DB_PORT DB_NAME DB_USER DB_PASS DB_SSLMODE`.
3. **Akun admin** — `php sql/seed.php admin <username> <password> [email]`
   (opsional data contoh: `php sql/seed.php demo` → hapus sebelum produksi).
   Jika memakai `schema_postgresql.sql`, akun `admin` bawaan dibuat dengan password sementara: **segera ganti** sebelum produksi.
4. **Jalankan lokal** — dari folder yang berisi `index.php`: `php -S localhost:8000` lalu buka http://localhost:8000
   (butuh PHP ≥ 8.1 dengan ekstensi `pdo_pgsql`; `mbstring` tidak wajib).
5. Jika dipasang di subfolder (XAMPP, dsb) path terdeteksi otomatis; bisa dipaksa dengan env `APP_BASE=/nama-folder`.

## Deploy ke Vercel
Proyek ini berjalan di Vercel memakai runtime `vercel-php` (lihat `vercel.json`).

* **Satu pintu masuk:** semua URL (kecuali `/assets/*` dan `/images/*`) diarahkan ke `api/router.php`, lalu diteruskan ke file PHP yang sesuai.
  Dengan begitu seluruh aplikasi hanya memakai **satu serverless function** (batas paket Hobby: 12).
* **Aman:** router hanya menjalankan file `.php` di folder `api/` dan `auth/`. File di `includes/` dan `sql/` tidak bisa diakses dari browser.
* **Kredensial:** isi environment variable di Vercel (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSLMODE`) dan `SIMULASI_PEMBAYARAN`.
  Jangan mengandalkan `config.local.php` di produksi.
* **Supabase pooler:** gunakan port `6543` (transaction mode). Aplikasi sudah memakai `ATTR_EMULATE_PREPARES` agar kompatibel.
* **Gambar:** logo lapak dan foto menu disimpan di database (kolom `bytea`) dan disajikan lewat `api/gambar.php`.
  Di sisi aplikasi, gambar diperkecil (sisi terpanjang 800 px, maks. unggahan 2 MB).

## Alur Pemesanan
Frontend-nya server-rendered (HTML dibuat langsung oleh PHP), jadi integrasi frontend–backend berjalan lewat **form POST + redirect**, bukan REST API ke SPA.

```mermaid
flowchart TD
    A[Pembeli buka daftar lapak] --> B[Pilih menu, tambah ke keranjang]
    B --> C[Checkout]
    C --> D[buat_pesanan]
    D -->|stok dikunci & dikurangi| E[(pesanan: menunggu<br/>pembayaran: pending)]
    E --> F[Halaman bayar QRIS<br/>hitung mundur 5 menit]
    F -->|bayar dikonfirmasi| G[pesanan: diproses<br/>pembayaran: lunas]
    F -->|lewat 5 menit| H[bersihkan_kedaluwarsa]
    H --> X[pesanan: dibatalkan<br/>stok kembali]
    G -->|penjual menyelesaikan| S[pesanan: selesai<br/>tgl_selesai terisi]
    G -->|penjual membatalkan| X
    K[Kasir penjual - tunai] --> D2[buat_pesanan metode tunai]
    D2 --> G
```

### Peta kode
| Tahap | File | Keterangan |
|---|---|---|
| Keranjang | `api/keranjang.php`, `includes/functions.php` (`cart_*`) | Keranjang disimpan di session; dipakai pembeli dan kasir |
| Checkout | `api/pembeli/checkout.php` → `api/pembeli/buat_pesanan.php` | Form POST (+ token CSRF) lalu memanggil `buat_pesanan()` |
| Buat pesanan | `includes/functions.php` → `buat_pesanan()` | Satu transaksi: validasi lapak buka, kunci baris menu (`FOR UPDATE`), cek & kurangi stok, isi `pesanan`, `item_pesanan`, `pembayaran` |
| Pembayaran | `api/pembeli/bayar.php`, `api/pembeli/bayar_konfirmasi.php` | Tampilkan QRIS + hitung mundur; konfirmasi mengubah status jadi `diproses`/`lunas`, atau membatalkan bila sudah lewat batas |
| Kedaluwarsa | `bersihkan_kedaluwarsa()` | Dipanggil di awal halaman pembeli dan `includes/init_penjual.php`; tanpa cron |
| Pembatalan | `batalkan_pesanan_tx()` | Mengembalikan stok, set `dibatalkan`, pembayaran `pending` jadi `kedaluwarsa` |
| Sisi penjual | `api/penjual/pesanan.php`, `pesanan_aksi.php` | Daftar pesanan, tandai selesai atau batalkan |
| Kasir (tunai) | `api/penjual/kasir.php`, `kasir_proses.php` | Memakai `buat_pesanan(..., 'tunai', ...)`; langsung `diproses` dan lunas |

### Status
| Objek | Alur status |
|---|---|
| `pesanan.status_pesanan` | `menunggu` → `diproses` → `selesai`; cabang `dibatalkan` (timeout atau dibatalkan penjual) |
| `pembayaran.status_pembayaran` | `pending` → `lunas` atau `kedaluwarsa` |
| `pembayaran.metode_pembayaran` | `qris` atau `tunai` |

## Skema Database
```mermaid
erDiagram
    pengguna ||--o| pedagang : "memiliki (1 akun = 1 lapak)"
    pengguna |o--o{ pesanan : "memesan (boleh guest)"
    pedagang ||--o{ menu : "menjual"
    pedagang ||--o{ pesanan : "menerima"
    pesanan ||--|{ item_pesanan : "berisi"
    menu ||--o{ item_pesanan : "dipesan sebagai"
    pesanan ||--|| pembayaran : "dibayar lewat"

    pengguna {
        int id_pengguna PK
        varchar nama_pengguna UK
        varchar email_pengguna UK
        varchar kata_sandi
        varchar nomor_telepon
        enum peran "pelanggan, pedagang, admin"
        timestamptz dibuat_pada
    }
    pedagang {
        int id_pedagang PK
        int id_pengguna FK,UK
        varchar nama_tenant
        varchar kategori_lapak
        varchar nomor_telepon
        enum status_toko "buka, tutup"
        bytea logo
        varchar logo_mime
    }
    menu {
        int id_menu PK
        int id_pedagang FK
        varchar nama_menu
        varchar kategori
        numeric harga
        int stok
        bytea gambar
        varchar gambar_mime
    }
    pesanan {
        int id_pesanan PK
        varchar kode_pesanan UK
        int id_pengguna FK "nullable"
        varchar nama_pemesan
        int id_pedagang FK
        timestamptz tgl_pesanan
        numeric total_harga
        enum status_pesanan "menunggu, diproses, selesai, dibatalkan"
        timestamptz tgl_selesai
    }
    item_pesanan {
        int id_item_pesanan PK
        int id_pesanan FK
        int id_menu FK
        int id_pedagang FK
        varchar nama_menu
        int jumlah
        numeric harga_satuan
        numeric subtotal_item
        text catatan
    }
    pembayaran {
        int id_pembayaran PK
        int id_pesanan FK,UK
        enum metode_pembayaran "qris, tunai"
        numeric jumlah_bayar
        enum status_pembayaran "pending, lunas, kedaluwarsa"
        timestamptz dibuat_pada
        timestamptz kedaluwarsa_pada
        timestamptz tgl_pembayaran
    }
    php_sessions {
        varchar id PK
        text data
        timestamptz updated_at
    }
```

Catatan skema:
* `item_pesanan` menyimpan salinan `nama_menu` dan `harga_satuan` saat pesanan dibuat, sehingga riwayat tidak berubah walau menu diubah.
* Foreign key komposit `(id_pesanan, id_pedagang)` dan `(id_menu, id_pedagang)` memastikan item hanya berasal dari menu milik lapak yang sama dengan pesanannya.
* Tabel `php_sessions` berdiri sendiri (tanpa relasi); dipakai untuk menyimpan session PHP di database.

## Pemetaan ke skema database
| Konsep aplikasi | Tabel / kolom |
|---|---|
| Akun (pembeli/penjual/admin) | `pengguna` — peran `pelanggan` / `pedagang` / `admin` (dipetakan di `PERAN_DB` pada `includes/config.php`) |
| Lapak | `pedagang` (+ akun pemilik di `pengguna`) |
| Buka/tutup toko | `pedagang.status_toko` (penjual bisa mengubah di tab Stok) |
| Menu & stok | `menu` |
| Pesanan | `pesanan` (`menunggu` → `diproses` → `selesai` / `dibatalkan`) + `item_pesanan` |
| Pembayaran QRIS/tunai | `pembayaran` (`pending` → `lunas` / `kedaluwarsa`, batas waktu di `kedaluwarsa_pada`) |

Lapak tampil bagi pembeli jika `status_toko = 'buka'` (penjual membuka/menutup toko di tab Stok Menu).
Nilai enum yang dipakai aplikasi tercantum di bagian 1 file migrasi. Jika enum Anda memakai kata lain untuk "pembayaran berhasil",
ubah konstanta `ST_BAYAR_LUNAS` di `includes/config.php` (nilainya harus ada di enum `status_pembayaran`).

## Penting — keamanan
* **`includes/koneksi.php` pada proyek WebUMKM asli berisi password database Supabase tertulis langsung.**
  Karena file itu sudah dibagikan, anggap password tersebut bocor: **reset password database di Supabase**, lalu pakai
  env var / `config.local.php` (sudah masuk `.gitignore`).
* Semua form POST memakai token CSRF, password di-hash (`password_hash`), query memakai prepared statement,
  output di-escape, ID session diganti saat login, dan akses per peran dicek di setiap halaman.

## Catatan implementasi
* **Pembayaran QRIS masih simulasi.** Tombol "Simulasi: Saya Sudah Bayar" menggantikan notifikasi payment gateway.
  Tombol ini **aktif secara bawaan**; matikan dengan env `SIMULASI_PEMBAYARAN=false`. Untuk produksi, buat endpoint webhook
  (Midtrans/Xendit, dsb) yang memverifikasi tanda tangan lalu mengubah status pesanan, dan letakkan gambar QRIS asli di `assets/img/qris.png`.
* Stok dikurangi saat pesanan dibuat; bila QRIS tidak dibayar dalam 5 menit, pesanan dibatalkan otomatis dan stok kembali
  (diproses setiap halaman relevan dibuka — tidak butuh cron).
* Pendapatan = total pesanan berstatus **Selesai** (waktu `tgl_selesai`), dihitung menurut WIB.
* Satu akun penjual ↔ satu lapak (`pedagang.id_pengguna` UNIQUE). Akun penjual dibuat admin bersama lapaknya (form Tambah Lapak: data lapak, username, email, password).
* Menu yang pernah dipesan tidak bisa dihapus (menjaga riwayat); atur stoknya ke 0.
* Fitur meja tidak dipakai karena desain Figma tidak punya fitur meja; tabel `meja` dan kolom `pesanan.id_meja` sudah dihapus dari skema dan migrasi.
* Tabel di schema `public` Supabase bisa diakses lewat Data API; migrasi mengaktifkan RLS tanpa policy agar tertutup. Aplikasi PHP tetap bisa akses karena konek sebagai role `postgres`.

## Perbedaan/tambahan dari Figma
* Form Tambah Lapak: ditambah **akun penjual** (username, email, password) agar Login Penjual berfungsi. Kolom ukuran tenant sudah dihapus.
* Penjual: ditambah form **Tambah/Edit/Hapus Menu** dan tombol **Buka/Tutup Toko** (tidak ada di Figma, tapi diperlukan). Menu memakai kolom `kategori` (wajib); tabel `menu` tidak punya kolom deskripsi.
* Checkout guest: kolom opsional "Nama pemesan".
* Beranda: hero yang didesain ulang, plus bagian cara pesan, lokasi, dan banner ajakan.
* Navigasi tab penjual dibuat konsisten (5 tab di semua halaman); frame duplikat di Figma tidak dibuat ulang.
* Halaman dibuat responsif dalam kolom lebar maks. 480px (layout ponsel seperti desain).

## Struktur
```
index.php              pintu masuk lokal: redirect ke api/index.php
vercel.json            konfigurasi Vercel (runtime PHP + routing)
auth/                  login, register, logout (+ proses_*)
api/router.php         pintu masuk tunggal di Vercel (hanya menjalankan api/ dan auth/)
api/index.php          halaman utama
api/keranjang.php      endpoint keranjang (pembeli & kasir)
api/gambar.php         menyajikan logo lapak & foto menu dari database
api/pembeli/ penjual/ admin/
includes/              config, koneksi, session (DB), functions, header/footer, init_penjual/admin
assets/                css/style.css, js/app.js, img/
images/                logo dan gambar statis
sql/                   schema_postgresql.sql, migrasi_supabase.sql, migrasi_gambar.sql, hapus_sewa.sql, seed.php
```