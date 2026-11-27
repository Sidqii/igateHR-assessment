# Evaluation

## Overview / Layout

Modul Evaluation mencakup dua alur:

1. Evaluasi individu melalui `GET /evaluasi`.
2. Evaluasi divisi melalui `GET /evaluasi-divisi`.

### Evaluasi Individu

- Route: `GET /evaluasi`.
- Akses: admin/superadmin.
- Menggunakan pemilihan karyawan dan form tanggal.
- Detail route submit, struktur hasil, serta field yang dikirim **Belum Terverifikasi** dalam spesifikasi ini.

Jangan menyamakan alur evaluasi individu dengan evaluasi divisi atau mengasumsikan keduanya menggunakan endpoint yang sama.

### Evaluasi Divisi

- Route: `GET /evaluasi-divisi`.
- Akses: tiga role, dengan akses efektif ditentukan oleh controller dan Blade.
- Hasil dikirim melalui `POST /evaluasi/hasil-div`.
- Hasil dirender menggunakan view `absensi.hasil`.

Susunan halaman mengikuti kebutuhan alur:
1. Judul dan konteks evaluasi.
2. Form cakupan evaluasi.
3. Pilihan PT dan divisi.
4. Daftar karyawan.
5. Rentang tanggal.
6. Submit.
7. Hasil evaluasi setelah server merespons.

Jangan menampilkan bagian hasil sebelum data hasil tersedia.

## Evaluasi Divisi — Pilihan Bertingkat

### Pemilihan PT

PT menggunakan select dengan field `pt`.

Ketika PT berubah:
- Reset pilihan divisi.
- Reset pilihan karyawan.
- Kirim request untuk memperoleh pilihan divisi.

Request:
- Method: `POST`
- URL: `/evaluasi/divisi`
- Content-Type: JSON
- Payload: `{pt}`
- CSRF wajib disertakan.

Response yang digunakan:
- `employment_organization_id`
- `employment_organization_name`

### Pemilihan Divisi

Ketika divisi berubah:
- Reset pilihan karyawan.
- Kirim request untuk memperoleh daftar karyawan sesuai PT dan divisi.

Request:
- Method: `POST`
- URL: `/evaluasi/karyawan`
- Content-Type: JSON
- Payload: `{pt, divisi}`
- CSRF wajib disertakan.

Pilihan karyawan ditampilkan sebagai checkbox group:
- Field: `karyawan[]`
- Value: `user_id`
- Label: gabungan `personal_first_name` dan `personal_last_name`.

Apabila tidak ada karyawan aktif pada divisi yang dipilih, tampilkan pesan:

`Tidak ada karyawan aktif di divisi ini`

### Pembatasan Pilihan

User tertentu menerima pilihan PT atau divisi yang terkunci atau disimpan melalui hidden field.

Aturan tersebut mengikuti implementasi controller dan Blade yang tersedia.

Jangan mengubah pembatasan pilihan, visibilitas, maupun nilai yang dikirim hanya demi menyamakan tampilan antarroll.

## Interaksi, State, dan Feedback

### Dependent Select

Setiap request memiliki loading state pada kontrol terkait.

Ketentuan:
- PT berubah → reset divisi dan karyawan.
- Divisi berubah → reset karyawan.
- Nonaktifkan interaksi kontrol terkait selama request berlangsung apabila diperlukan untuk mencegah pilihan yang tidak konsisten.
- Periksa HTTP status dan content type sebelum membaca response sebagai JSON.
- Validasi struktur response sebelum menggunakannya untuk mengisi pilihan.
- Abaikan response lama apabila pilihan induk sudah berubah.
- Ketika request gagal, tampilkan inline error.
- Retry hanya mengulangi request yang sama dengan parameter yang sama dan tidak membuat pilihan atau state baru.

Penanganan loading, error, dan stale response merupakan peningkatan frontend. Jangan mengubah kontrak endpoint.

### Validasi Form

Submit evaluasi divisi memerlukan minimal satu karyawan.

Jika tidak ada karyawan yang dipilih, tampilkan inline validation:

`Silakan pilih minimal 1 karyawan`

Jangan menggunakan SweetAlert maupun native browser popup untuk validasi baru.

Form hasil evaluasi divisi menggunakan:
- `periode=range_tgl`
- `tgl_awal`
- `tgl_akhir`
- `pt`
- `divisi`
- `karyawan[]`

Nilai pilihan harus tetap dipertahankan ketika validasi gagal.

### Evaluasi Individu

Form evaluasi individu mempertahankan pemilihan karyawan dan input tanggal sesuai implementasi yang tersedia.

Perilaku submit, validasi, dan hasil mengikuti kontrak aktual yang harus diperiksa sebelum implementasi. Jangan membuat interaksi atau endpoint berdasarkan asumsi dari evaluasi divisi.

## Result dan State

### Hasil Evaluasi Divisi

Alur:
1. Pengguna memilih PT dan divisi.
2. Pengguna memilih satu atau beberapa karyawan.
3. Pengguna menentukan rentang tanggal.
4. Form dikirim melalui `POST /evaluasi/hasil-div`.
5. Server memproses evaluasi.
6. Hasil dirender pada view `absensi.hasil`.

Hasil mencakup informasi per karyawan, KPI, chart kehadiran/keterlambatan/cuti, tabel, dan aksi ekspor sesuai data yang disediakan server.

Form ekspor membawa hidden fields untuk identitas, KPI, dan payload chart yang dihasilkan view.

### Ekspor

Route ekspor menggunakan kontrak yang sama dengan modul Attendance:
- `/export-pdf`
- `/export-absen-excel`

Pertahankan method, target tab, hidden fields, nama field, dan struktur payload sesuai implementasi yang tersedia.

Jangan mengklaim ekspor berhasil hanya karena tombol diklik. Tampilkan feedback keberhasilan atau kegagalan hanya jika hasil proses dapat diketahui oleh browser.

### State

State yang perlu ditangani:
- Initial.
- PT loading.
- PT error.
- Empty division options.
- Division loading.
- Division error.
- Empty employee options.
- Employee loading.
- Employee error.
- Validation.
- Submitting.
- Populated result.
- Empty result.
- Export processing/error apabila dapat dideteksi.

Bedakan nilai nol dari dataset kosong dan kegagalan request.

Jangan mengubah definisi evaluasi, rumus KPI, atau payload hasil.

## Responsive dan Accessibility

### Desktop — 1440 px
- PT dan divisi ditampilkan berpasangan.
- Checkbox karyawan dapat menggunakan beberapa kolom.
- Rentang tanggal dan tombol submit memiliki hierarki yang jelas.
- Hasil evaluasi menggunakan layout yang memadai untuk ringkasan, chart, dan tabel.

### Tablet — 768 px
- Form menggunakan dua kolom apabila masih nyaman.
- Checkbox menyesuaikan lebar yang tersedia.
- Chart dapat menggunakan satu atau dua kolom sesuai keterbacaan.

### Mobile — 375 px
- Semua field ditampilkan bertumpuk.
- Checkbox karyawan menggunakan satu kolom.
- Tombol submit menggunakan lebar penuh apabila diperlukan.
- Chart dan tabel menyesuaikan container tanpa membuat halaman melebar.

Aturan accessibility:
- Checkbox group memiliki label dan legend yang jelas.
- Seluruh pilihan dapat diakses melalui keyboard.
- Loading dan perubahan pilihan diumumkan kepada screen reader.
- Error terhubung dengan kontrol terkait.
- Focus state terlihat pada kedua tema.
- Jangan mengandalkan warna sebagai satu-satunya penanda status.

Pencarian karyawan hanya boleh ditambahkan apabila kemampuan source atau library yang tersedia mendukungnya. Penambahan kemampuan tersebut masih **Belum Terverifikasi**.

## Backend Contract

### Routes

| Method | URL | Keterangan |
|---|---|---|
| GET | `/evaluasi` | Evaluasi individu; admin/superadmin |
| GET | `/evaluasi-divisi` | Evaluasi divisi; akses efektif mengikuti controller/Blade |
| POST | `/evaluasi/divisi` | Memuat pilihan divisi berdasarkan PT |
| POST | `/evaluasi/karyawan` | Memuat pilihan karyawan berdasarkan PT dan divisi |
| POST | `/evaluasi/hasil-div` | Memproses evaluasi divisi |
| POST | `/export-pdf` | Ekspor hasil evaluasi |
| POST | `/export-absen-excel` | Ekspor hasil evaluasi |

### Payload yang Terverifikasi

| Endpoint | Payload |
|---|---|
| `/evaluasi/divisi` | JSON `pt` |
| `/evaluasi/karyawan` | JSON `pt`, `divisi` |
| `/evaluasi/hasil-div` | `pt`, `divisi`, `karyawan[]`, `periode`, `tgl_awal`, `tgl_akhir` |

CSRF wajib dipertahankan pada request POST.

Bentuk response AJAX selain property yang dikonsumsi oleh view, aturan otorisasi detail, status error, dan kontrak submit evaluasi individu **Belum Terverifikasi**.

Seluruh perubahan hanya boleh dilakukan pada frontend di dalam `resources/`.

Jangan mengubah route, controller, model, query, validasi, business logic, otorisasi, struktur payload, maupun kontrak backend. Jika kebutuhan UI memerlukan perubahan backend, hentikan implementasi pada bagian tersebut dan laporkan keterbatasannya.