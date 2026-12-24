# Deploy Laravel ke InfinityFree (Checklist)

Dokumen ini untuk project Laravel ini (`PHP ^8.2`, Laravel 12) saat deploy ke InfinityFree (shared hosting).

## Ringkasan masalah production yang ditemukan

Gejala pada domain production (`https://laravel-app.totalh.net/`):
- HTTPS/HTTP tidak mengembalikan response Laravel yang valid (connection closed / empty reply), termasuk endpoint sederhana `/__health`.

Penyebab paling mungkin (berdasarkan audit repo):
1. **Konfigurasi environment production salah/tidak lengkap** (contoh di `.env.production` lama: env/debug/url tidak production, DB MySQL aktif tapi kredensial dikomentari, session/cache pakai database).
2. **Ketidakcocokan runtime/deploy di InfinityFree**: PHP bukan 8.2+, ekstensi PHP kurang, `vendor/` tidak lengkap/corrupt saat upload, atau permission `storage/` dan `bootstrap/cache/` tidak writable.
3. **Rewrite root ke `public/` kurang aman** (sudah diperbaiki di `.htaccess` root repo ini).

> Catatan: log lokal lama juga menunjukkan bug aplikasi pada `/buku` (`Undefined array key "judul"`), tapi ini bukan penyebab domain gagal total.

## Checklist sebelum upload

- [ ] Pastikan PHP di InfinityFree diset ke **8.2 atau lebih baru** (sesuai `composer.json`).
- [ ] Jalankan install dependency di lokal dengan PHP kompatibel:
  - `composer install --no-dev --optimize-autoloader`
- [ ] Bersihkan cache Laravel lokal sebelum membuat paket upload:
  - `php artisan optimize:clear`
- [ ] Pastikan folder berikut ada dan siap diupload:
  - `vendor/`
  - `bootstrap/cache/` (boleh kosong isi cache, tapi folder harus ada)
  - `storage/` (beserta subfolder)
- [ ] Jangan upload file/folder ini:
  - `.env` lokal
  - `.git/` (opsional, tidak perlu)
  - `node_modules/`
  - `tests/` (opsional)

## Konfigurasi `.env` di server (penting)

InfinityFree tidak menyediakan SSH/Composer untuk project ini, jadi konfigurasi dilakukan via file.

1. Copy template `.env.production.example` menjadi `.env` di server.
2. Isi nilai berikut:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://laravel-app.totalh.net`
   - `APP_KEY=` (wajib)
3. Isi kredensial MySQL dari panel InfinityFree:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=...`
   - `DB_PORT=3306`
   - `DB_DATABASE=...`
   - `DB_USERNAME=...`
   - `DB_PASSWORD=...`
4. Untuk stabilitas awal di shared hosting, gunakan:
   - `SESSION_DRIVER=file`
   - `CACHE_STORE=file`
   - `QUEUE_CONNECTION=sync`

### Cara set `APP_KEY` tanpa SSH
Jalankan di lokal:
```bash
php artisan key:generate --show
```
Lalu tempel nilainya ke `APP_KEY=` di `.env` server (format `base64:...`).

## Struktur / document root

- Root project boleh berada di `htdocs/` dengan `.htaccess` root yang meneruskan request ke `public/`.
- File `.htaccess` root repo ini sudah disiapkan untuk pola tersebut.
- Pastikan `public/.htaccess` Laravel juga ikut ter-upload.

Jika hosting mengizinkan document root langsung ke folder `public/`, itu lebih baik. Sesuaikan penempatan file project.

## Permission (wajib writable)

Pastikan writable oleh web server:
- `storage/` (rekursif)
- `bootstrap/cache/`

Jika permission salah, Laravel bisa gagal membuat log/cache/session/view compiled dan menyebabkan error/blank response.

## Langkah upload (manual FTP / FileZilla)

1. Upload seluruh project ke target (`htdocs/` atau folder domain).
2. Pastikan `.env` server sudah benar.
3. Pastikan `vendor/` ter-upload lengkap (jumlah file besar; tunggu sampai selesai).
4. Pastikan permission `storage/` dan `bootstrap/cache/` benar.

## Verifikasi setelah deploy

- Buka `https://laravel-app.totalh.net/` (harus menampilkan response route `/`).
- Buka `https://laravel-app.totalh.net/__health` (harus JSON `{"ok":true}`).
- Jika masih gagal, cek **Error Log** di panel InfinityFree untuk pesan fatal PHP sebenarnya.

## Jika masih error (cek cepat)

- **HTTP/HTTPS empty reply / connection closed:** cek versi PHP, ekstensi PHP, error fatal, dan kelengkapan `vendor/`.
- **Error 500 setelah response mulai muncul:** cek `storage/logs/laravel.log` (jika bisa ditulis), permission folder, dan konfigurasi `.env`.
- **Error DB:** cek host/database/user/password dari panel InfinityFree; pastikan DB sudah dibuat.
- **Halaman `/buku` error:** ada bug aplikasi terpisah (lihat log lokal lama), perbaiki kode/view setelah deploy stabil.
