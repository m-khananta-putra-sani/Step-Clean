# STEP CLEAN — Your Sneakers, Our Care
PHP Native + PDO + MySQL + Bootstrap 5 (tanpa framework PHP).
## Instalasi XAMPP
1. Salin folder `step-clean` ke `C:\xampp\htdocs\`. Nyalakan Apache & MySQL.
2. Buka phpMyAdmin → Import `database/step_clean.sql`, lalu `database/seed.sql`.
3. Salin `.env.example` menjadi `.env` (sudah disertakan), sesuaikan DB bila perlu.
4. (Opsional) `composer install` di folder proyek. Tanpa Composer, autoloader cadangan di `public/index.php` tetap bekerja.
5. Buka `http://localhost/step-clean/public/index.php` (atau `http://localhost/step-clean/`).
6. Admin: `?p=admin-login` — user `admin`, password `admin123` (ganti setelah instalasi). Kode demo tracking: `SC-DEMO-0001`.
Butuh ekstensi PHP `pdo_mysql` dan `fileinfo` (aktif default di XAMPP).
## Struktur
`app/Core` (Db, Sec) · `app/Controllers` (Web, Admin) · `resources/views` · `public/` (front controller, assets, uploads) · `database/` · `config/`
## Traceability FR → modul → tabel
| FR | Modul | Tabel |
|---|---|---|
| 001-002 | Web::home (layanan & harga) | services |
| 003-007 | Web::booking/book (harga & estimasi dihitung server) | customers, shoes, orders, order_items, pickup_delivery, payments |
| 008 | Web::track | orders, customers |
| 009-010,013,015 | Admin::orders/order/dash | orders, notifications |
| 011-012 | Admin::services | services |
| 014 | Admin::login | users |
| 016 | Admin::order (form pickup/delivery) | pickup_delivery |
| 017 | Notifikasi otomatis saat booking & ganti status | notifications |
| 018 | Web::contact, Admin::messages | contact_messages |
