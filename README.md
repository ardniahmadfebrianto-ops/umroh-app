# Safar Umroh

Aplikasi Laravel untuk melihat paket umroh, mengelola paket, dan mengatur akun jamaah.

## Menjalankan aplikasi

1. Pasang dependency PHP dan JavaScript:

       composer install
       Copy-Item .env.example .env
       php artisan key:generate
       npm install

2. Atur koneksi database di .env, lalu siapkan tabel:

       php artisan migrate

3. Jalankan server dan aset frontend:

       composer run dev

   Buka http://localhost:8000. Halaman utama akan mengarahkan ke login.

## Struktur aplikasi

- routes/: pemetaan URL dan middleware.
- app/Http/Controllers/: autentikasi, profil, dashboard, dan pengelolaan paket.
- app/Models/: model Eloquent User dan Package.
- resources/views/: halaman Blade dan layout.
- database/migrations/: skema tabel.

Request divalidasi di controller sebelum perubahan disimpan melalui model. Pembuatan akun publik dinonaktifkan; hanya role admin yang dapat mengelola paket.

## Menetapkan pengelola

Buat akun pengelola melalui seeder atau Tinker, lalu ubah role akun tersebut melalui Tinker:

       php artisan tinker

Di prompt Tinker, jalankan:

       $user = \App\Models\User::where('email', 'email-pengelola@example.com')->firstOrFail();
       $user->role = 'admin';
       $user->save();

## Fitur saat ini

- Login, daftar, logout, dan pemulihan kata sandi.
- Dashboard jamaah dan daftar paket.
- Halaman admin untuk melihat dan menambahkan paket.
- Pengaturan profil dan kata sandi.
- Web Push untuk memberi tahu jamaah ketika pendaftarannya disetujui.

Pengiriman tautan reset kata sandi memerlukan konfigurasi mail di .env.

## Mengaktifkan WhatsApp (Fonnte)

1. Hubungkan nomor pengirim di dashboard Fonnte, lalu salin token perangkat ke `FONNTE_TOKEN` di `.env`.
2. Jalankan `php artisan migrate` untuk menambah kolom `users.phone` dan status kirim WhatsApp.

Nomor WhatsApp jamaah diambil otomatis dari formulir pendaftaran paket dan tersimpan ke profil, jadi admin tidak mengisi manual. Pengingat manasik dan siaran admin dikirim ke browser dan WhatsApp sekaligus. Isi pesan boleh memakai `{nama}`, `{paket}`, `{tanggal_berangkat}`, `{tanggal_manasik}`. Jamaah menjawab hadir atau tidak lewat tautan di pesan WhatsApp.

## Mengaktifkan Web Push

1. Generate kunci VAPID satu kali:

       php artisan webpush:keys

2. Salin `VAPID_PUBLIC_KEY` dan `VAPID_PRIVATE_KEY` ke `.env`, lalu isi `VAPID_SUBJECT` dengan alamat email pengelola yang valid. Jangan bagikan kunci privat.
3. Jalankan migrasi:

       php artisan migrate

4. Jalankan aplikasi melalui HTTPS (atau `localhost` saat pengembangan), login di browser, lalu tekan **Aktifkan notifikasi** dan izinkan notifikasi.

Notifikasi dikirim ketika admin menyetujui pendaftaran. Browser harus mendukung Push API dan service worker. Kunci VAPID harus tetap sama setelah subscription dibuat.
