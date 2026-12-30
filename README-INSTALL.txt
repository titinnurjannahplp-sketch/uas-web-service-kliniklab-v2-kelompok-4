PANDUAN MEMASANG FILE LARAVEL KLINIKLAB
=======================================

File di dalam ZIP ini adalah file modul Laravel (migration, model, middleware,
controller, route, bootstrap/app.php, dan Blade view) untuk proyek KlinikLab.

Langkah instalasi di Laragon:
1. Buat proyek Laravel baru di folder C:\laragon\www\:
   composer create-project laravel/laravel kliniklab-laravel
   cd kliniklab-laravel

2. Salin seluruh isi folder dari ZIP ini ke dalam folder proyek tersebut
   (timpa file bootstrap/app.php, routes/api.php, dan routes/web.php jika diminta).

3. Atur file .env agar terhubung ke database MySQL di Laragon:
   APP_TIMEZONE=Asia/Makassar
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kliniklab_db
   DB_USERNAME=root
   DB_PASSWORD=

4. Jalankan migrasi dan server:
   php artisan migrate
   php artisan serve

5. Buka http://127.0.0.1:8000 di browser.
