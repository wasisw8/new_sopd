# SIMPATDA Kabupaten Sanggau (Migrasi CI2 → Laravel 10 + REST API + Clarvo UI)

Migrasi sistem pajak daerah **SOPD / SIMPATDA Sanggau** dari CodeIgniter 2 ke **Laravel 10 + Laravel Sanctum REST API** dengan **MySQL / MariaDB** (kompatibel penuh dengan struktur tabel `sopd_25032026.sql`) serta antarmuka modern bertema **Clarvo** (`Light/Dark Mode`, `Glassmorphism`, `5 Palet Warna`, `⌘K Command Palette`).

---

## Ringkasan Fitur & Modul

1. **Autentikasi & RBAC (`admin`, `menu_modul`, `menu_by_modul`)**
   - Mendukung password modern (`bcrypt`) **dan** hash MD5 legacy dari CodeIgniter 2 (`sopd_25032026.sql`).
   - Hak akses menu berbasis `menu_modul` (User Group) dan pengecekan `app = 1`.
2. **Dashboard Analitik Clarvo (`/dashboard`)**
   - 4 Kartu KPI (Realisasi PAD vs Target APBD, Wajib Pajak Aktif, Pelaporan SPTPD, Piutang SKPD Belum Bayar).
   - Grafik tren 12 bulan interaktif (`Realisasi`, `SPTPD`, `SKPD`), bar capaian per jenis pajak, dan kanal pembayaran (Loket vs Bank H2H).
3. **Master Data (`/master/*`)**
   - Kecamatan, Kelurahan/Desa, Master Rekening & Tarif, Jenis SPTPD, Jenis Usaha, Tarif Reklame, Target Pajak Daerah, Pejabat Tanda Tangan, User Group (RBAC), dan User Account.
4. **Pendaftaran Wajib Pajak (`/pendaftaran/*`)**
   - Register Calon WP (dengan aksi **Setujui & Terbitkan NPWPD** otomatis), Identitas Pemilik, Identitas Perusahaan (NPWPD), dan Surat Pengukuhan (termasuk halaman cetak resmi).
5. **Pendataan 9 Jenis Pajak Daerah — SPTPD (`/pendataan/sptpd/{kode}`)**
   - `HTL` (Hotel), `RES` (Restoran), `HIB` (Hiburan), `REK` (Reklame), `LIS` (Penerangan Jalan), `GAL` (Mineral Bukan Logam & Batuan), `PKR` (Parkir), `AIR` (Air Tanah), `WLT` (Sarang Burung Walet).
   - Tersinkronisasi otomatis ke tabel induk `sptpd`, `sptpd_child`, dan masing-masing tabel spesifik `sptpd_*`.
6. **Penetapan Pajak (`/penetapan/*`)**
   - Nota Hitung Pajak (`nota_hitung`, `nhp_child`) dan SKPD (`skpd`, `skpd_child`) lengkap dengan **ID Billing** otomatis serta cetak SKPD.
7. **Pembayaran / BKP (`/pembayaran/sspd`)**
   - Pencatatan setoran Loket & Bank H2H (`sspd`, `sspd_detail`, `pembayaran`), otomatis menandai SKPD & SPTPD menjadi **Lunas**, mendukung pembatalan (void) transaksional dan cetak SSPD.
8. **Penagihan & Ketetapan Lanjutan (`/penagihan/*`)** *(Tahap 2)*
   - STPD (`stpd`, `stpd_child`) dengan perhitungan sanksi keterlambatan otomatis 2%/bulan (maks. 48%).
   - Ketetapan Lanjutan: `SKPDKB`, `SKPDKBT`, `SKPDLB`, dan `SKPDN`.
   - Surat Pemberitahuan & Teguran I–III (`surat_tegur`, `surat_tegur2..4`), Surat Paksa (`surat_paksa`), serta Fiskal Reklame (`fiskal_reklame`) lengkap dengan halaman cetak resmi.
9. **Retribusi Daerah (`/retribusi/*`)** *(Tahap 2)*
   - Alur lengkap SPTRD → SKRD → SSRD (`sptrd`, `skrd`, `ssrd`, `pembayaran_ret`), cetak SKRD/SSRD, pembatalan (void), serta Master Lokasi Pasar & Tarif Retribusi.
10. **Realisasi Anggaran & STS / Bend-17 (`/realisasi/*`)** *(Tahap 2)*
   - Pengelolaan RKA (`trdrka`) serta penerbitan & cetak STS / Bend-17 (`hsts`, `dsts`, `trhkasin_pkd`, `trdkasin_pkd`) dari kumpulan SSPD.
11. **Pusat Laporan & Ekspor Excel/PDF (`/laporan/*`)** *(Tahap 2)*
    - 8 laporan terstruktur (Realisasi SSPD, Target vs Realisasi APBD, Ketetapan SKPD, Tunggakan & Piutang, Daftar WP BK-06, Rekon Bank & STS, Penagihan, Retribusi) dengan cetak PDF dan ekspor CSV siap Excel.
12. **Server-Side DataTable Skala Jutaan Data (`/datatable/{entity}` & `/datatable/lookup/{type}`)**
    - Seluruh 20 halaman tabel utama (Pendaftaran, 9 SPTPD, Nota Hitung, SKPD, SSPD, Penagihan, Retribusi, Realisasi/STS, Master Data, Users) menggunakan `ClarvoDataTable` AJAX server-side tanpa `COUNT(*)` penuh.
    - Estimasi total baris O(1) via `INFORMATION_SCHEMA.TABLES.TABLE_ROWS` (ter-cache 60 detik), paginasi **N+1 peek** (`LIMIT N+1`), pencarian *Smart Index* / *Prefix Cepat* (320ms debounce + `AbortController`), sorting kolom server-side, serta migrasi indeks performa MariaDB (`2026_01_01_000008_add_sopd_performance_indexes.php`).

---

## Prasyarat Lingkungan (Windows / MySQL / MariaDB)

- **PHP >= 8.1** (teruji di PHP 8.1.29) + **Composer**
- **MySQL 5.7+ / 8.0+ atau MariaDB 10.4+**
- **Ekstensi PHP Wajib**: `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`

> **Penting untuk instalasi PHP lokal (`C:\myserver\php\php.ini`):**
> Pastikan baris berikut aktif (hapus tanda `;` di awal baris) pada `php.ini` sebelum menjalankan MySQL/MariaDB:
> ```ini
> extension=mysqli
> extension=pdo_mysql
> extension=pdo_sqlite
> extension=sqlite3
> ```

---

## Instalasi & Koneksi Database MySQL / MariaDB

1. **Masuk ke direktori project:**
   ```powershell
   cd C:\Users\Administrator\.gemini\antigravity\scratch\sopd-laravel
   ```

2. **Sesuaikan file `.env` untuk MySQL / MariaDB:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sopd
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Pilih salah satu skenario database berikut:**

   > **Status Database Terhubung (`simpatda` di `187.77.121.17`):**
   > Seluruh migrasi Laravel (11 migrasi, termasuk `personal_access_tokens`, `postheader`, `postdetail`, dan perluasan kolom `admin.password` ke `VARCHAR(255)`) sudah berhasil dijalankan secara non-destruktif tanpa mengubah data existing (`admin`, `identitas_perusahaan`, `sptpd`, `skpd`, `sspd`).
   >
   > Jika ekstensi `pdo_mysql` belum diaktifkan secara global di `C:\myserver\php\php.ini`, Anda tetap bisa langsung menjalankan server lokal dengan perintah:
   > ```powershell
   > php -d extension=pdo_mysql -d extension=mysqli -S 127.0.0.1:8000 -t public
   > ```

   - **Opsi A — Menggunakan database existing `sopd_25032026.sql`:**
     1. Buat database `sopd` di MySQL/MariaDB dan import file `sopd_25032026.sql`.
     2. Jalankan migrasi token Sanctum agar REST API Bearer Token aktif (hanya membuat tabel `personal_access_tokens` jika belum ada, dan memperlebar kolom `admin.password` jika perlu untuk hash bcrypt):
        ```sql
        ALTER TABLE admin MODIFY password VARCHAR(255) NULL;
        ```
        Lalu jalankan:
        ```powershell
        php artisan migrate --path=database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php
        ```
     3. Login menggunakan akun yang sudah ada di tabel `admin` (hash MD5 legacy otomatis dikenali!).

   - **Opsi B — Database baru (Fresh Migrate + Demo Seeder):**
     1. Buat database kosong `sopd` di MySQL/MariaDB.
     2. Jalankan migrasi & seeder:
        ```powershell
        php artisan migrate --seed
        ```

4. **Jalankan server aplikasi:**
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Buka browser ke `http://127.0.0.1:8000`.

---

## Akun Demo (Jika menggunakan `SopdDemoSeeder`)

| Role | Username | Password |
| :--- | :--- | :--- |
| Administrator | `admin` | `admin123` |
| Operator Pendataan | `operator` | `operator123` |
| Bendahara Penerimaan | `bendahara` | `bendahara123` |

---

## Daftar REST API (`/api/v1/*` & Legacy `/api/c_api/*`)

- **Autentikasi Sanctum**
  - `POST /api/v1/auth/login` → menerima `username`, `password` (bcrypt/MD5), mengembalikan `token`
  - `GET /api/v1/auth/me` *(Bearer)*
  - `POST /api/v1/auth/logout` *(Bearer)*
- **Dashboard & Pencarian**
  - `GET /api/v1/dashboard/summary` *(Bearer)*
  - `GET /api/v1/search?q=...` *(Bearer)*
- **Master, Pendaftaran, Pendataan, Penetapan, Pembayaran *(Bearer)***
  - `GET/POST/PUT/DELETE /api/v1/master/{resource}` (`kecamatan`, `kelurahan`, `rekening`, `sptpd-types`, `jenis-usaha`, `tarif-reklame`, `target-pajak`, `tanda-tangan`)
  - `GET/POST /api/v1/register`, `POST /api/v1/register/{id}/approve`
  - `GET/POST /api/v1/pemilik`, `/api/v1/perusahaan`, `/api/v1/pengukuhan`
  - `GET/POST /api/v1/sptpd/{kode}`, `GET/PUT/DELETE /api/v1/sptpd/{kode}/{id}`
  - `GET/POST/DELETE /api/v1/nota-hitung`, `/api/v1/skpd`, `/api/v1/sspd`
- **Host-to-Host Bank Billing *(Bearer)***
  - `GET /api/v1/billing/{id_billing}` (Inquiry tagihan aktif)
  - `POST /api/v1/billing/{id_billing}/pay` (Pelunasan otomatis ke `sspd` & `pembayaran`)
- **Tahap 2: Penagihan, Ketetapan Lanjutan, Retribusi, STS & Laporan *(Bearer)***
  - `GET/POST/DELETE /api/v1/stpd`
  - `GET/POST /api/v1/ketetapan/{jenis}` (`skpdkb`, `skpdkbt`, `skpdlb`, `skpdn`)
  - `GET/POST /api/v1/teguran/{level}` (`0..3`)
  - `GET/POST /api/v1/surat-paksa`, `GET/POST /api/v1/fiskal-reklame`
  - `GET/POST /api/v1/retribusi/sptrd`, `/api/v1/retribusi/skrd`, `/api/v1/retribusi/ssrd`
  - `GET/POST/DELETE /api/v1/realisasi/sts`
  - `GET /api/v1/laporan/{slug}`
- **Kompatibilitas POS Tapping Box Legacy**
  - `POST /api/c_api/insertDataIntoDatabase`
  - `POST /api/c_api/insertDataIntoDatabaseDetail`

---

## Menjalankan Pengujian Otomatis

```powershell
php -d extension=pdo_sqlite -d extension=sqlite3 vendor\bin\phpunit
```
