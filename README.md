# RS Sakinah Monitoring

Monitoring ketersediaan kamar RSI Sakinah Mojokerto.

- Framework: Laravel 12.x, PHP 8.3
- Realtime UI: Livewire + Livewire Volt
- Frontend: Tailwind CSS, Vite

## Fitur Utama
- TV Display publik: ringkasan, grid per kelas, running text.
- Admin Dashboard: kartu ringkasan, filter kelas, tabel beds.
- CRUD Bed sederhana langsung di dashboard (create, edit, delete).
- Desain pixel-perfect sesuai Figma (font Poppins).

---

## Cara Clone & Jalankan

1. Clone repository
```
git clone https://github.com/USERNAME/rs-sakinah-monitoring.git
cd rs-sakinah-monitoring
```

2. Instal dependency PHP
```
composer install
```

3. Salin file environment dan generate key
```
copy .env.example .env  # Windows
php artisan key:generate
```

4. Konfigurasi database
- Edit `.env` (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

5. Migrasi & seed (opsional: siapkan data awal & akun admin)
```
php artisan migrate --seed
```

6. Instal dependency frontend (opsional)
```
npm install
npm run build   # atau npm run dev saat pengembangan
```

7. Jalankan aplikasi
```
php artisan serve
# akses http://127.0.0.1:8000
```

Login Admin (default seeder):
- Email: `admin@rssakinah.com`
- Password: `password123`

---

## Rute Penting
- TV Display: `GET /tv`
- Login: `GET /login`
- Dashboard: `GET /dashboard` (auth)
- Logout: `POST /logout`

CRUD Beds (di dashboard):
- Create: `POST /beds`
- Update: `PUT /beds/{bed}`
- Delete: `DELETE /beds/{bed}`

---

## Catatan Produksi
- Jangan commit `.env`, `vendor/`, `node_modules/` (sudah terdaftar di `.gitignore`).
- Gunakan `.env.example` untuk berbagi konfigurasi tanpa rahasia.
- Set APP_KEY, APP_URL, dan konfigurasi DB/cache/mail sesuai environment.

---

## Lisensi
MIT
