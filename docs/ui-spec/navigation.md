# Navigation

## Overview

Shell aktual menggunakan `layout.blade.php`, dengan struktur:

- Topbar berisi logo, identitas/avatar, dan user menu.
- Sidebar berisi Dashboard/Overview, Absensi, Evaluasi Divisi, UMUT, Absensi Karyawan, Evaluasi, Overtime, List Karyawan, dan Employee Performance.

Visibilitas sebagian menu bergantung pada role, organisasi, job level, atau position sesuai kondisi yang tersedia pada implementasi Blade.

Route authorization tetap menjadi sumber kebenaran akses. Menyembunyikan menu di frontend bukan pengganti middleware atau otorisasi backend.

## Struktur dan Perilaku

### Desktop

- Sidebar berada di sebelah kiri dan menetap.
- Topbar berada di bagian atas.
- Konten utama memiliki offset sesuai sidebar.
- Setiap halaman memiliki page title dan breadcrumb apabila sesuai dengan struktur navigasi.

### Tablet dan Mobile

- Sidebar berubah menjadi drawer.
- Drawer dapat ditutup melalui tombol close, Escape, backdrop, atau pemilihan link.
- Fokus dikembalikan ke tombol pembuka setelah drawer ditutup.
- Background tidak dapat diinteraksikan ketika drawer terbuka.
- Drawer tidak boleh menghalangi navigasi keyboard.

### Topbar

Menampilkan logo, identitas pengguna, avatar, dan menu akun sesuai informasi yang tersedia.

### Active State

- Active state mengikuti route aktual, termasuk route turunan.
- Jika terdapat route yang cocok dengan lebih dari satu kelompok, hanya item navigasi yang paling sesuai yang ditandai aktif.
- Expanded group terbuka apabila memiliki child yang aktif.
- Current link menggunakan `aria-current="page"`.
- State aktif harus tetap terlihat pada Light Mode dan Dark Mode.

Navigasi item harus mengarah ke route yang benar-benar tersedia.

Route yang terkonfirmasi:
- `/home`
- `/absensi`
- `/evaluasi-divisi`
- `/umut`
- `/absen-karyawan`
- `/evaluasi`
- `/karyawan`
- `/karyawan-performance`
- `/logout`

`Overtime` dan `My profile` saat ini menggunakan `href="#"` dan tidak boleh dipertahankan sebagai tujuan navigasi aktif.

Jika route existing dapat menampung placeholder tanpa mengubah kontrak aplikasi, tampilkan halaman "Laman dalam pengembangan" dengan deskripsi singkat dan navigasi kembali.

**Belum Terverifikasi:** belum ditemukan route khusus placeholder dan route fallback belum diaudit.

Jika tidak ada route yang dapat digunakan, jangan membuat URL palsu, menambahkan route baru, atau mengarahkan pengguna ke halaman yang tidak relevan. Laporkan keterbatasan tersebut dan jangan tampilkan item sebagai navigasi aktif.

## Role dan State

Middleware umum menggunakan role `superadmin`, `admin`, dan `user`.

Route karyawan, UMUT, evaluasi individual, dan rekap per karyawan memiliki pembatasan akses untuk `superadmin` dan `admin`.

Menu lain memiliki kondisi tambahan berdasarkan organisasi, job level, atau position di Blade. Karena itu, visibilitas menu tidak boleh disimpulkan hanya dari role.

State navigasi:
- Initial.
- Active.
- Expanded/collapsed.
- Drawer open/closed.
- Unauthorized.

Perilaku:
- Menu ditampilkan mengikuti kondisi visibilitas yang tersedia pada implementasi.
- Pengguna yang mencoba membuka route tanpa izin tetap mengikuti penanganan otorisasi backend.
- Jangan membuat simulasi akses atau mengganti respons backend dengan halaman frontend yang seolah-olah berhasil.
- Status dan tampilan 403 aktual masih **Belum Terverifikasi**.

## Feedback dan Responsive

Logout menggunakan custom confirmation dialog dengan tombol "Batal" dan "Keluar". Jangan menggunakan native `confirm()`.

Mekanisme logout tetap mengikuti kontrak `/logout` yang tersedia. Jangan mengubah HTTP method atau mekanisme backend.

Responsive:
- 1440 px: sidebar desktop sekitar 256 px.
- 768 px: sidebar menggunakan drawer.
- 375 px: drawer menyesuaikan ruang layar dan memiliki area interaksi yang nyaman.

Accessibility:
- Urutan fokus keyboard logis.
- Tombol drawer memiliki accessible name.
- Escape dapat menutup drawer.
- Fokus dikembalikan ke pemicu setelah drawer ditutup.
- Indikator fokus terlihat pada kedua tema.
- Target sentuh minimal 44 × 44 px pada mobile.

## Theme Support

Sidebar, topbar, drawer, active state, dropdown, backdrop, dan seluruh elemen navigasi harus mendukung Light Mode dan Dark Mode.

Gunakan token dari Design System. Jangan menggunakan warna hardcoded yang menyebabkan navigasi tidak konsisten ketika tema berubah.

## Kontrak

Semua URL yang disebutkan berasal dari `routes/web.php` sesuai hasil audit.

Jangan:
- Menambahkan endpoint atau route baru.
- Mengubah HTTP method.
- Melewati middleware atau otorisasi.
- Membuat URL placeholder yang tidak tersedia.
- Mengubah kondisi visibilitas role, organisasi, job level, atau position tanpa verifikasi.

`layout2.blade.php` tidak ditemukan pada source file list. Shell acuan aktual yang terkonfirmasi adalah `layout.blade.php`.