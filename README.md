# Simega

Aplikasi web untuk mengelola pegawai, kedai, dan jadwal shift di satu tempat. Jadwal mingguan dibuatkan otomatis, jadi admin tidak perlu menyusunnya satu per satu.

Project ini dikerjakan berkelompok. Lihat [daftar kontributor](https://github.com/NabihahAlya/simega2/graphs/contributors).

## Fitur

- **Jadwal:** buat jadwal mingguan otomatis per kedai, tukar pegawai antar shift, lalu terbitkan.
- **Pegawai:** tambah, ubah, hapus, dan lihat detail pegawai.
- **Kedai:** kelola data kedai beserta shift-nya.
- **Akun:** login, dan reset password dengan kode OTP lewat email.
- **Hak akses:** peran superadmin, admin, dan employee dengan izin yang berbeda.
- **Penggajian:** API sudah tersedia, halamannya masih dalam pengembangan.

## Dibuat dengan

| Bagian | Teknologi |
|---|---|
| `client/` | Vue 3, Vite, Pinia, Vue Router |
| `backend/` | Laravel 12, Sanctum, Spatie Permission |
| Database | MySQL |

## Menjalankan

Butuh PHP 8.2+, Composer, Node.js 20.19+, dan MySQL.

**1. Backend**

Buat database kosong bernama `backend_simega`, lalu:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Sesuaikan bagian `DB_` di `.env` dengan MySQL-mu. Isi juga bagian `MAIL_` kalau ingin mencoba reset password.

**2. Frontend**

Buka terminal baru:

```bash
cd client
npm install
npm run dev
```

Buka `http://localhost:5173`. Alamat API diatur di `client/.env.development`.
