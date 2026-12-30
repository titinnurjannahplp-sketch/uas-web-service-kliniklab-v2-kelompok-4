Layanan Web KlinikLabUAS Web Service — Sistem Layanan Pengakuan & Hasil Laboratorium Klinik melalui RESTful API.Kelompok 4 · Program Studi S1 Informatika · Universitas Mega Buana Palopo · 2026Dosen Pengampu: Abdul Malik, S.Kom., M.Cs.AnggotaNIMTitin NurjanahIK2311005EnjelikaIK2311043Shofi SalzabilaIK23110201. Ringkasan ProyekKlinikLab Web Service adalah aplikasi berbasis Laravel dan MySQL (kliniklab_db) yang memodelkan layanan laboratorium klinik dengan fokus pada pertukaran data yang terstruktur melalui RESTful API. Antarmuka web (resources/views/kliniklab.blade.php) berperan sebagai klien untuk menampilkan dan mengelola alur permintaan hingga hasil pemeriksaan laboratorium.Fitur UtamaManajemen Permintaan Lab (lab_requests): pencatatan permintaan pemeriksaan (kode pasien, nama pasien, jenis pemeriksaan, dokter pengirim, prioritas NORMAL/URGENT, catatan, dan status DITERIMA → SELESAI).Manajemen Hasil Lab (lab_results): pencatatan parameter hasil pemeriksaan (misalnya Hemoglobin, nilai, satuan, serta status validasi) yang terhubung dengan request_id melalui Foreign Key (ON DELETE CASCADE).Autentikasi / Validasi Token API: proteksi endpoint API menggunakan middleware khusus KlinikLabTokenMiddleware.Antarmuka Web Interaktif: tampilan Blade (kliniklab.blade.php) untuk mempermudah demo dan simulasi transaksi secara lokal.Dump Database Siap Pakai: tersedia file SQL kliniklab_db (1).sql (disarankan di-rename menjadi database/kliniklab_db.sql) berisi struktur tabel dan data simulasi.2. Arsitektur dan Struktur AlurPlaintext┌────────────────────────────┐        HTTP / JSON         ┌──────────────────────────────────┐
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
Aturan Data & RelasiKunci relasi: lab_results.request_id → lab_requests.request_id (ON DELETE CASCADE).Kolom unik: request_id pada lab_requests dan lab_results.Timestamp: requested_at, created_at, updated_at dicatat pada tabel transaksi.3. TeknologiBackend: PHP 8.1+, Laravel Framework, Laravel SanctumBasis Data: MySQL 8.0 (kliniklab_db)Frontend: Blade (resources/views/kliniklab.blade.php)Pengujian: Postman / cURL / Browser lokal4. Instalasi dan Menjalankan AplikasiPrasyaratPHP 8.1+ (dengan ekstensi PDO MySQL, Mbstring, OpenSSL)ComposerMySQL / MariaDB (misalnya Laragon/XAMPP di 127.0.0.1:3306)LangkahBash# 1. Masuk ke folder proyek
cd kelompok_4

# 2. Pasang dependensi PHP (hindari commit folder vendor/)
composer install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
Atur kredensial database di .env setelah membuat database kliniklab_db di MySQL/phpMyAdmin:Cuplikan kodeDB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kliniklab_db
DB_USERNAME=root
DB_PASSWORD=
Siapkan skema & data simulasi:Import SQL (data simulasi langsung ada): import database/kliniklab_db.sql ke kliniklab_db.Migrasi bersih: php artisan migrateJalankan server:Bashphp artisan serve --host=127.0.0.1 --port=8000
5. Kontrak API & Contoh Pengujian ManualSesuaikan path persisnya dengan isi routes/api.php dan LabRequestController.php di repositori kamu.Header UmumAccept: application/jsonContent-Type: application/jsonHeader token sesuai konfigurasi KlinikLabTokenMiddlewareContoh Request (cURL)Bashcurl -X GET "http://127.0.0.1:8000/api/<endpoint-permintaan>" \
  -H "Accept: application/json" \
  -H "<HEADER-TOKEN>: <TOKEN_UJI>"
Skenario Uji DemoBuat permintaan lab baru (status: DITERIMA, priority: NORMAL atau URGENT).Ambil daftar permintaan dan pastikan request_id baru muncul.Input hasil lab (parameter, value, unit, validated) dan ubah status permintaan menjadi SELESAI.Uji akses tanpa/dengan token salah untuk memastikan permintaan ditolak oleh middleware.Uji penghapusan permintaan dan pastikan baris terkait di lab_results ikut terhapus (ON DELETE CASCADE).6. Data Simulasi (kliniklab_db)request_idPasienPemeriksaanPrioritasStatusHasil (Hemoglobin)REQ-2026-00001nabilaDarah rutin (LAB-DARAH-01)NORMALSELESAI14.2 g/dLREQ-2026-00002titinUrin lengkap (LAB-URIN-01)NORMALSELESAI17 g/dLREQ-2026-00003sulastriGula darah sewaktu (LAB-GULA-01)NORMALSELESAI12 g/dLREQ-2026-00004serniGula darah sewaktu (LAB-GULA-01)NORMALSELESAI30 g/dLREQ-2026-00005dianUrin lengkap (LAB-URIN-01)NORMALDITERIMA(belum ada)REQ-2026-00006enjelUrin lengkap (LAB-URIN-01)URGENTSELESAI200 g/dL7. Struktur Folder PentingPlaintextapp/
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
8. Keamanan, Kebersihan Repo & TroubleshootingAspek / KendalaAturan & SolusiKebersihan RepoJangan push vendor/, .env, dan log mentah (storage/logs/laravel.log); pastikan .gitignore aktif.SQLSTATE / Koneksi GagalCek apakah MySQL sudah berjalan, pastikan nama database adalah kliniklab_db, dan sesuaikan kredensial di .env.Error 401 / 403 TokenPastikan header token yang dikirim sudah sesuai dengan aturan pada KlinikLabTokenMiddleware.Duplicate request_idReset atau import ulang kliniklab_db.sql sebelum mengulang skenario uji.9. Keterbatasan dan Catatan PengembanganKategoriKeteranganData SimulasiSeluruh data pasien dan hasil uji pada dump SQL merupakan data simulasi akademik.Batasan FiturBelum mencakup integrasi alat lab fisik, gateway pembayaran eksternal, maupun notifikasi email/SMS otomatis.Dokumentasi TimDisarankan menyertakan CONTRIBUTIONS.md untuk merinci kontribusi tiap anggota Kelompok 4.
