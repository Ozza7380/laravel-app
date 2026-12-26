# Deploy Laravel ke InfinityFree (Checklist)

Dokumen ini untuk project Laravel ini (`PHP ^8.2`, Laravel 12) saat deploy ke InfinityFree (shared hosting).

## Ringkasan masalah production yang ditemukan

Gejala pada domain production (`https://laravel-app.totalh.net/`):
- Awalnya HTTPS/HTTP tidak mengembalikan response Laravel yang valid (connection closed / empty reply), termasuk endpoint sederhana `/__health`.
- Setelah deploy ulang, muncul **CloudLinux Test Page** (halaman welcome default Apache), yang menandakan webroot tidak menemukan file index yang bisa dieksekusi.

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
- [ ] Pastikan **tidak ada** `bootstrap/cache/config.php` di paket upload (config cache akan mengunci nilai `.env` lokal dan mengabaikan `.env` server).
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

- Root project boleh berada di `htdocs/` dengan `.htaccess` root yang meneruskan request ke `public/index.php`.
- File `.htaccess` root repo ini sudah disiapkan untuk pola tersebut (termasuk request `/` root).
- Pastikan `public/.htaccess` Laravel juga ikut ter-upload (file tersembunyi/dotfile sering terlewat saat upload FTP).
- **Penting:** isi `htdocs/` harus berupa isi folder project secara langsung (`.htaccess`, `app/`, `vendor/`, `public/`, `.env`), **bukan** folder berlapis seperti `htdocs/laravel-app/...`.

Jika hosting mengizinkan document root langsung ke folder `public/`, itu lebih baik. Sesuaikan penempatan file project.

## Kenapa bisa muncul "CloudLinux Test Page"

Halaman default Apache/CloudLinux itu muncul ketika document root tidak menemukan file index yang bisa dieksekusi (`index.php`/`index.html`), sehingga Apache menampilkan halaman welcome bawaan. Penyebab umum pada deploy ini:

1. **File project tidak berada langsung di document root `htdocs/`** (misal ter-upload ke subfolder `htdocs/laravel-app/` atau ke folder domain lain), sehingga `htdocs/` kosong/tanpa index.
2. **`.htaccess` root tidak ter-upload** (FTP client sering melewatkan dotfile), atau `.htaccess` versi lama yang punya syarat `!-d` sehingga request `/` tidak di-rewrite ke `public/index.php` karena `/` dianggap direktori yang sudah ada.
3. **`public/` tidak ada atau kosong** di server (upload `public/` gagal/terpotong).

Cara memastikan: buka File Manager / FTP di InfinityFree dan cek isi `htdocs/` — harus ada `.htaccess` (isi terbaru), `public/index.php`, `vendor/autoload.php`, dan `.env` tepat di dalam `htdocs/`.

### Peringatan penting soal `.env`
**Jangan menyalin `.env.production` yang lama menjadi `.env`.** File itu masih berisi `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://localhost`, kredensial MySQL dalam komentar, serta `SESSION_DRIVER=database` / `CACHE_STORE=database`. Setelah halaman welcome hilang, konfigurasi itu akan langsung memicu error 500 (koneksi DB gagal). Gunakan `.env.production.example` dari branch ini sebagai dasar `.env` di server, lalu isi kredensial MySQL asli dari panel InfinityFree.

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

## Debug: `SQLSTATE[HY000] [2002] Connection refused (Host: 127.0.0.1, Port: 3306, Database: laravel)`

Error ini muncul pada `GET /` lewat middleware `web` → `StartSession` → `DatabaseSessionHandler` → `select * from sessions ...`.

**Penyebab persis:** nilai `Host: 127.0.0.1`, `Port: 3306`, `Database: laravel`, `username: root`, `password: ''` adalah **default hardcode di `config/database.php`** saat variabel `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` tidak terbaca dari `.env` (di `.env.production` lama semua baris DB dikomentari). Karena `SESSION_DRIVER=database`, setiap request web langsung membuka koneksi MySQL sebelum route `/` dijalankan → 500.

Catatan: kolom "No database queries detected" pada halaman error itu normal — koneksi gagal sebelum query sempat tercatat di query log.

### Perbaikan cepat (tanpa DB, langsung membuat `/` dan `/__health` hidup)
Di `.env` server, set:
```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```
Lalu pastikan **tidak ada** `bootstrap/cache/config.php` di server (jika ada, hapus via FTP). Kalau config ter-cache, `.env` yang diubah tidak akan dibaca Laravel.

### Perbaikan penuh (memakai MySQL InfinityFree)
1. Di `.env` server, **hapus tanda `#`** dan isi kredensial asli dari panel InfinityFree:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=sqlxxx.infinityfree.com
   DB_PORT=3306
   DB_DATABASE=if0_xxxxxxx_nama
   DB_USERNAME=if0_xxxxxxx
   DB_PASSWORD=password_dari_panel
   ```
2. Buat tabel di database tersebut. Opsi tanpa SSH:
   - Jalankan migrasi dari lokal dengan `DB_*` di `.env` lokal diarahkan ke MySQL InfinityFree, lalu `php artisan migrate --force`; atau
   - Generate dump schema dengan `php artisan schema:dump`, lalu import `.sql`-nya lewat **phpMyAdmin** di panel InfinityFree.
3. **Penting:** repo ini **tidak memiliki migrasi tabel `sessions`** (hanya `users`, `cache`, `jobs`). Jika tetap memakai `SESSION_DRIVER=database`, jalankan `php artisan session:table` lalu `php artisan migrate --force` agar tabel `sessions` dibuat. Lebih aman untuk awal deploy: pakai `SESSION_DRIVER=file` seperti di `.env.production.example`.

Versi runtime di error (`PHP 8.4.29`, `Laravel 12.76.0`) sudah memenuhi syarat `composer.json` (`php: ^8.2`), jadi bukan masalah versi PHP.

## Jika masih error (cek cepat)

- **CloudLinux Test Page / Apache welcome page:** cek posisi file di `htdocs/`, keberadaan `.htaccess` root, dan isi `public/index.php` (lihat bagian khusus di atas).
- **HTTP/HTTPS empty reply / connection closed:** cek versi PHP, ekstensi PHP, error fatal, dan kelengkapan `vendor/`.
- **Error 500 setelah response mulai muncul:** cek `storage/logs/laravel.log` (jika bisa ditulis), permission folder, dan konfigurasi `.env`.
- **Error DB:** cek host/database/user/password dari panel InfinityFree; pastikan DB sudah dibuat.
- **Halaman `/buku` error:** ada bug aplikasi terpisah (lihat log lokal lama), perbaiki kode/view setelah deploy stabil.
