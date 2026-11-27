# Audit UI/UX Behavior IGATEHR

**Tanggal audit:** 27 November 2026  
**Status:** Final — Acuan Implementasi Frontend

## 1. Tujuan dan Ruang Lingkup

Dokumen ini menjadi acuan perilaku frontend IGATEHR berdasarkan implementasi aplikasi yang sudah ada.

Fokus audit meliputi:
- Authentication dan session.
- Navigasi dan akses berdasarkan role.
- Dashboard, KPI, dan visualisasi data.
- Workflow absensi dan evaluasi.
- Data karyawan dan UMUT.
- Tabel, pencarian, pagination, dan ekspor.
- Feedback dan interaksi pengguna.

Audit memisahkan perilaku aktual, kondisi yang belum terverifikasi, dan rekomendasi UI/UX.

Dokumen ini merupakan acuan implementasi frontend, bukan instruksi untuk mengubah business logic atau kontrak backend.

## 2. Ringkasan Workflow Aplikasi

1. Tamu membuka halaman `/` dan melakukan login menggunakan email dan password. Login berhasil mengarahkan pengguna ke `/home`. Kredensial salah atau akun nonaktif menghasilkan pesan kegagalan.
2. Pengguna dengan role `superadmin`, `admin`, atau `user` dapat mengakses dashboard dan workflow yang diizinkan oleh sistem.
3. Dashboard menampilkan ringkasan kehadiran, keterlambatan, saldo cuti, serta visualisasi data yang dihitung melalui controller dan dirender menggunakan Blade.
4. Workflow absensi memungkinkan pengguna memilih karyawan, periode, dan rentang tanggal, kemudian melihat rekap, tabel, grafik, serta melakukan ekspor.
5. Workflow evaluasi menggunakan pilihan bertingkat dan beberapa request AJAX untuk memuat data divisi dan karyawan.
6. Admin dan superadmin memiliki akses ke halaman data karyawan, performa, dan UMUT sesuai aturan akses aplikasi.

## 3. Halaman dan Fitur yang Diperiksa

| Area | Interaksi utama |
|---|---|
| Authentication | Login, logout, lupa password, reset password |
| Dashboard | KPI, chart, ringkasan informasi |
| Navigation | Sidebar, menu, active state, user menu |
| Absensi | Pemilihan karyawan, periode, hasil, tabel, ekspor |
| Evaluasi | Pemilihan cakupan, AJAX, submit, ekspor |
| Data karyawan | Tabel, pencarian, sorting, pagination |
| UMUT | Kalkulasi, edit, rekap, pencarian, ekspor |
| Error pages | 404 dan 419 |

## 4. Hasil Audit dan Rekomendasi

### A. Authentication

| Kondisi | Perilaku saat ini | Rekomendasi UI |
|---|---|---|
| Form kosong | Menggunakan validasi browser `required` | Validasi yang jelas dan dekat dengan field |
| Kredensial salah | Pesan ditampilkan melalui SweetAlert | Gunakan custom feedback |
| Akun nonaktif | Pesan khusus melalui SweetAlert | Gunakan custom feedback dengan pesan yang jelas |
| Login berhasil | Redirect server dan timer redirect pada halaman login | Hilangkan redirect ganda, gunakan satu mekanisme |
| Logout | Redirect kembali ke login dengan flash success | Tampilkan feedback yang konsisten |
| Session habis | Belum terverifikasi sepenuhnya | Tampilkan informasi session berakhir |
| Reset password | Status dan error ditampilkan melalui popup | Custom feedback dan inline validation |

**Ketentuan implementasi:**
- Jangan mengubah nama field, URL, method, atau kontrak authentication.
- Pertahankan pesan spesifik yang diberikan backend.
- Hindari menampilkan informasi sensitif.
- Pertahankan input yang masih valid ketika terjadi kesalahan.
- Tidak menggunakan SweetAlert untuk feedback authentication.

### B. Navigation

Perilaku saat ini:
- `layout.blade.php` merupakan layout utama yang ditemukan memiliki menu aplikasi.
- Menu ditampilkan berdasarkan kondisi role.
- Active state belum terlihat konsisten.
- `layout2.blade.php` memiliki tautan placeholder `#`, data contoh, dan konten dummy.
- Penggunaan `layout2.blade.php` oleh route aktif belum dapat dipastikan.

**Ketentuan implementasi:**

1. Navigasi harus memiliki active state yang konsisten.
2. Menu hanya ditampilkan sesuai hak akses pengguna.
3. Setiap item navigasi harus memiliki tujuan yang jelas.
4. Tidak boleh ada navigasi aktif yang menggunakan `href="#"` sebagai tujuan akhir.
5. Menu yang belum memiliki fitur harus diarahkan ke halaman **Laman dalam pengembangan**.
6. Halaman placeholder harus mengikuti layout dan identitas visual utama IGATEHR.
7. Jangan menampilkan konten dummy yang seolah-olah merupakan fitur aktif.

**Halaman Laman dalam pengembangan**

Halaman placeholder minimal memiliki:
- Judul: Laman dalam pengembangan.
- Keterangan singkat bahwa fitur sedang dipersiapkan.
- Ikon atau ilustrasi yang sesuai dengan identitas visual.
- Navigasi kembali yang jelas.
- Layout utama dan navigasi aplikasi yang tetap konsisten.

**Batasan backend:** route dan controller tidak boleh ditambahkan atau diubah. Agent harus memeriksa apakah halaman placeholder dapat diakses melalui route yang sudah tersedia. Jika membutuhkan route backend baru, hentikan implementasi bagian tersebut dan laporkan keterbatasannya. Jangan menggantinya dengan tautan `#`, URL palsu, atau navigasi yang tidak berfungsi.

### C. Dashboard

Perilaku saat ini:
- Dashboard menggunakan server-rendered Blade.
- Ringkasan mencakup kehadiran, keterlambatan, dan saldo cuti.
- Chart menggunakan ApexCharts.
- Tidak ditemukan filter periode dashboard.
- Tidak ditemukan empty state eksplisit pada chart.
- Tidak ditemukan request asynchronous khusus untuk memuat chart dashboard.

**Rekomendasi UI:**

| Komponen | Ketentuan |
|---|---|
| KPI | Label, nilai, satuan, dan konteks periode |
| Chart | Judul, label, legenda, dan informasi yang mudah dipahami |
| Empty state | Penjelasan ketika data belum tersedia |
| Zero value | Bedakan nilai nol dengan data kosong |
| Error state | Tampilkan pesan yang sesuai jika kondisi kegagalan dapat diketahui |
| Data parsial | Jangan menyembunyikan bagian yang berhasil dimuat |
| Periode | Tampilkan konteks periode yang benar-benar digunakan |

Jangan menambahkan filter dashboard yang membutuhkan perubahan kontrak backend tanpa keputusan dan persetujuan terpisah.

Karena dashboard saat ini server-rendered, jangan mengasumsikan adanya loading asynchronous atau retry endpoint. Gunakan state yang memang dapat didukung oleh data dan mekanisme yang tersedia.

### D. Absensi

Perilaku saat ini:
- Pengguna memilih karyawan, periode, dan rentang tanggal.
- Form dikirim menggunakan POST.
- Hasil ditampilkan melalui halaman server-rendered.
- Tabel mendukung pencarian dan pagination lokal.
- Tersedia ekspor PDF dan Excel.

**Rekomendasi UI:**
- Tampilkan validasi dekat field.
- Tampilkan busy state saat form dikirim.
- Cegah double submission.
- Pertahankan pilihan pengguna ketika validasi gagal.
- Tampilkan empty state ketika hasil tidak ditemukan.
- Berikan informasi filter aktif pada halaman hasil.
- Tampilkan proses ekspor dan feedback jika gagal.

### E. Evaluasi

Perilaku saat ini:
- Pemilihan PT dan divisi memicu request AJAX.
- Data karyawan dimuat secara asynchronous.
- Terdapat loading message dan sebagian error message.
- Validasi pemilihan karyawan menggunakan SweetAlert atau alert fallback.

**Rekomendasi UI:**
- Loading state pada komponen yang sedang dimuat.
- Empty state ketika tidak ada pilihan atau data.
- Error state yang jelas dan dapat ditindaklanjuti.
- Custom inline validation ketika pengguna belum memilih karyawan.
- Reset pilihan turunan ketika pilihan induk berubah.
- Periksa status HTTP dan kegagalan parsing response.
- Cegah response request lama menimpa hasil pilihan terbaru.
- Sediakan retry jika request memang dapat diulang.
- Cegah double submission ketika form diproses.

Pertahankan URL, method, field, dan struktur response yang sudah digunakan.

### F. Data Karyawan, Tabel, dan UMUT

**Rekomendasi UI:**
- Konsistenkan tampilan search, sorting, dan pagination.
- Tampilkan jumlah hasil dan informasi halaman.
- Sediakan pesan ketika pencarian tidak menemukan hasil.
- Tampilkan loading atau busy state untuk tindakan yang membutuhkan proses.
- Berikan feedback ketika kalkulasi atau penyimpanan berhasil maupun gagal.
- Pertahankan nilai input ketika validasi gagal.
- Berikan konfirmasi untuk tindakan penting sesuai dampaknya.
- Tampilkan feedback proses dan kegagalan ekspor.

Jangan mengubah perilaku pagination lokal menjadi server-side tanpa dukungan backend.

## 5. Standar Custom Feedback System

**SweetAlert tidak digunakan dalam implementasi UI baru.**

Seluruh feedback aplikasi harus menggunakan custom components yang dibangun mengikuti design system IGATEHR.

Jenis feedback yang perlu disediakan:

| Komponen | Penggunaan |
|---|---|
| Toast | Feedback singkat untuk keberhasilan, kegagalan, dan informasi |
| Inline Alert | Peringatan atau error di dalam halaman |
| Confirmation Dialog | Konfirmasi sebelum tindakan penting |
| Inline Validation | Kesalahan input dekat field terkait |
| Loading Indicator | Indikator proses yang sedang berlangsung |
| Empty State | Informasi ketika data tidak tersedia |
| Error State | Informasi ketika proses atau pemuatan data gagal |

**Ketentuan desain dan perilaku:**
- Memiliki identitas visual yang konsisten dengan IGATEHR.
- Menggunakan warna, ikon, tipografi, dan spacing dari design system.
- Pesan harus jelas, singkat, dan mudah dipahami.
- Toast tidak boleh menutupi informasi penting atau menghalangi interaksi.
- Confirmation dialog harus memiliki tindakan yang jelas.
- Error harus ditampilkan sedekat mungkin dengan konteks masalah.
- Loading state harus mencegah tindakan berulang jika diperlukan.
- Komponen harus reusable dan tidak dibuat ulang secara terpisah pada setiap halaman.
- Mendukung penggunaan keyboard dan fokus yang sesuai.
- Tidak boleh menggunakan `alert()`, `confirm()`, atau `prompt()` sebagai pengganti custom feedback UI.

SweetAlert yang masih digunakan oleh source lama harus dipetakan dan digantikan secara bertahap pada area frontend yang dikerjakan.

## 6. Mapping UI States

| Komponen | State yang perlu didukung |
|---|---|
| Login dan reset password | Initial, loading, validation, error, success |
| Dashboard KPI | Initial, success, empty, error jika dapat dideteksi |
| Dashboard chart | Initial, success, empty, error jika dapat dideteksi |
| Form absensi | Initial, validation, submitting, success, error |
| Tabel | Loading jika asynchronous, populated, empty, empty search, error |
| Evaluasi AJAX | Initial, loading, success, empty, error, disabled |
| Ekspor | Ready, processing, success, error |
| UMUT | Initial, validation, processing, success, error |
| Navigation | Default, active, disabled jika relevan |
| Placeholder page | Informational state |

Tidak semua komponen harus memiliki seluruh state. Implementasikan state sesuai workflow dan kemampuan sistem aktual.

## 7. Masalah UX dan Prioritas Implementasi

### High

1. Dashboard membutuhkan empty state yang membedakan data kosong dengan nilai nol.
2. Custom feedback system harus menggantikan SweetAlert dan feedback browser generik.
3. Navigasi harus memiliki active state dan tujuan yang jelas.
4. Item navigasi yang belum memiliki fitur harus diarahkan ke halaman Laman dalam pengembangan apabila dapat dilakukan tanpa perubahan backend.
5. AJAX evaluasi perlu memiliki penanganan loading, empty, error, dan response yang sudah kedaluwarsa.
6. Login harus menggunakan satu mekanisme redirect.
7. Akses yang tidak diizinkan perlu memiliki feedback yang jelas dan aman.

### Medium

1. Inline validation pada form.
2. Busy state dan pencegahan double submission.
3. Empty state untuk hasil absensi, performa, dan UMUT.
4. Konsistensi search, sorting, dan pagination.
5. Feedback proses ekspor.
6. Error handling pada request dan proses asynchronous.
7. Konsistensi pesan dan istilah antarmuka.

### Low

1. Penyempurnaan halaman 404.
2. Konsistensi bahasa dan copywriting.
3. Penyempurnaan navigasi kembali.
4. Pertimbangan filter dashboard jika nantinya menjadi kebutuhan produk.

## 8. Perilaku yang Belum Terverifikasi

Audit awal dilakukan melalui inspeksi statis, bukan pengujian browser dan runtime.

Hal berikut masih perlu diverifikasi ketika implementasi berlangsung:

- Tampilan aktual pada desktop, tablet, dan mobile.
- Aksesibilitas keyboard dan screen reader.
- Data dashboard kosong, bernilai nol, atau gagal dimuat.
- Perilaku setiap kombinasi role.
- Tampilan 403 dan session timeout.
- Detail respons validasi server.
- Status HTTP dan response non-JSON pada AJAX evaluasi.
- Request AJAX yang berlangsung bersamaan.
- Proses unduh PDF dan Excel.
- Efek browser back/forward pada form dan filter.
- Konsistensi perhitungan bisnis dan definisi KPI.
- Apakah `layout2.blade.php` digunakan oleh route aktif.
- Ketersediaan route untuk halaman placeholder.

Jangan menganggap hal yang belum terverifikasi sebagai perilaku yang sudah tersedia.

## 9. Acuan Implementasi Frontend

1. Pertahankan URL, HTTP method, nama route, nama field, CSRF, struktur request/response, dan perilaku role.
2. Seluruh perubahan implementasi tetap mengikuti batasan `docs/scope.md`.
3. Gunakan custom feedback components. Jangan menggunakan SweetAlert atau native browser popup sebagai feedback UI.
4. Jangan membuat navigasi aktif dengan `href="#"`.
5. Halaman yang belum memiliki fitur harus menggunakan konsep Laman dalam pengembangan jika dapat dilakukan dengan route yang tersedia.
6. Jangan menambahkan route atau mengubah controller demi membuat placeholder.
7. Setiap komponen harus memiliki state yang relevan dengan workflow-nya.
8. Tempatkan error dekat komponen yang mengalami masalah.
9. Pertahankan data dan selection yang masih valid.
10. Jangan mengarang endpoint retry atau mengubah alur sinkron menjadi asynchronous.
11. Pertahankan hubungan KPI, chart, kategori, dan periode berdasarkan payload backend yang tersedia.
12. Gunakan komponen reusable dan design system yang konsisten.
13. Pastikan desain responsif pada desktop 1440px, tablet 768px, dan mobile 375px.
14. Utamakan keterbacaan, konsistensi, dan kemudahan interaksi dibanding dekorasi visual.

## 10. Kriteria Keberhasilan

Implementasi UI/UX dianggap memenuhi acuan dokumen ini apabila:

- Workflow utama tetap berfungsi.
- Tidak ada perubahan pada backend atau kontrak aplikasi.
- Tidak ada SweetAlert atau native browser popup sebagai feedback UI baru.
- Feedback menggunakan custom components yang konsisten.
- Navigasi tidak memiliki tujuan `#` yang tidak fungsional.
- Halaman placeholder memiliki tampilan dan navigasi yang jelas jika didukung route yang tersedia.
- Dashboard dapat membedakan kondisi data tersedia, kosong, dan nol.
- Form memiliki validasi dan feedback yang jelas.
- AJAX memiliki state yang sesuai.
- Tabel dan ekspor memiliki feedback yang memadai.
- Tampilan responsif dan konsisten pada ukuran layar target.

---

**Prinsip utama:** IGATEHR harus terasa sebagai satu aplikasi yang utuh. Setiap tindakan pengguna harus menghasilkan respons yang jelas, setiap kondisi harus memiliki tampilan yang tepat, dan seluruh pengalaman harus konsisten dengan identitas visual aplikasi tanpa mengorbankan workflow yang sudah berjalan.