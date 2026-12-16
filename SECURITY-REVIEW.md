# Security Review: Evaluasi Divisi Access

## Summary

Pengguna dengan role `user` dapat mengakses fitur Evaluasi Divisi karena route dan middleware yang membatasi halaman tersebut secara eksplisit memasukkan role `user`.

## Findings

| # | Severity | File | Lines | Vulnerability | Confidence |
|---|----------|------|-------|---------------|------------|
| 1 | 🟠 HIGH | routes/web.php | 27-44 | Route Evaluasi Divisi menerima role `user`, `admin`, dan `superadmin`, tanpa middleware khusus admin untuk seluruh halaman atau POST terkait. | 10/10 |
| 2 | 🟠 HIGH | app/Http/Controllers/DataController.php | 2194-2218 | `getHasilDivisi()` tidak memvalidasi bahwa setiap `karyawan` yang dikirim pengguna berada dalam perusahaan dan divisi yang diizinkan. | 9/10 |
| 3 | 🟡 MEDIUM | app/Http/Controllers/DataController.php | 2048-2153 | Pemeriksaan GA Manager tidak konsisten: `getSelectDivisi()` dan `getKaryawan()` memakai `GA MANAGER`, sementara `getDivisi()` memakai `GENERAL AFFAIRS MANAGER`. | 8/10 |

## Why A `user` Can Access Evaluasi Divisi

1. Navigasi membedakan menu berdasarkan role admin/superadmin, tetapi tautan Evaluasi Divisi ditambahkan untuk semua pengguna pada `resources/views/components/navigation.blade.php:4-16`.
2. Route halaman dan endpoint divisi/karyawan/hasil berada dalam grup middleware `check_role:superadmin,admin,user` pada `routes/web.php:27-44`.
3. Middleware `check_role` hanya memeriksa apakah role pengguna termasuk salah satu role yang diizinkan; karena `user` termasuk dalam daftar tersebut, permintaan tidak ditolak pada `app/Http/Middleware/CheckRole.php:16-21`.
4. Controller memberi pembatasan default berdasarkan perusahaan dan divisi pengguna pada `getSelectDivisi()`, `getDivisi()`, dan `getKaryawan()`, tetapi pembatasan ini tidak diterapkan sebagai otorisasi definitif pada `getHasilDivisi()`.
5. `getHasilDivisi()` menerima `pt`, `divisi`, dan ID karyawan dari request, lalu melakukan `whereIn('user_id', $karyawanIds)` tanpa memastikan setiap karyawan valid untuk scope `pt` dan `divisi` pengguna.

## Security Impact

Pengguna yang mengetahui atau berhasil memperoleh ID karyawan dapat memodifikasi payload POST dan meminta laporan lintas divisi/perusahaan. Data yang dapat dimuat mencakup record kehadiran harian, jadwal, waktu clock-in/clock-out, lokasi, foto, keterlambatan, time-off, dan saldo cuti.

## Recommended Remediation

- Terapkan pembatasan perusahaan/divisi berdasarkan data employee pengguna di sisi server.
- Jangan mempercayai nilai `pt`, `divisi`, atau `karyawan` sebagai bukti otorisasi.
- Validasi bahwa setiap ID karyawan yang dikirim terasosiasi dengan divisi/perusahaan yang diizinkan pengguna.
- Konsistenkan pengecekan role dan posisi GA Manager pada seluruh view dan controller.

No files were changed during the review. This document records the review findings.
