# Plan Implementasi — AI-Powered HRIS

Dokumen ini adalah rencana implementasi proyek berdasarkan framework Laravel 13 (skeleton yang ada di repo) dan standar pada `docs/project_standard.md` (Section 15 + Core Framework). Plan ini bersifat living document: perbarui status task seiring progres.

## 1. Ringkasan Proyek

- **Nama produk (sementara):** AI-Powered HRIS.
- **Tujuan:** Sistem HRIS untuk mengelola siklus kerja karyawan dan proses HR dengan bantuan agentic AI (assistive → action terbatas dengan approval manusia).
- **Framework:** Laravel 13, PHP ^8.3.
- **Database produksi:** MySQL 8.0+ (`DB_CONNECTION=mysql`).
- **Frontend:** Blade + Tailwind CSS v4 + Vite (responsif desktop/mobile).
- **Tipe proyek:** `single` (satu organisasi, tanpa tenant).
- **Monetisasi:** `free` / internal (tanpa billing/subscription).
- **Hosting target:** BELUM DIPUTUSKAN (rekomendasi VPS; shared hosting hanya jika memenuhi queue/scheduler/webhook).
- **Bahasa aplikasi:** `id` default, `en` fallback.
- **Zona waktu:** `Asia/Jakarta` (penyimpanan UTC).

### 1.1 Prinsip Implementasi

1. Ikuti konvensi Laravel dan standar Aliria (Core Framework Section 0–14).
2. AI hanya bertindak melalui service aplikasi tervalidasi; tidak ada akses SQL bebas.
3. Tindakan berdampak tinggi memerlukan approval manusia.
4. Semua perubahan data penting memiliki audit trail.
5. Permission per modul/tindakan, bukan hanya nama role.
6. Modul sensitif (payroll, kasus sensitif) dibangun dengan kontrol akses ketat dan audit.

## 2. Stack Teknologi & Konvensi

### 2.1 Backend

- Laravel 13, PHP ^8.3 (runtime 8.4 tersedia).
- Eloquent ORM, Form Request, Policy, Resource, Job, Event/Listener, Notification, Console Command.
- Queue: database driver; scheduler via cron/Supervisor.
- Cache/session: file atau database (Redis opsional).
- Mail: Laravel Mail (SMTP).
- Storage: local/private disk + Spatie Media Library untuk dokumen.

### 2.2 Frontend

- Blade templates di `resources/views`.
- Tailwind CSS v4 via `@tailwindcss/vite`.
- Vite untuk bundling (`npm run dev`, `npm run build`).
- JavaScript minimal (Alpine.js opsional jika dibutuhkan; belum diputuskan).

### 2.3 Paket yang Perlu Ditambahkan (rekomendasi)

| Kebutuhan | Paket | Catatan |
|---|---|---|
| Role/Permission | `spatie/laravel-permission` | Permission per modul/tindakan |
| Media/Dokumen | `spatie/laravel-medialibrary` | Metadata + file privat |
| Auth scaffolding | `laravel/breeze` (Blade) | Login, register, reset password, verifikasi email |
| HTTP client LLM | Guzzle (sudah ada) | Abstraksi provider |
| Teams/Slack | Guzzle + SDK resmi | Connector adapter |
| UUID | bawaan Laravel | Untuk primary key tertentu (opsional) |

> Keputusan final paket wajib dikonfirmasi sebelum implementasi; jangan menambah tanpa review.

### 2.4 Konvensi Kode

- PSR-4 autoload: `App\` → `app/`.
- Penamaan: controller singular + `Controller`, model singular, migration snake_case jamak, view kebab-case.
- Service layer di `app/Services`, action di `app/Actions`, DTO di `app/Data` (opsional).
- Validasi via Form Request di `app/Http/Requests`.
- Otorisasi via Policy di `app/Policies`.
- Job di `app/Jobs`, Event/Listener di `app/Events` & `app/Listeners`.
- Notifikasi di `app/Notifications`.
- Panduan pengguna di `resources/guides/{id,en}/` dan daftar di `config/guides.php`.
- Pint untuk format (`vendor/bin/pint`).
- Tes: PHPUnit (sudah ada) di `tests/Feature` dan `tests/Unit`.

### 2.5 Struktur Folder Target

```
app/
  Actions/
  Console/Commands/
  Events/
  Http/
    Controllers/
    Middleware/
    Requests/
  Jobs/
  Listeners/
  Models/
  Notifications/
  Policies/
  Providers/
  Services/
    AI/
    Integrations/
    HR/
  Support/
config/
database/
  factories/
  migrations/
  seeders/
resources/
  guides/id/
  guides/en/
  views/
routes/
  web.php
  api.php (jika diperlukan untuk webhook)
  console.php
tests/
```

## 3. Arsitektur Aplikasi

### 3.1 Lapisan

1. **Presentation:** Blade views + controllers (tipis).
2. **Application/Service:** business logic di Service/Action.
3. **Domain:** Models + Policies + Rules.
4. **Infrastructure:** Queue, Mail, Storage, Integrations, LLM.
5. **Cross-cutting:** Auth, Permission, Audit, Logging, Validation.

### 3.2 Modul Bisnis (8 domain)

A. Candidate Sourcing & Screening  
B. Employee Onboarding  
C. Benefits, Leave & Payroll  
D. Always-on HR Helpdesk  
E. Personalised Learning  
F. Performance Reviews & Goals  
G. HR Data Management  
H. Sensitive Employee Issues  

Cross-cutting: Identitas & Organisasi, Agentic AI, Integrasi, Audit/Observability, Dashboard & Navigasi, Panduan Pengguna.

### 3.3 Agentic AI Layer

Komponen konseptual (lihat 15.4):
- Agent Orchestrator
- Domain Agents
- Tool/Action Registry
- Knowledge Retrieval
- Approval Workflow
- Execution Queue
- Audit & Observability
- Human Handoff

Agent hanya memanggil tool terdaftar; setiap tool memiliki schema input, validasi, permission, batas data, hasil terstruktur, dan idempotency key.

## 4. Fase Implementasi

Urutan mengikuti rekomendasi Section 15.12. Setiap fase memiliki deliverable dan kriteria selesai.

### Fase 0 — Fondasi Proyek & Tooling

**Tujuan:** menyiapkan kerangka aplikasi, konfigurasi, dan konvensi.

Task:
- [ ] Konfigurasi `.env` (APP_NAME, APP_URL, DB_CONNECTION=mysql, DB_*, QUEUE_CONNECTION=database, MAIL_*, APP_LOCALE=id, APP_FALLBACK_LOCALE=en, APP_TIMEZONE=Asia/Jakarta).
- [ ] Generate APP_KEY (`php artisan key:generate`) jika belum.
- [ ] Install & konfigurasi Laravel Breeze (Blade) untuk auth.
- [ ] Install & konfigurasi Spatie Permission + seed role/permission awal.
- [ ] Install & konfigurasi Spatie Media Library (disk privat untuk dokumen).
- [ ] Buat tabel audit_logs + service AuditLogger.
- [ ] Buat middleware/kebijakan keamanan (CSRF, secure headers, rate limit).
- [ ] Setup queue worker (database) + Supervisor config (untuk VPS) / documented.
- [ ] Setup scheduler (cron) untuk job periodik.
- [ ] Buat struktur folder target + base classes (BaseModel dengan SoftDeletes opsional).
- [ ] Konfigurasi storage link & disk privat.
- [ ] Setup Pint & PHPUnit (sudah ada), tambah script `test`.

Deliverable: aplikasi bisa login/logout, role/permission berfungsi, audit log dasar, queue berjalan.

### Fase 1 — Identitas, Organisasi & Employee Master Data

**Tujuan:** fondasi data HR.

Migrasi & model:
- `departments`
- `positions`
- `employees` (relasi ke `users` jika akun aplikasi ada)
- `employment_records`
- `employee_documents` (via Media Library)

Task:
- [ ] Buat migrasi, model, factory, seeder.
- [ ] Buat Form Request (store/update) + Policy.
- [ ] Buat controller + routes (resource) + blade views (index/show/create/edit).
- [ ] Validasi kelengkapan & konsistensi data (service).
- [ ] Riwayat perubahan (employment_records) + audit.
- [ ] Upload dokumen privat + download route terotorisasi.
- [ ] Org chart view (struktur organisasi).
- [ ] Tests: CRUD, authorization, upload/download.

Deliverable: HR dapat mengelola karyawan, departemen, jabatan, dokumen.

### Fase 2 — User & Role Management (Superadmin)

Task:
- [ ] CRUD user (invite/create, deactivate, reset password).
- [ ] Assign role & permission (superadmin only).
- [ ] Impersonation? (Tidak untuk `single`; skip kecuali diputuskan).
- [ ] Audit perubahan role/permission.
- [ ] Halaman pengaturan platform (LLM, integrasi, agent policy) — placeholder.

Deliverable: superadmin mengelola akun, role, permission.

### Fase 3 — Modul Operasional Dasar

#### 3.1 Recruitment (A)
Migrasi: `job_requisitions`, `job_postings`, `candidates`, `candidate_applications`, `candidate_documents`, `candidate_screenings`, `candidate_shortlists`, `interviews`.

Task:
- [ ] CRUD job requisition + approval flow (manager/HR).
- [ ] Job posting (publish/internal).
- [ ] Profil kandidat & lamaran.
- [ ] Tahapan seleksi (kanban/list).
- [ ] Screening form + skor + alasan + sumber bukti + versi kriteria.
- [ ] Shortlist + approval recruiter (gate).
- [ ] Interview scheduling + hasil.
- [ ] Agent assistive: ringkasan kandidat, matching kualifikasi (read-only rekomendasi).
- [ ] Tests: authorization, shortlist gate, no auto-reject.

#### 3.2 Onboarding (B)
Migrasi: `onboarding_cases`, `onboarding_tasks`, `onboarding_documents`, `offer_approvals`.

Task:
- [ ] Checklist onboarding per posisi/departemen.
- [ ] Offer letter/contract dari template + approval sebelum kirim.
- [ ] Pengumpulan dokumen + status kelengkapan.
- [ ] Penjadwalan & pengingat (jobs).
- [ ] Dashboard kesiapan hari pertama.
- [ ] Idempotency untuk pengiriman dokumen/notifikasi.
- [ ] Tests: no send before approval, retry no duplicate.

#### 3.3 Leave & Benefits (C)
Migrasi: `benefit_policies`, `leave_types`, `leave_balances`, `leave_requests`, `leave_approvals`.

Task:
- [ ] Informasi benefit & kebijakan.
- [ ] Pengajuan cuti, pembatalan, persetujuan, saldo, riwayat.
- [ ] Matriks approver cuti.
- [ ] Agent: cek aturan, estimasi saldo, buat tiket.
- [ ] Tests: akses data sendiri, approver benar.

#### 3.4 Payroll (C) — Read-only awal
Migrasi: `payroll_periods`, `payroll_records`, `payroll_adjustments`, `payslip_documents`.

Task:
- [ ] Import/view payroll period & record (read-only untuk employee).
- [ ] Slip gaji privat + download terotorisasi.
- [ ] Alur koreksi payroll → tiket (tanpa eksekusi AI).
- [ ] Agent: jawab pertanyaan berdasarkan data resmi; tidak mengarang angka.
- [ ] Tests: akses slip sendiri, no leak di log.

Deliverable Fase 3: recruitment, onboarding, leave, benefits, payroll read-only berjalan.

### Fase 4 — HR Helpdesk & Knowledge Base (D)

Migrasi: `hr_knowledge_documents`, `hr_knowledge_chunks`, `helpdesk_conversations`, `helpdesk_messages`, `helpdesk_tickets`, `helpdesk_escalations`, `external_channel_accounts`.

Task:
- [ ] CRUD artikel kebijakan/FAQ/SOP dengan versi & status berlaku.
- [ ] Klasifikasi akses dokumen (public/internal/confidential/highly_sensitive).
- [ ] Retrieval (chunking + search) dengan filter hak akses.
- [ ] Chat assistant web (jawaban + referensi sumber).
- [ ] Pembuatan tiket & eskalasi.
- [ ] Integrasi Teams/Slack (opsional, bertahap): webhook verify, event handling, bot reply.
- [ ] Tests: no leak dokumen terbatas, eskalasi jika tidak ada sumber.

Deliverable: helpdesk 24/7 web + (opsional) Teams/Slack.

### Fase 5 — Agentic AI Assistive (4 dari standard)

Task:
- [ ] Tabel: `agent_runs`, `agent_steps`, `agent_tool_calls`, `agent_approvals`, `agent_knowledge_sources`, `integration_connections`.
- [ ] Agent Orchestrator service: validasi identitas/permission, pilih tool, batas langkah/durasi/token, status.
- [ ] Tool/Action Registry dengan schema + validasi + permission + idempotency.
- [ ] Approval Workflow (status `waiting_approval`).
- [ ] Human Handoff.
- [ ] LLM abstraction (provider configurable via settings global; API key terenkripsi).
- [ ] Prompt injection protection (treat external input untrusted).
- [ ] Retensi prompt/output mentah sesuai kebijakan privasi.
- [ ] Mulai mode assistive (ringkasan/rekomendasi) sebelum action otomatis.

Deliverable: agent dapat meringkas/merekomendasikan dengan approval gate; audit lengkap.

### Fase 6 — Learning & Performance (E, F)

Migrasi: `skills`, `employee_skills`, `skill_assessments`, `learning_courses`, `learning_recommendations`, `learning_assignments`, `learning_progress`, `performance_cycles`, `performance_goals`, `performance_feedback`, `performance_reviews`, `performance_review_approvals`.

Task:
- [ ] Skill matrix & assessment.
- [ ] Katalog kursus + rekomendasi berbasis skill gap (dengan alasan).
- [ ] Rencana belajar + progres + tenggat.
- [ ] Performance cycle, goals/OKR/KPI.
- [ ] Pengumpulan self/peer/manager feedback.
- [ ] Draft review (editable) + approval manajer sebelum resmi.
- [ ] Tests: akses data, draft tidak jadi resmi tanpa approval.

Deliverable: learning & performance review berjalan.

### Fase 7 — HR Data Management & Sensitive Issues (G, H)

Migrasi: `sensitive_cases`, `sensitive_case_assignments`, `sensitive_case_notes`, `sensitive_case_events`.

Task:
- [ ] Validasi & deteksi duplikasi/field kosong/konflik antar sistem.
- [ ] Discrepancy marking (tidak timpa diam-diam).
- [ ] Perubahan data kritis dengan approval.
- [ ] Kanal pelaporan privat sensitif.
- [ ] Klasifikasi & routing ke case handler.
- [ ] Pembatasan akses berbasis penugasan + audit akses.
- [ ] Eskalasi jika menyangkut atasan langsung/HR.
- [ ] Jangan masukkan isi kasus sensitif ke prompt eksternal tanpa dasar/persetujuan.
- [ ] Tests: akses langsung URL/API diblokir, audit event.

Deliverable: HR data management + sensitive issues dengan kontrol ketat.

### Fase 8 — Integrasi Eksternal (bertahap)

Task:
- [ ] Email (Laravel Mail) untuk undangan, notifikasi, onboarding, eskalasi.
- [ ] Teams bot/webhook (opsional).
- [ ] Slack app (opsional).
- [ ] Connector HR/payroll/identity (setelah sistem sumber & mapping disepakati).
- [ ] E-signature & job board (fase berikutnya, belum diputuskan).
- [ ] Token enkripsi, mask UI, test connection, scope minimum, rotasi/revocation, usage log.
- [ ] Webhook signature verify, rate limit, anti-replay.

### Fase 9 — Hardening & Production Readiness

Task:
- [ ] Uji beban & performa (queue, retrieval).
- [ ] Security review (OWASP, file upload, secure headers).
- [ ] Privacy/legal review (kebijakan privasi, retensi, koreksi data, ekspor).
- [ ] Backup & restore drill.
- [ ] Monitoring & alerting (log, queue, error).
- [ ] Dokumentasi deployment (VPS: Nginx, PHP-FPM, Supervisor, TLS, cron).
- [ ] Panduan pengguna lengkap (resources/guides).
- [ ] UAT dengan stakeholder HR.

### Fase 10 - Go-Live Readiness & Integrasi Nyata

Tambahan setelah Fase 9. Prasyarat: decision gate pada Bab 11 diselesaikan pemilik project.

Task:
- [x] `.env.example` diselaraskan: `APP_LOCALE=id`, `DB_CONNECTION=mysql`, `DB_DATABASE=abe-hris`, `MAIL_MAILER=smtp`, secret LLM/Teams/Slack, retensi, dan `MYSQLDUMP_PATH`.
- [x] `config/llm.php` dengan API key dari environment; provider dipilih lewat `LLM_PROVIDER` (`null` untuk dev/test, `http` untuk produksi).
- [x] `HttpLlmProvider` OpenAI-compatible (Guzzle, timeout, retry, token/cost tracking, masking log).
- [x] Migrasi `agent_runs`: `provider`, `prompt_tokens`, `completion_tokens`, `cost_estimate`.
- [x] Planner LLM divalidasi terhadap `AgentToolRegistry`; tool di luar registry dan eskalasi permission ditolak.
- [x] Outbound Teams/Slack: `ChannelNotifier`, `TeamsNotifier`, `SlackNotifier`, `SendChannelNotification` dengan idempotency/retry/audit.
- [x] Tabel `failed_jobs`, halaman monitoring, `app:monitor-alerts`, `queue:prune-failed`, alert superadmin.
- [x] `app:prune-data` dan `app:export-employee-data` dengan pencatatan audit.
- [x] `app:benchmark` dan UAT matrix test per role.
- [x] `docs/production_readiness.md` diperbarui dengan langkah go-live.

Kriteria selesai: provider dapat diganti hanya lewat konfigurasi, secret tidak masuk log/repo, webhook outbound/inbound terverifikasi di staging, health/backup/alert/retensi aktif via scheduler, seluruh test dan Pint lulus, UAT ditandatangani pemilik project.

## 5. Skema Data (Ringkasan)

Lihat Section 15.5 untuk daftar tabel. Prinsip:
- Semua tabel bisnis: FK, index, timestamps, soft delete bila sesuai.
- Tanpa `tenant_id` (single).
- Data sensitif (payroll, rekening, kasus) dienkripsi/masked; tidak masuk log biasa.
- Dokumen via Media Library, disk privat, download route terotorisasi.
- Master system ditentukan per kelompok data (employee identity, payroll, leave, org structure).

## 6. Role & Permission

Role aplikasi (lihat 15.3): `superadmin`, `hr_admin`, `recruiter`, `hiring_manager`, `payroll_officer`, `manager`, `employee`, `learning_coordinator`, `case_handler`.

Permission per modul/tindakan (contoh di 15.3). Permission platform (`users.manage`, `settings.manage`) khusus superadmin.

Agent tidak boleh meningkatkan permission pemanggil.

## 7. Keamanan & Privasi

- Klasifikasi data: `public`, `internal`, `confidential`, `highly_sensitive`.
- Least privilege; akses berdasarkan role, hubungan atasan-bawahan, penugasan kasus, kebutuhan kerja.
- Slip gaji hanya owner + payroll officer berwenang.
- Kasus sensitif: hanya pelapor (sesuai kebijakan) + case handler ditugaskan; superadmin tidak otomatis.
- Enkripsi kredensial connector & API key; pertimbangkan enkripsi field payroll/identitas.
- File dokumen tidak pakai URL publik yang dapat ditebak.
- Masking di log, exception, prompt, telemetry, ekspor, notifikasi.
- Audit akses/perubahan sensitif.
- Rate limiting, CSRF, validasi input, output encoding, secure headers, session security, proteksi upload.
- Hasil AI bukan satu-satunya dasar keputusan signifikan.

## 8. Testing

Selain tes standar Laravel:
- Feature/Unit/Integration/Authorization test per modul (lihat 15.11).
- Agent: tool registry, permission escalation, prompt injection, timeout/provider down/invalid output, queue restart, idempotency, approval gate bypass.
- Privacy: no leak data payroll/kasus ke pengguna tidak berhak; no leak di log.

Target: coverage memadai untuk modul kritis; CI menjalankan `php artisan test`.

## 9. Deployment & Operasional

- VPS (rekomendasi): Nginx, PHP-FPM, MySQL 8, Supervisor (queue worker daemon), cron (scheduler), TLS.
- Queue: `QUEUE_RUNNER=daemon` dengan Supervisor; job agentic dapat dilanjutkan setelah restart.
- Backup database & storage; drill restore.
- Monitoring: log aplikasi, queue, error tracking.
- Environment variables untuk secret; jangan commit `.env`.

## 10. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Provider LLM down/timeout | Status failed/waiting + jalur manual; retry policy; timeout |
| Prompt injection | Input eksternal tidak tepercaya; validasi; tool registry |
| Kebocoran data sensitif | Least privilege, masking, audit, disk privat |
| Duplikasi notifikasi (retry) | Idempotency key |
| Scope creep (modul banyak) | Fase bertahap; prioritaskan fondasi + operasional dasar |
| Keputusan belum final (hosting, LLM, integrasi) | Tandai BELUM DIPUTUSKAN; jangan mengarang |

## 11. Keputusan Terbuka (BELUM DIPUTUSKAN)

Lihat Section 15.12. Ringkas:
- Nama produk & organisasi penyelenggara.
- single vs multi_tenant; free vs monetisasi.
- Hosting target & domain; versi MySQL final & spesifikasi server.
- Provider/model LLM, cloud/local, endpoint, anggaran, kebijakan pemrosesan data.
- Sistem HR/payroll/identity sumber data.
- Kebijakan approval per tindakan.
- Struktur departemen, jabatan, matriks role & approver.
- Kanal Teams/Slack & administrator integrasi.
- Kebijakan retensi data.
- Legal entity, kontak dukungan, privasi, ToS, review legal.
- E-signature, job board, absensi, reimbursement/expense di fase berikutnya?

## 12. Milestone Ringkas

1. M0: Fondasi (Fase 0–2) — auth, role/permission, employee master data, audit.
2. M1: Operasional dasar (Fase 3) — recruitment, onboarding, leave, payroll read-only.
3. M2: Helpdesk (Fase 4).
4. M3: Agentic AI assistive (Fase 5).
5. M4: Learning & Performance (Fase 6).
6. M5: HR Data & Sensitive Issues (Fase 7).
7. M6: Integrasi (Fase 8).
8. M7: Hardening & Production (Fase 9).
9. M8: Go-Live Readiness & Integrasi Nyata (Fase 10).

## 13. Definition of Done (per task)

- Kode mengikuti konvensi & lolos Pint.
- Migrasi berjalan (`php artisan migrate`).
- Tests relevan lulus (`php artisan test`).
- Authorization test untuk akses data.
- Audit event untuk aksi sensitif.
- Dokumentasi/panduan diperbarui bila perlu.
- Tidak ada secret di repo.
- Review code (manual) selesai.

---

Catatan: Plan ini mengikuti asumsi awal `single` + `free` + VPS (rekomendasi). Jika keputusan berubah (mis. multi-tenant/monetisasi), skema dan plan harus disesuaikan sebelum implementasi terkait.
