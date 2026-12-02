# DailyNote API (Laravel + Supabase + Vercel)

RESTful API untuk aplikasi DailyNote. Data tersimpan di Supabase PostgreSQL, API di-deploy di Vercel.

| Method | Endpoint            | Fungsi                | Status sukses |
|--------|---------------------|-----------------------|---------------|
| GET    | /api/catatan        | Mengambil semua catatan | 200 |
| GET    | /api/catatan/{id}   | Mengambil detail catatan | 200 (404 jika tidak ada) |
| POST   | /api/catatan        | Menambahkan catatan   | 201 (422 jika tidak valid) |
| PUT    | /api/catatan/{id}   | Memperbarui catatan   | 200 (404 / 422) |
| DELETE | /api/catatan/{id}   | Menghapus catatan     | 204 No Content |

Body JSON untuk POST / PUT:

```json
{
  "judul": "Belajar Flutter",
  "isi": "Mempelajari RESTful API",
  "tanggal": "2026-11-25",
  "kategori": "Kuliah"
}
```

`kategori` harus salah satu dari: Kuliah, Tugas, Pribadi, Lainnya.

## File penting

- `app/Models/Catatan.php` – model Eloquent tabel `catatan`
- `app/Http/Controllers/Api/CatatanController.php` – CRUD + validasi + status code
- `routes/api.php` – `Route::apiResource('catatan', ...)`
- `bootstrap/app.php` – semua error `/api/*` dikembalikan sebagai JSON
- `database/supabase_catatan.sql` – script membuat tabel + 5 data awal di Supabase
- `vercel.json`, `Dockerfile.vercel`, `Caddyfile` – konfigurasi deployment Vercel

## Menjalankan lokal

```bash
composer install
cp .env.example .env      # isi DB_USERNAME & DB_PASSWORD Supabase
php artisan key:generate
php artisan serve
```

File `.env` TIDAK boleh di-commit (sudah ada di `.gitignore`).
