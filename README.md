# LUMINA

LUMINA adalah aplikasi Laravel untuk membantu mahasiswa mencatat tugas, memantau status pengerjaan, serta melihat tenggat di kalender.

## Menjalankan secara lokal

Siapkan PHP 8.2 atau yang lebih baru, Composer, dan Node.js 20.19+ atau 22.12+. Konfigurasi bawaan menggunakan MySQL. Buat database `praktikum_paw` dan sesuaikan kredensial di `.env`.

~~~bash
composer install
cp .env.example .env
php artisan key:generate
~~~

Untuk memakai SQLite, aktifkan ekstensi PDO SQLite, jalankan `touch database/database.sqlite`, ubah `DB_CONNECTION` menjadi `sqlite`, dan hapus baris `DB_DATABASE` dari `.env`. Laravel akan memakai file `database/database.sqlite`.

~~~bash
php artisan migrate
npm ci
npm run build
php artisan serve
~~~

Buka <http://127.0.0.1:8000>, buat akun, lalu masuk untuk menambah tugas. Instalasi yang sudah berjalan perlu menjalankan `php artisan migrate` agar kolom detail tugas tersedia.

## Pengujian

Jalankan `php artisan test`. Pengujian yang mengakses database memakai SQLite dalam memori.