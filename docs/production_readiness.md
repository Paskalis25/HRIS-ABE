# Production Readiness — AI-Powered HRIS

Dokumen ini adalah checklist operasional sebelum rilis produksi. Status tiap item wajib diverifikasi oleh pemilik project.

## 1. Keputusan yang harus final

- Nama produk, organisasi, legal entity, alamat, dan kontak dukungan.
- `project_type = single` atau `multi_tenant`; `monetization_model = free` atau berbayar.
- Hosting: VPS direkomendasikan. Domain dan TLS final.
- Versi MySQL final dan spesifikasi server.
- Provider LLM, endpoint, anggaran, dan kebijakan pemrosesan data. Saat ini `LlmProvider` adalah `NullLlmProvider` (mode assistive deterministik).
- Sistem HR/payroll/identity yang menjadi master data.
- Matriks approver: shortlist, offer, cuti, payroll, perubahan data, performance review.
- Retensi data kandidat, karyawan, tiket, prompt/agent run, audit, dan kasus sensitif.

## 2. Konfigurasi produksi

- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`, `DB_CONNECTION=mysql`, `DB_DATABASE=abe-hris`.
- `SESSION_DRIVER=database` atau redis yang tersedia; `QUEUE_CONNECTION=database`.
- `MAIL_MAILER=smtp` dengan kredensial resmi; jangan gunakan `log` di produksi.
- `TEAMS_SIGNING_SECRET` dan `SLACK_SIGNING_SECRET` diisi jika webhook diaktifkan.
- `MYSQLDUMP_PATH` diset ke path `mysqldump` bila berbeda dari PATH.
- Pastikan `APP_KEY` hanya dihasilkan sekali dan tidak berubah.
- Jalankan `php artisan config:cache && php artisan route:cache && php artisan view:cache`.

## 3. VPS / Nginx / PHP-FPM / Supervisor

- Nginx root mengarah ke `public`, dengan `try_files $uri $uri/ /index.php?$query_string`.
- PHP-FPM 8.3+, `opcache.enable=1`, `memory_limit` sesuai beban.
- Supervisor menjalankan:
  - `php artisan queue:work --tries=3 --timeout=120`
  - `php artisan schedule:work`
- Cron fallback: `* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1`.
- TLS via Let's Encrypt, redirect HTTP → HTTPS.
- Firewall hanya membuka 80/443 dan port SSH yang dibatasi.

## 4. Keamanan

- Middleware `SecureHeaders` aktif: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS saat HTTPS.
- Webhook Teams/Slack: verifikasi HMAC, toleransi timestamp 5 menit, anti-replay via cache, rate limit `throttle:60,1`.
- Role/permission di-seed ulang setelah deploy: `php artisan db:seed --class=RolePermissionSeeder`.
- Audit log wajib untuk login, perubahan role, perubahan data kritis, akses kasus sensitif, agent run, dan approval.
- Kredensial integrasi dienkripsi, ditampilkan masked, dapat diputar/dicabut.
- Uji OWASP dasar: SQL injection, XSS, CSRF, IDOR, file upload, rate limiting, session fixation.
- Pastikan tidak ada secret di repo atau log.

## 5. Privasi dan kepatuhan

- Klasifikasi data: `public`, `internal`, `confidential`, `highly_sensitive`.
- Slip gaji hanya owner + payroll officer.
- Kasus sensitif hanya pelapor (status) + petugas ditugaskan (detail); akses dicatat.
- Agent tidak mengirim data sensitif ke provider eksternal tanpa dasar dan persetujuan.
- Review kebijakan privasi, ketenagakerjaan, dan perlindungan data pribadi oleh pihak kompeten.

## 6. Backup & restore drill

- Jalankan `php artisan app:backup-application` harian via scheduler.
- Backup disimpan di `storage/app/backups` dengan retensi 7 hari.
- Lakukan drill restore minimal 1 kali sebelum rilis:
  1. Buat backup baru.
  2. Restore ke database/staging terpisah.
  3. Jalankan `php artisan migrate:status` dan `php artisan test` di staging.
  4. Verifikasi jumlah user, employee, dan kasus sensitif sesuai sumber.
- Simpan backup off-server (S3/objek storage) untuk perlindungan ransomware.

## 7. Monitoring

- `php artisan app:system-health-check` harian pukul 07:00.
- Endpoint health Laravel: `/up`.
- Monitoring log aplikasi, queue gagal, disk storage, dan sertifikat TLS.
- Alert khi queue failed > 0, disk hampir penuh, atau health check gagal.

## 8. UAT checklist

- [ ] Login/logout, reset password, verifikasi email.
- [ ] Superadmin membuat user, role, integrasi, dan melihat audit log.
- [ ] HR mengelola karyawan, departemen, jabatan, dan dokumen.
- [ ] Recruitment: requisition → kandidat → application → shortlist approval.
- [ ] Onboarding: checklist, dokumen, approval offer, tidak bisa selesai sebelum lengkap.
- [ ] Cuti: pengajuan, approval, saldo berkurang, notifikasi email terkirim.
- [ ] Payroll: karyawan hanya melihat slip sendiri.
- [ ] Helpdesk: jawaban menyertakan sumber; tanpa sumber membuat tiket.
- [ ] Agent: tool di luar registry ditolak, prompt injection tidak mengubah permission, approval gate tidak bisa dilewati.
- [ ] Learning: rekomendasi memiliki alasan skill gap; progres tersimpan.
- [ ] Performance: draft tidak menjadi final sebelum approver menyetujui.
- [ ] Kasus sensitif: user tidak ditugaskan mendapat 403; setiap akses tercatat.
- [ ] Webhook dengan signature salah ditolak; replay ditolak.

## 9. Fase 10 — Go-Live Addendum

- Set `LLM_PROVIDER=http`, `LLM_ENDPOINT`, `LLM_MODEL`, `LLM_API_KEY`, `LLM_TIMEOUT`, `LLM_MAX_TOKENS`, dan biaya per 1k token. Tanpa endpoint/key aplikasi otomatis memakai `NullLlmProvider` (mode deterministik).
- Verifikasi planner LLM: tool suggestion harus lolos `AgentToolRegistry`; tool di luar registry ditolak. Uji dengan `php artisan test --filter=LlmPlannerSafetyTest`.
- Outbound notifikasi: aktifkan koneksi Teams/Slack berstatus `active`. `TeamsNotifier` memakai credentials/webhook, `SlackNotifier` memakai bot token; keduanya via `SendChannelNotification` dengan idempotency dan retry.
- Monitoring: `php artisan app:monitor-alerts` berjalan hourly, halaman `/monitoring` tersedia untuk superadmin, failed job dapat di-retry/dihapus.
- Retensi: `php artisan app:prune-data --dry-run` lalu jalankan tanpa dry-run setelah disetujui. Ekspor data: `php artisan app:export-employee-data --employee-id=1 --requester-id=1 --file=/path/export.json`.
- Benchmark: `php artisan app:benchmark --iterations=10`; catat baseline sebelum rilis.
- UAT matrix: `php artisan test --filter=UatRoleMatrixTest`.

## 10. Rilis

- Freeze fitur, jalankan `php artisan test`, `vendor/bin/pint --test`, `php artisan route:list`.
- Deploy via pipeline, jalankan migrasi, clear/reset cache, restart Supervisor.
- Smoke test produksi: `/up`, login, satu modul per role.
- Tim siap rollback: restore backup + redploy commit sebelumnya.
