# Audit Discovery Proyek IGATEHR

**Status:** Tahap 1 selesai (stack, registry route, pemetaan halaman, skema utama, dan alur awal). **Audit belum lengkap dan belum menjadi persetujuan untuk memulai UI/UX.** Inventaris variabel lokal penuh masih perlu dituntaskan per method, khususnya method laporan yang sangat panjang di `DataController` (2.813 baris) dan integrasi `ApiRequestController` (859 baris). Laporan ini sengaja mencatat batas verifikasi alih-alih menyatakan semua variabel telah terpetakan.

**Basis bukti:** repository aktual, migrasi, view, konfigurasi, dan output `php artisan route:list -v` (27 Nov 2026). Tidak membaca atau menyalin nilai rahasia `.env`. Tidak ada kode aplikasi yang diubah.

## 1. Ringkasan Eksekutif

IGATEHR adalah aplikasi Laravel monolitik berbasis Blade, dengan controller MVC, middleware role sederhana, MySQL sebagai database yang dikonfigurasi, dan proses sinkronisasi ke Talenta serta ESKA lewat command terjadwal. Tidak ditemukan Laravel API route file maupun Livewire component dalam `app`; route Livewire yang terlihat berasal dari package dan tidak membentuk halaman bisnis.

Route registry aktual berisi 39 route, terdiri dari 26 route aplikasi bisnis (termasuk route auth), 6 route package Debugbar, 5 route Livewire, route storage, dan satu route health `/up`. Route bisnis memakai Blade untuk halaman dan respons unduhan, serta beberapa endpoint POST yang mengembalikan koleksi/JSON atau halaman hasil. Daftar endpoint bisnis dan kategorinya ada di §5.

Temuan yang berdampak pada desain: halaman memakai layout Blade yang sama dengan menu berbeda per role; beberapa pilihan data dan akses dibatasi di controller berdasarkan role/jabatan. Evaluasi divisi memiliki interaksi AJAX (dependent PT/divisi/karyawan) dan hasil multi-karyawan. Form hasil absensi membawa nilai dan data chart sebagai hidden inputs untuk ekspor PDF. Pagination tidak tampak menjadi pola utama; halaman rekap merender koleksi hasil. Ada dua metode HTTP untuk URI dan nama route yang sama (`umut.rekap`), perlu perhatian saat menautkan redirect/form.

**Kesimpulan saat ini:** repository belum cukup dipahami untuk memulai perubahan UI/UX yang aman di semua modul. Audit route mapping level endpoint sudah dilakukan, namun route-variable audit menyeluruh, semua alur ekspor/rekap, job sinkronisasi, seluruh schema kolom, dan validasi runtime terhadap DB belum selesai.

## 2. Stack, dependency, dan tooling

| Area | Bukti aktual | Catatan penggunaan |
|---|---|---|
| Backend | PHP; Laravel `^12.0` (`composer.json`), `composer.lock` mengunci versi patch | Controller, middleware, model, console commands, Blade |
| Frontend | Blade + HTML/CSS/JavaScript; Laravel Vite | Tidak ada SPA framework yang tampak di source |
| Database | MySQL dikonfigurasi (`config/database.php`, `.env.example`); Compose image `mysql:8.0` | Engine runtime aktual belum dapat dibuktikan karena tidak membaca DB aktif |
| Styling | Bootstrap 5 dan Tailwind CSS 4 terpasang di npm; `resources/css/app.css`/view harus diperiksa per penggunaan | Bootstrap dipakai oleh halaman; Tailwind masuk via Vite config/CSS. Penggunaan tidak otomatis merata |
| Build | Vite, `laravel-vite-plugin`, `@tailwindcss/vite` | `vite.config.js` menjadi entrypoint bundling |
| Template | Blade | `resources/views`; layout utama `layout` |
| Auth | Laravel session auth, `Auth::attempt`, password broker/reset token, middleware `auth`, `guest` | Tidak ditemukan paket role/permission; `CheckRole` custom hanya mencocokkan string role |
| Backend package yang tampak relevan | `livewire/livewire`, `yajra/laravel-datatables-oracle`, `maatwebsite/excel`, `barryvdh/laravel-dompdf`, `guzzlehttp/guzzle`, `laravel/tinker` | Livewire hanya route package terdeteksi, tidak ada component aplikasi. Yajra provider terdaftar; lokasi pemakaian runtime perlu audit lanjutan. Excel dan DomPDF digunakan controller/export |
| Frontend dependencies terpasang | bootstrap, jquery, dayjs, flowbite, flowbite-datepicker, simple-datatables, xlsx/xlsx-js, jspdf, html2canvas, tableexport, file-saver, axios, lodash, rxjs, @popperjs/core, vite, tailwindcss | Pemakaian langsung harus dicocokkan per file. Sejumlah package berpotensi transitif/idle; belum menetapkan semua sebagai aktif |
| Infra | Dockerfile multi-stage Node 20, Composer, PHP 8.3-FPM Alpine; Compose memuat app, queue, MySQL 8, Redis; Nginx + Supervisor | Source infra ada di `Dockerfile`, `docker-compose.yml`, `docker/**` |
| CI/CD | Tidak ditemukan workflow `.github` pada enumerasi awal | Deployment pipeline belum terverifikasi |
| API testing | Instruksi repo menyatakan Postman CLI terpasang pada device | Tidak ditemukan koleksi/environment Postman dari file repo yang diperiksa |

Versi patch exact untuk semua dependency dapat diambil dari lockfile, tetapi belum diekstrak ke tabel penuh pada tahap ini. `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, dan `vite.config.js` adalah sumber otoritatif versi. Dependency yang sekadar ada di lockfile belum dianggap dipakai sampai ditemukan import/pemanggilan.

## 3. Arsitektur aplikasi

Pola yang terlihat adalah monolitik MVC: `routes/web.php` memanggil controller atau closure, middleware memeriksa sesi dan role, controller menjalankan query Eloquent/Query Builder dan perhitungan, lalu mengembalikan Blade, redirect, file unduhan, JSON, atau koleksi. Belum ditemukan service/repository yang menjadi lapisan utama; `UmutService` tersedia tetapi pemakaian route/controller belum disimpulkan. Tidak ada Livewire app component, policy, gate, atau FormRequest khusus yang ditemukan pada enumerasi `app`.

```text
Browser
  -> route web (web + guest, atau web + auth + check_role)
  -> AuthController / DashboardController / DataController
  -> Eloquent models atau DB query builder
  -> MySQL
  -> Blade view / redirect / PDF / XLSX / JSON-like collection

Scheduler (routes/console.php) -> artisan command -> ApiRequestController
  -> Talenta / ESKA -> transformasi -> DB transaction/upsert
```

### Backend dan akses

`CheckRole::handle(Request $request, Closure $next, ...$roles)` menguji `request->user()->role` dengan `in_array`, selainnya abort 403. Tidak ada pemeriksaan ownership record pada middleware tersebut. `DataController::getSelectAbsen` dan `getSelectDivisi` memiliki pembatasan tambahan berdasarkan role, jabatan, cabang, dan user ID. Login menolak akun selain status `Active`; penentuan role user berasal dari proses sinkronisasi karyawan (lihat `ApiRequestController::getAllEmployee`). Authorization UI/menu juga ada di `resources/views/layout.blade.php` dan perlu dibandingkan dengan semua endpoint.

### Frontend

Mayoritas halaman memakai `@extends('layout')`; halaman auth mandiri. `layout.blade.php` memasang navigasi, konten section `konten`, slot scripts/charts/alerts serta toast/session/error feedback. `layout2.blade.php` ada tetapi penggunaan halaman bisnis belum ditemukan. Interaksi menggunakan form POST klasik dan JavaScript/jQuery/fetch/Chart library per halaman; tidak ada state manager SPA. Modal edit UMUT dan request-dependent evaluasi muncul di Blade. Audit rinci resource per halaman masih berlangsung.

## 4. Database

Sumber skema adalah 13 migrasi aplikasi/framework. Tidak ditemukan deklarasi foreign key eksplisit di migrasi yang diperiksa; relasi logis memakai ID Talenta/nilai kolom. Detail semua tipe/nullable kolom per tabel belum ditranskripsikan lengkap, sehingga daftar ini merupakan inventaris fungsi dan kunci penting, bukan ERD final.

| Tabel | Peran/kolom utama | Kunci/index terlihat |
|---|---|---|
| users | akun, `user_talenta_id`, email, employee/job/org, approval_line, status, role | PK id; migration awal tidak mendefinisikan FK ke employees |
| employees | snapshot detail personal, employment, access role Talenta | PK id; user_id dipakai relasi logis; index tambahan perlu cek migration upsert |
| talenta_absens | data clock in/out Talenta dan foto/lokasi | `activity_id` unique; index user/tanggal/type dan NIK/tanggal |
| schedules | shift berdasarkan user/date | index `(user_id, shift_date)` |
| timeoffs | permohonan cuti Talenta, policy, status, tanggal | index user/date/status dan employee/date |
| cutilogs | histori saldo cuti | kolom awal berubah melalui migrasi restrukturisasi Jan 2026; schema final harus dirangkai dari seluruh migrasi |
| eska_absens | absensi eksternal ESKA | unique `(tgl,slsno,waktu)` |
| umuts | rekening nilai meal/transport pegawai | data per user; unique/index tambahan perlu verifikasi migrasi |
| branchs | referensi branch | PK id; branch_id/name |
| jobs | queue database standar Laravel | dipakai jika queue connection database, tapi Compose menetapkan Redis |
| job_batches | batch queue standar | ada jika migrasi jobs Laravel membuatnya (periksa migration sumber) |
| failed_jobs | kegagalan queue standar | tersedia via migrasi Laravel |
| cache, cache_locks | cache database standar | konfigurasi cache default dapat ditimpa env; Compose memilih Redis |
| sessions | sesi database standar | konfigurasi `.env.example` database; Compose Redis |
| password_reset_tokens | token reset password | email primary |

Model mencakup `User`, `Employee`, `TalentaAbsen`, `Schedule`, `Timeoff`, `Cutilog`, `EskaAbsen`, `Umut`; relasi Eloquent (`belongsTo/hasMany`) belum didefinisikan pada class yang dibaca. Pemanggilan query langsung memakai nilai ID lintas tabel.

## 5. Route registry aktual dan page mapping

Registry dibuat dari `php artisan route:list -v`, bukan hanya file route. Middleware standar `web` mencakup state/session/CSRF; route guest menampilkan `RedirectIfAuthenticated`; route terlindungi menambahkan `Authenticate` dan `CheckRole` sesuai daftar. Tidak ada parameter URI selain `{token}`, `{id}`, `{path}`, `{key}`, `{tags?}`, `{filename}`. Tidak ada query parameter eksplisit di signature route; nilai query/form dibaca dalam controller.

| # | Method URI â€” name | Action / klasifikasi hasil | Middleware & akses |
|---:|---|---|---|
| 1 | GET `/` â€” `login` | Closure â†’ `auth.login`, full page | web, guest |
| 2 | POST `/login` â€” unnamed | `AuthController@login`, backend action â†’ redirect | web, guest |
| 3 | GET `/forgot-password` â€” `password.request` | Closure â†’ `auth.forgot-password`, full page | web, guest |
| 4 | POST `/forgot-password` â€” `password.email` | `AuthController@sendResetLink`, action â†’ redirect/errors | web, guest |
| 5 | GET `/reset-password/{token}` â€” `password.reset` | `AuthController@tampilResetForm` â†’ `auth.reset-password` | web, guest; `{token}` |
| 6 | POST `/reset-password` â€” `password.update` | `AuthController@resetPassword`, action â†’ redirect/errors | web, guest |
| 7 | GET `/home` â€” `home` | `DashboardController@index` â†’ `home`, dashboard page | web, auth, role superadmin/admin/user |
| 8 | GET `/absensi` â€” `absensi.index` | `DataController@getSelectAbsen` â†’ `absensi.index`, form page | web, auth, same 3 roles |
| 9 | POST `/absensi/list` â€” `absensi.list` | `getAbsenPegawai` â†’ `absensi.list`, hasil/detail page dari POST | web, auth, same 3 roles |
| 10 | POST `/export-pdf` â€” `export.absen-pdf` | `exportAbsen` â†’ PDF stream; download, bukan halaman | web, auth, same 3 roles |
| 11 | POST `/export-absen-excel` â€” `export.absen-excel` | `exportAbsenExcel` â†’ XLSX download | web, auth, same 3 roles |
| 12 | GET `/evaluasi-divisi` â€” `absensi.evaluasi-divisi` | `getSelectDivisi` â†’ `absensi.evaluasi_divisi`, form page | web, auth, same 3 roles |
| 13 | POST `/evaluasi/divisi` â€” unnamed | `getDivisi`, endpoint dependent select; returns collection | web, auth, same 3 roles |
| 14 | POST `/evaluasi/karyawan` â€” unnamed | `getKaryawan`, endpoint dependent select; returns collection | web, auth, same 3 roles |
| 15 | POST `/evaluasi/hasil-divisi` â€” `absensi.hasil-div` | `getHasilDivisi` â†’ `absensi.hasil`, result page | web, auth, same 3 roles |
| 16 | GET `/logout` â€” unnamed | `AuthController@logout`, redirect action | web, auth, same 3 roles |
| 17 | GET `/karyawan` â€” `karyawan.index` | `showAllEmployee` â†’ `karyawan.index`, full page | web, auth, superadmin/admin |
| 18 | GET `/karyawan-performance` â€” `karyawan.karyawan-performance` | `getEmployeePerformance` â†’ `karyawan.list-performance` | web, auth, superadmin/admin |
| 19 | GET `/umut` â€” `umut.index` | Closure â†’ `umut.index`, full form page | web, auth, superadmin/admin |
| 20 | POST `/umut/rekap-umut` â€” `umut.rekap` | `hitungUmut` â†’ `umut.rekap-umut`, generated report page | web, auth, superadmin/admin |
| 21 | GET `/umut/rekap-umut` â€” `umut.rekap` | Same action/page and duplicate route name | web, auth, superadmin/admin |
| 22 | PUT `/umut/{id}` â€” `umut.update` | `updateUmut`, update action â†’ redirect; `{id}` | web, auth, superadmin/admin |
| 23 | GET `/export-umut` â€” `export.umut-excel` | `exportRekapUmut` â†’ XLSX download | web, auth, superadmin/admin |
| 24 | GET `/evaluasi` â€” `absensi.evaluasi` | `getSelectEmployee` â†’ `absensi.evaluasi`, form page | web, auth, superadmin/admin |
| 25 | GET `/absen-karyawan` â€” `absen.pilih-pt` | Closure â†’ `absensi.karyawan_pilih_pt`, form page | web, auth, superadmin/admin |
| 26 | POST `/absen-karyawan/rekap` â€” `absen.rekap-karyawan` | `getHasilAbsenKaryawan` â†’ `absensi.absen_karyawan_rekap` | web, auth, superadmin/admin |
| 27-32 | 6 route Debugbar: assets JS/CSS, DELETE cache, clockwork/{id}, open, queries/explain | Package diagnostics, no business page | Debugbar middleware/closure (registry); enabled state depends config/env |
| 33-37 | 5 route Livewire: JS, map, preview-file, POST update/upload-file | Package runtime actions; no app component found | upload throttled 60/min |
| 38 | GET `/storage/{path}` — `storage.local` | Framework public file response; `{path}` | middleware web |
| 39 | GET `/up` — health | Framework health endpoint from `bootstrap/app.php` | framework |


### Parameter, query, request and output map (current level)

Tidak ada route bisnis dengan URI query parameter yang didefinisikan. Parameter route yang ada: `token` string reset, wajib; `id` UMUT (tipe tidak dibatasi di route, `findOrFail` memakai id); parameter package `path`, `key`, optional `tags`, `filename` mengikuti package/framework handler. Parameter query string standar `page` tidak digunakan eksplisit/terbukti pada controller rute bisnis yang ditinjau.

| Route | Input yang terkonfirmasi | View/response |
|---|---|---|
| `login` POST | `email` required/email, `password` required, `remember` opsional boolean-like passed to Auth | redirect `/home` atau kembali dengan `failed`; login menguji `employee_status == Active` |
| password email/reset | email required/email; reset token required, password required/min 8/confirmed, confirmation | redirect/status/errors; form reset menerima `token` dari route |
| `absensi.list` | `karyawan`, `periode`, `range`, `tgl_awal`, `tgl_akhir` (tidak ada validasi terlihat); periode monthly/quarterly/semester/annual/range_tgl memengaruhi tanggal query | `attendance`, `absensiLengkap`, identitas karyawan, chart datasets, nilai KPI, periode/range/tanggal, saldo cuti |
| export PDF | hidden fields user/employee/name/branch, periode/range/tanggal, indikator, 6 chart payload, optional `ev_divisi` | stream PDF `export.absen-pdf` |
| export XLSX | `user_id`, `periode`, `range` | file XLSX |
| UMUT rekap/export | `tahun`, `bulan`, `pt` | rekap table / file XLSX |
| update UMUT | route `id`; `meal`, `transport` nullable integer | redirect named `umut.rekap` + flash success |
| evaluasi AJAX | `pt`; lalu `pt`,`divisi` untuk karyawan | koleksi division atau employee |
| evaluasi divisi hasil | `pt` required; `divisi` required; `karyawan` required array min 1; `periode` required; `tgl_awal`/`tgl_akhir` required date | `employees`, tanggal, periode, hasil per-pegawai, data chart/saldo/nilai |
| rekap absen per PT | `pt` required, tanggal awal/akhir required date | koleksi `absens` dengan status/shift/OT yang ditransformasikan |

Bagian method locals, computed values, form hidden fields lengkap, struktur seluruh `absensiLengkap`, event JS, dan semua nilai per route belum dipetakan satu per satu; lihat status audit.

## 6. Halaman dan UI yang ditemukan

| Halaman | View/layout | Elemen/interaksi aktual teramati |
|---|---|---|
| Login, lupa/reset password | `auth/*.blade.php`, standalone | email/password, remember, hidden reset token, pesan session dan validation |
| Dashboard | `home` + `layout` | ringkasan hadir/cuti, chart kehadiran/timeoff, tanggal lokal, data employee |
| Daftar karyawan | `karyawan.index` + layout | tabel semua employees; search/table JS perlu audit script lengkap |
| Performance | `karyawan.list-performance` + layout | tabel performa; data employee telah dihitung di server |
| Form absensi | `absensi.index` + layout | pilihan karyawan yang di-scope per role/jabatan; periode dan range |
| Rekap absensi individu | `absensi.list` + layout | KPI, chart, tabel absensi, ekspor PDF/XLSX; hidden fields membawa export data |
| Evaluasi karyawan | `absensi.evaluasi` + layout | employee select, rentang tanggal |
| Evaluasi divisi | `absensi.evaluasi_divisi` + layout | pilihan PT/divisi, tanggal, checklist karyawan, dependent AJAX |
| Hasil evaluasi divisi | `absensi.hasil` + layout | blok per employee, KPI/chart/table, hidden export payload per karyawan |
| Rekap karyawan per PT | `absensi.karyawan_pilih_pt`, hasil `absensi.absen_karyawan_rekap` | input PT/tanggal; tabel rekap/status lembur |
| UMUT pilih parameter | `umut.index` + layout | PT/tahun/bulan |
| UMUT rekap/edit | `umut.rekap-umut` + layout, `umut.edit` ada tetapi route render langsung tidak ditemukan | grid per hari, form hidden filter, modal update meal/transport, flash success, ekspor |

Responsive: viewport meta dan class CSS tersedia; belum dilakukan audit visual breakpoint seluruh template. Ini belum cukup untuk menyimpulkan perilaku mobile/tablet aktual. Tidak ditemukan komponen skeleton atau sistem notification reusable selain feedback session/toast di layout.

## 7. Business workflow dan integrasi (awal)

- Login: validate kredensial â†’ Auth attempt â†’ status employee Active atau logout dan pesan gagal â†’ redirect. Reset menggunakan Laravel password broker dan event `PasswordReset`.
- Absensi: form POST menentukan rentang; controller menggabungkan schedule, Talenta attendance, timeoff, dan saldo cuti; membentuk agregasi/chart â†’ Blade rekap. Ekspor PDF/XLSX menerima parameter form dan menghitung/menyiapkan file.
- Evaluasi divisi: load PT yang dibatasi jabatan/cabang â†’ request AJAX memperoleh divisi â†’ request AJAX karyawan â†’ submit daftar karyawan/tanggal â†’ query per pegawai, agregasi â†’ halaman hasil.
- UMUT: pilih PT/bulan/tahun â†’ hitung rekap dari karyawan, jadwal, absensi/timeoff (perlu konfirmasi rincian penuh) â†’ edit meal/transport PUT â†’ redirect ke route rekap â†’ export.
- Integrasi Talenta menggunakan HTTP client Laravel dan HMAC, transformasi data sebelum persist; ESKA juga ditarik command. Tidak ada endpoint aplikasi API publik terdaftar. Credential disimpan lewat environment/config, tidak ditampilkan di laporan.
- Scheduler di `routes/console.php`: activities & schedule tiap 30 menit; lima command per jam; prev timeoff tiap jam ganjil; historical live attend harian 01:00 Asia/Jakarta. `app:send-daily-error-log` dikomentari. Implementasi masing-masing command dan failure/retry harus ditelusuri lanjut.

## 8. Performa dan risiko yang sudah terlihat

- Dashboard membuat beberapa query dan mengolah koleksi bulanan; pembagian `persenKehadiran = totalKehadiran / totalHariKerja` belum tampak menangani nol pada cuplikan `index`.
- Rekap/export berisi loop agregasi per pegawai/per hari dan menaikkan batas proses hingga 300 detik serta memori 512 MB pada sebagian route. Ini menunjukkan beban perlu diperhatikan; perlu benchmark data aktual sebelum UI pagination/lazy loading dirancang.
- Ada index performa pada schedule, attendance, timeoff (migration Oktober 2026); perubahan schema cutilog dan unique indexes harus dirangkai sebelum merancang query baru.
- `Cache::remember` 1800 detik pada daftar bawahan absensi. Cache invalidation tidak tampak di controller yang ditinjau.
- Tidak ada pagination Laravel yang teridentifikasi dalam daftar controller awal; sebagian besar memakai `get()` dan render koleksi penuh. Pastikan hasil query panjang per metode.
- Modal form dan data ekspor hidden inputs berpotensi mengirim payload chart besar serta menjadikan nilai client-side sebagai input ekspor. Dampaknya perlu ditinjau sebelum mengubah alur.
- Queue/Redis dikonfigurasi di Compose, tapi integrasi job `FetchTalentaAttendance` tampak kosong pada cuplikan; queue worker dan command scheduler dijalankan melalui Supervisor/entrypoint dan perlu pemetaan proses penuh.

## 9. Gap audit dan langkah lanjut wajib

Bagian berikut **belum diverifikasi sampai tuntas**, maka jangan diperlakukan sebagai hasil final:

1. Ekspor exact versions seluruh composer/npm dependency dan matriks penggunaan aktif/idle.
2. Detail semua kolom final, nullable/default/index/FK semua tabel dengan merangkai seluruh migration history.
3. Variabel lokal/derived, method params/return, response, validasi, loops, transformations untuk setiap method di `DataController` (khususnya `getAbsenPegawai`, `exportAbsen`, `exportAbsenExcel`, `hitungUmut`, `exportRekapUmut`, `getEmployeePerformance`, `getHasilDivisi`, `getHasilAbsenKaryawan`).
4. Semua variabel Blade dan JavaScript per halaman, AJAX payload/event, chart config, modal state, dependent fields; daftar field `name=` sudah mulai terdeteksi tetapi belum dikaitkan seluruhnya ke aturan server.
5. Semua alur `ApiRequestController`, commands, job/event/mail/storage, retry dan kegagalan; termasuk penggunaan service `UmutService` dan exports.
6. Role-based access lengkap untuk setiap tombol, data scope dan endpoint; kemungkinan ketidaksamaan antara visibilitas menu dan middleware.
7. Penggunaan aktual setiap dependency frontend/backend, responsive breakpoints, assets/icons/images dan duplikasi komponen.
8. DB runtime aktual dan versi engine belum diperiksa; tidak menyimpulkan dari konfigurasi saja.

Rekomendasi proses: lanjutkan audit bertahap dengan matriks route tetap, satu modul per tahap: (a) auth + dashboard, (b) absensi individu + export, (c) evaluasi single/divisi, (d) UMUT + export, (e) karyawan/performance, (f) integrasi dan operasi, lalu (g) tutup inventaris dependency/schema/resource/gap. Pada tiap route dokumentasikan locals dan variabel di view hingga penggunaan JS/hidden inputs; tandai `Tidak ditemukan` bila memang kosong. Jangan implementasikan UI/UX sebelum tahapan tersebut selesai dan semua route registry dicocokkan kembali.

