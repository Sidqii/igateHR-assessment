# Spesifikasi UI/UX IGATEHR

Dokumen ini merupakan blueprint pengalaman frontend IGATEHR yang menjadi acuan implementasi UI/UX.

Setiap spesifikasi menjelaskan struktur halaman, komponen, kebutuhan data, interaksi pengguna, UI states, feedback, dan perilaku responsive.

Kontrak route, request, response, dan field harus mengikuti implementasi backend yang sudah tersedia. Rekomendasi desain tidak boleh dianggap sebagai penambahan business logic atau kemampuan backend baru.

## Peta Dokumen

| Dokumen | Cakupan | Hubungan Workflow |
|---|---|---|
| [Design System](design-system.md) | Identitas visual, warna, typography, spacing, dan aturan desain | Fondasi seluruh halaman |
| [Shared Components](shared-components.md) | Button, field, card, badge, table, modal, dan komponen reusable | Digunakan lintas halaman |
| [Feedback Components](feedback-components.md) | Toast, alert, confirmation, validation, loading, empty, dan error | Feedback seluruh workflow |
| [Authentication](auth.md) | Login, logout, lupa password, reset password | Tamu masuk ke dashboard; logout kembali ke login |
| [Navigation](navigation.md) | Shell, sidebar, topbar, role, active state, placeholder | Menghubungkan seluruh halaman aplikasi |
| [Dashboard](dashboard.md) | KPI, ringkasan kehadiran, keterlambatan, cuti, dan chart | Halaman utama setelah login |
| [Attendance](attendance.md) | Filter absensi, hasil rekap, tabel, chart, PDF/Excel | Pemilihan filter menuju hasil dan ekspor |
| [Evaluation](evaluation.md) | Evaluasi individu/divisi, pilihan bertingkat, AJAX, hasil, ekspor | Pemilihan PT/divisi/karyawan menuju hasil evaluasi |
| [Employees](employees.md) | Daftar karyawan, pencarian, performa, sorting, pagination | Pengelolaan dan peninjauan data karyawan |
| [UMUT](umut.md) | Kalkulasi, rekap, edit nominal, pencarian, ekspor | Form periode/PT menuju rekap dan pengelolaan hasil |

## Sumber dan Ketelitian

Spesifikasi disusun berdasarkan:

- `docs/ui-ux-audit.md`
- `docs/scope.md`
- `docs/project-requirements.md`
- `AGENTS.md`
- Route, controller, Blade, dan JavaScript terkait.

Audit awal dilakukan secara statis. Perilaku runtime, kombinasi role, tampilan responsive, dan sebagian response belum diverifikasi.

Gunakan penanda berikut:

- **Aktual:** ditemukan pada source code atau hasil audit.
- **Rekomendasi:** arahan desain dan perilaku frontend yang diusulkan.
- **Belum Terverifikasi:** belum dapat dipastikan dari implementasi yang diperiksa.

Tidak boleh mengarang endpoint, field, response, atau kemampuan backend.

Semua implementasi tetap mengikuti batasan pada `docs/scope.md` dan mempertahankan kontrak aplikasi yang sudah tersedia.