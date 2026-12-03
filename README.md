# Dentalio — Sistem Rekam Medis & Antrean Klinik

Aplikasi manajemen klinik dan rekam medis berbasis **Laravel 13**, **Vue 3**, **Tailwind CSS v4**, dan **Vite 8**.

## Fitur Utama

- Autentikasi & Dashboard ringkasan operasional klinik
- Master Data: Dokter, Perawat, Pasien, Jadwal Dokter, Apotek & Obat
- Operasional: Registrasi pasien, Antrean (V1 & V2 timeline scheduler), Work Schedule & penugasan, Rekam Medis

## Struktur Folder

```text
app/
  Http/
    Controllers/          # Web & AJAX API controllers
    Requests/             # FormRequest validation
  Models/                 # Eloquent models
  Providers/
database/
  factories/
  migrations/
  seeders/
resources/
  css/app.css             # Tailwind CSS v4 entry
  js/
    app.js                # Vue 3 mount entry
    features/
      antrean/components/ # Komponen Vue fitur antrean (alias @/)
  views/                  # Blade templates per domain
routes/
  web.php                 # Web & AJAX routes (route-cache safe, tanpa closure)
tests/
  Feature/
  Unit/
nginx/default.conf        # Konfigurasi Nginx + PHP-FPM
Dockerfile                # Multi-stage production image
compose.yaml              # Docker Compose (app + web)
pint.json                 # Konfigurasi Laravel Pint
```

## Menjalankan Secara Lokal

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Perintah Penting

| Perintah | Fungsi |
| --- | --- |
| `npm run dev` | Menjalankan Vite dev server |
| `npm run build` | Build aset frontend ke `public/build` |
| `php artisan test` | Menjalankan seluruh test PHPUnit |
| `./vendor/bin/pint --test` | Mengecek formatting PHP (Laravel Pint) |
| `php artisan route:cache` | Memastikan seluruh route bisa di-cache untuk production |

## Deployment Docker

```sh
docker compose up --build -d
```

Aplikasi akan tersedia di `http://localhost:8080`.
