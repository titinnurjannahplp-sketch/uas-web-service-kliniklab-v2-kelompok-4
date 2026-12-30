~~~~markdown
# Layanan Web KlinikLab

UAS Web Service — Sistem Layanan Pengakuan & Hasil Laboratorium Klinik melalui RESTful API.

**Kelompok 4** · Program Studi S1 Informatika · Universitas Mega Buana Palopo · 2026  
**Dosen Pengampu:** Abdul Malik, S.Kom., M.Cs.

| Anggota | NIM |
| :--- | :--- |
| Titin Nurjanah | IK2311005 |
| Enjelika | IK2311043 |
| Shofi Salzabila | IK2311020 |

## 1. Ringkasan Proyek

KlinikLab Web Service adalah aplikasi berbasis Laravel dan MySQL (`kliniklab_db`) yang memodelkan layanan laboratorium klinik dengan fokus pada pertukaran data yang terstruktur melalui RESTful API. Antarmuka web (`resources/views/kliniklab.blade.php`) berperan sebagai klien untuk menampilkan dan mengelola alur permintaan hingga hasil pemeriksaan laboratorium.

### Fitur Utama
- **Manajemen Permintaan Lab (`lab_requests`):** pencatatan permintaan pemeriksaan (kode pasien, nama pasien, jenis pemeriksaan, dokter pengirim, prioritas `NORMAL`/`URGENT`, catatan, dan status `DITERIMA` → `SELESAI`).
- **Manajemen Hasil Lab (`lab_results`):** pencatatan parameter hasil pemeriksaan (misalnya Hemoglobin, nilai, satuan, serta status validasi) yang terhubung dengan `request_id` melalui Foreign Key (`ON DELETE CASCADE`).
- **Autentikasi / Validasi Token API:** proteksi endpoint API menggunakan middleware khusus `KlinikLabTokenMiddleware`.
- **Antarmuka Web Interaktif:** tampilan Blade (`kliniklab.blade.php`) untuk mempermudah demo dan simulasi transaksi secara lokal.
- **Dump Database Siap Pakai:** tersedia file SQL `kliniklab_db (1).sql` (disarankan di-rename menjadi `database/kliniklab_db.sql`) berisi struktur tabel dan data simulasi.

## 2. Arsitektur dan Struktur Alur

```text
┌────────────────────────────┐        HTTP / JSON         ┌──────────────────────────────────┐
│  Klien Web / Postman       │ ─────────────────────────▶ │  RESTful API (routes/api.php)    │
│  kliniklab.blade.php       │ ◀───────────────────────── │  Laravel + Token Middleware      │
└────────────────────────────┘                            └───────────────┬──────────────────┘
                                                                          │
                                                                          ▼
                                                          ┌──────────────────────────────────┐
                                                          │  LabRequestController            │
                                                          │  Validasi & Logika Bisnis        │
                                                          └───────────────┬──────────────────┘
                                                                          │ Eloquent ORM
                                                                          ▼
                                                          ┌──────────────────────────────────┐
                                                          │  MySQL Database (kliniklab_db)   │
                                                          │  - lab_requests                  │
                                                          │  - lab_results (FK request_id)   │
                                                          └──────────────────────────────────┘
```

### Aturan Data & Relasi
- **Kunci relasi:** `lab_results.request_id` → `lab_requests.request_id` (`ON DELETE CASCADE`).
- **Kolom unik:** `request_id` pada `lab_requests` dan `lab_results`.
- **Timestamp:** `requested_at`, `created_at`, `updated_at` dicatat pada tabel transaksi.

## 3. Teknologi

- **Backend:** PHP 8.1+, Laravel Framework, Laravel Sanctum
- **Basis Data:** MySQL 8.0 (`kliniklab_db`)
- **Frontend:** Blade (`resources/views/kliniklab.blade.php`)
- **Pengujian:** Postman / cURL / Browser lokal

## 4. Instalasi dan Menjalankan Aplikasi

### Prasyarat
- PHP 8.1+ (dengan ekstensi PDO MySQL, Mbstring, OpenSSL)
- Composer
- MySQL / MariaDB (misalnya Laragon/XAMPP di `127.0.0.1:3306`)

### Langkah
```bash
# 1. Masuk ke folder proyek
cd kelompok_4

# 2. Pasang dependensi PHP (hindari commit folder vendor/)
composer install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Atur kredensial database di `.env` setelah membuat database `kliniklab_db` di MySQL/phpMyAdmin:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kliniklab_db
DB_USERNAME=root
DB_PASSWORD=
```

Siapkan skema & data simulasi:
- **Import SQL (data simulasi langsung ada):** import `database/kliniklab_db.sql` ke `kliniklab_db`.
- **Migrasi bersih:** `php artisan migrate`

Jalankan server:
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

## 5. Kontrak API & Contoh Pengujian Manual

Sesuaikan path persisnya dengan isi `routes/api.php` dan `LabRequestController.php` di repositori kamu.

### Header Umum
- `Accept: application/json`
- `Content-Type: application/json`
- Header token sesuai konfigurasi `KlinikLabTokenMiddleware`

### Contoh Request (cURL)
```bash
curl -X GET "[http://127.0.0.1:8000/api/](http://127.0.0.1:8000/api/)<endpoint-permintaan>" \
  -H "Accept: application/json" \
  -H "<HEADER-TOKEN>: <TOKEN_UJI>"
```

### Skenario Uji Demo
1. Buat permintaan lab baru (status: `DITERIMA`, priority: `NORMAL` atau `URGENT`).
2. Ambil daftar permintaan dan pastikan `request_id` baru muncul.
3. Input hasil lab (`parameter`, `value`, `unit`, `validated`) dan ubah status permintaan menjadi `SELESAI`.
4. Uji akses tanpa/dengan token salah untuk memastikan permintaan ditolak oleh middleware.
5. Uji penghapusan permintaan dan pastikan baris terkait di `lab_results` ikut terhapus (`ON DELETE CASCADE`).

## 6. Data Simulasi (`kliniklab_db`)

| `request_id` | Pasien | Pemeriksaan | Prioritas | Status | Hasil (Hemoglobin) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `REQ-2026-00001` | nabila | Darah rutin (`LAB-DARAH-01`) | NORMAL | SELESAI | 14.2 g/dL |
| `REQ-2026-00002` | titin | Urin lengkap (`LAB-URIN-01`) | NORMAL | SELESAI | 17 g/dL |
| `REQ-2026-00003` | sulastri | Gula darah sewaktu (`LAB-GULA-01`) | NORMAL | SELESAI | 12 g/dL |
| `REQ-2026-00004` | serni | Gula darah sewaktu (`LAB-GULA-01`) | NORMAL | SELESAI | 30 g/dL |
| `REQ-2026-00005` | dian | Urin lengkap (`LAB-URIN-01`) | NORMAL | DITERIMA | (belum ada) |
| `REQ-2026-00006` | enjel | Urin lengkap (`LAB-URIN-01`) | URGENT | SELESAI | 200 g/dL |

## 7. Struktur Folder Penting

```text
app/
  Http/
    Controllers/Api/LabRequestController.php
    Middleware/KlinikLabTokenMiddleware.php
  Models/
    LabRequest.php
    LabResult.php
    User.php
database/
  migrations/2026_01_01_000001_create_kliniklab_tables.php
  kliniklab_db.sql
resources/views/kliniklab.blade.php
routes/api.php
routes/web.php
README-INSTALL.txt
README.md
```

## 8. Keamanan, Kebersihan Repo & Troubleshooting

| Aspek / Kendala | Aturan & Solusi |
| :--- | :--- |
| **Kebersihan Repo** | Jangan push `vendor/`, `.env`, dan log mentah (`storage/logs/laravel.log`); pastikan `.gitignore` aktif. |
| **SQLSTATE / Koneksi Gagal** | Cek apakah MySQL sudah berjalan, pastikan nama database adalah `kliniklab_db`, dan sesuaikan kredensial di `.env`. |
| **Error 401 / 403 Token** | Pastikan header token yang dikirim sudah sesuai dengan aturan pada `KlinikLabTokenMiddleware`. |
| **Duplicate `request_id`** | Reset atau import ulang `kliniklab_db.sql` sebelum mengulang skenario uji. |

## 9. Keterbatasan dan Catatan Pengembangan

| Kategori | Keterangan |
| :--- | :--- |
| **Data Simulasi** | Seluruh data pasien dan hasil uji pada dump SQL merupakan data simulasi akademik. |
| **Batasan Fitur** | Belum mencakup integrasi alat lab fisik, gateway pembayaran eksternal, maupun notifikasi email/SMS otomatis. |
| **Dokumentasi Tim** | Disarankan menyertakan `CONTRIBUTIONS.md` untuk merinci kontribusi tiap anggota Kelompok 4. |
~~~~
