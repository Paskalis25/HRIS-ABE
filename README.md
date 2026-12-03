# AI HRIS (AI Integrated Human Resource Information System)

Aplikasi Human Resource Information System untuk mengelola rekrutmen, onboarding, administrasi karyawan, dan layanan HR. Agent membantu menyiapkan tindakan dan menjawab pertanyaan berdasarkan dokumen kebijakan. Alur seperti persetujuan shortlist dan penawaran tetap melibatkan pengguna dengan wewenang yang sesuai.

## Modul

| Modul | Alur yang tersedia |
| --- | --- |
| Data HR | Karyawan, departemen, jabatan, deteksi selisih data, dan persetujuan perubahan data |
| Rekrutmen dan onboarding | Permintaan lowongan, kandidat, tahapan lamaran, persetujuan shortlist, tugas onboarding, dokumen, dan persetujuan penawaran |
| Benefit, cuti, dan payroll | Kebijakan benefit, pengajuan dan persetujuan cuti, periode payroll, dan akses slip gaji |
| Helpdesk HR | Tanya jawab berbasis dokumen kebijakan, riwayat percakapan, tiket, dan eskalasi |
| Learning dan performance | Rekomendasi kursus berdasarkan kesenjangan skill, pelacakan progres, target, umpan balik, dan persetujuan review |
| Kasus sensitif dan administrasi | Penugasan kasus, kontrol akses berbasis peran, audit log, pemantauan antrean, dan integrasi Teams/Slack |

**Stack** · Laravel 13, Blade, Tailwind CSS, Alpine.js, Vite, dan Spatie Laravel Permission.

## Menjalankan secara lokal

Siapkan PHP **8.4.1+** sesuai versi dependensi di `composer.lock`, Composer 2, Node.js **22.12+**, dan npm. Aktifkan `pdo_sqlite` untuk SQLite lokal dan pengujian, atau `pdo_mysql` untuk MySQL. Composer juga memerlukan ekstensi ZIP atau alat ekstraksi seperti 7-Zip.

Jika PowerShell masih memakai PHP 8.3, pilih PHP yang lebih baru di Laragon, buka ulang terminal, lalu cek `php -v` dan `node -v`. Pada instalasi Laragon dengan PHP 8.5.11 di lokasi berikut, kamu juga bisa mengubah PATH untuk satu sesi PowerShell.

```powershell
$env:Path = 'C:\laragon\bin\php\php-8.5.11-Win32-vs17-x64;' + $env:Path
php -v
composer check-platform-reqs --lock
```

Jika Composer melaporkan ZIP belum tersedia, cek `php --ini`, aktifkan `extension=zip` di `php.ini` yang aktif, lalu cek dengan `php --ri zip`.

### 1. Siapkan konfigurasi

Bila `.env` belum tersedia, salin `.env.example` dari direktori proyek.

**Windows (PowerShell)**

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

**macOS/Linux**

```bash
test -e .env || cp .env.example .env
```

Untuk demo lokal tanpa server database, set `DB_CONNECTION=sqlite` dan hapus baris `DB_DATABASE` agar Laravel menggunakan `database/database.sqlite`. Buat file database jika belum ada.

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Untuk MySQL, buat database `abe-hris` di server lokal, lalu sesuaikan koneksinya di `.env`.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=abe-hris
DB_USERNAME=root
DB_PASSWORD=
```

Gunakan `APP_URL=http://127.0.0.1:8001` dan `MAIL_MAILER=log` untuk setup lokal. Email pengujian ditulis ke log Laravel. Simpan `.env` di luar Git.

### 2. Pasang dependensi dan isi database demo

```bash
composer install
npm ci
```

Jika `APP_KEY` masih kosong, jalankan `php artisan key:generate` sekali. Setelah koneksi database siap, jalankan migrasi dan seeder pada database lokal yang ditujukan untuk demo.

```bash
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8001
```

Buka [halaman login](http://127.0.0.1:8001/login). Untuk mengompilasi ulang aset saat mengedit frontend, jalankan `npm run dev` di terminal kedua. Di PowerShell, gunakan `npm.cmd` jika kebijakan eksekusi memblokir `npm.ps1`.

Jalankan `php artisan queue:work --tries=3` di terminal terpisah untuk memproses pekerjaan latar belakang seperti agent run dan notifikasi.

### Akun demo

Semua akun di bawah menggunakan kata sandi `password` dari seeder dan hanya untuk lingkungan demo lokal.

| Peran | Email |
| --- | --- |
| Super Admin | `admin@example.com` |
| HR Admin | `hr@example.com` |
| Recruiter | `recruiter@example.com` |
| Hiring Manager | `hiring@example.com` |
| Payroll Officer | `payroll@example.com` |
| Manager | `manager@example.com` |
| Employee | `employee@example.com` |
| Learning Coordinator | `learning@example.com` |
| Case Handler | `case@example.com` |

## AI dan integrasi

- Untuk demo lokal, `LLM_PROVIDER=null` menjalankan alur bawaan tanpa koneksi ke model eksternal.
- Untuk menghubungkan model eksternal, set `LLM_PROVIDER=http`, lalu isi `LLM_ENDPOINT`, `LLM_MODEL`, dan `LLM_API_KEY` sesuai provider.
- Slack dan Teams dapat dikonfigurasi dari menu **Integrasi** oleh pengguna dengan izin yang sesuai. Isi `SLACK_SIGNING_SECRET` atau `TEAMS_SIGNING_SECRET` untuk webhook masuk. Untuk notifikasi keluar, koneksi aktif memakai bot token Slack atau URL webhook Teams.

## Pengujian

```bash
npm run build
php artisan test
```

Suite pengujian memakai SQLite in-memory melalui `phpunit.xml`. Endpoint `/up` dapat dipakai untuk memeriksa apakah aplikasi berhasil berjalan.

## Deployment VPS

Gunakan MySQL dan `.env` khusus produksi dengan `APP_ENV=production`, `APP_DEBUG=false`, URL HTTPS, dan kredensial layanan produksi. Arahkan document root Nginx ke `public/`, build aset dengan `npm ci` dan `npm run build`, lalu jalankan `php artisan migrate --force` dan `php artisan db:seed --class=RolePermissionSeeder --force`. Jalankan queue worker dan scheduler sebagai proses yang diawasi. Gunakan seeder akun demo hanya pada database lokal.

Panduan operasional untuk Nginx, Supervisor, backup, dan verifikasi sebelum rilis ada di [Production Readiness](docs/production_readiness.md). Rancangan fitur ada di [dokumen proyek](docs/plan.md).
