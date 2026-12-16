# UMUT

## Overview / Layout

UMUT merupakan fitur administrasi untuk role `superadmin` dan `admin`.

Alur utama:
1. Pengguna memilih PT, tahun, dan bulan.
2. Form dikirim untuk menghitung rekap UMUT.
3. Server memproses perhitungan.
4. Hasil ditampilkan dalam tabel rekap harian.
5. Pengguna dapat mengedit nominal UMUT melalui modal.
6. Pengguna dapat mengekspor rekap ke Excel.

Route `/umut` menampilkan form pemilihan periode.

Route `/umut/rekap-umut` mendukung POST dan GET. Pertahankan perilaku masing-masing method sesuai implementasi backend.

Susunan halaman:
- Page title dan konteks UMUT.
- Form pemilihan PT dan periode.
- Ringkasan hasil apabila tersedia.
- Tabel rekap UMUT.
- Aksi edit dan ekspor.

## Komponen dan Workflow

### Form Rekap

Field yang tersedia:
- `pt`
- `tahun`
- `bulan`

Opsi PT:
- `danpac`
- `rtp`
- `smi`
- `smid`
- `all`

Pilihan tahun dibangun melalui JavaScript. Pilihan bulan mengikuti implementasi yang tersedia.

Seluruh field wajib diisi sesuai validasi saat ini.

Submit form menggunakan POST untuk memproses rekap. Pertahankan pilihan pengguna setelah server memberikan respons.

GET `/umut/rekap-umut` juga harus tetap berfungsi sesuai kontrak yang tersedia. Jangan mengasumsikan GET dan POST memiliki perilaku identik.

### Tabel Rekap

Hasil rekap menyediakan data:
- NIK dan nama karyawan.
- Tarif meal dan transport.
- Data harian beserta simbol.
- Total X, T, Z, dan total hari.
- Uang makan.
- Uang transport.
- Total UMUT.
- Denda keterlambatan.
- UMUT didapat.

Nilai, simbol, dan perhitungan sepenuhnya berasal dari service/backend.

Frontend hanya bertanggung jawab menyajikan data. Jangan menghitung ulang nominal, mengubah rumus, menginterpretasikan simbol, atau membuat nilai turunan yang tidak disediakan backend.

### Edit Nominal

Setiap baris yang mendukung pengeditan menyediakan tombol aksi edit.

Alur:
1. Pengguna menekan tombol edit pada baris.
2. Modal terbuka dengan nilai lama.
3. Pengguna mengubah nominal.
4. Pengguna menekan tombol simpan.
5. Form mengirimkan request update.
6. Server memproses perubahan.
7. Feedback hasil ditampilkan.

Field modal:
- `nik`
- `name`
- `meal`
- `transport`

Kontrak update:
- Method: `PUT`
- URL: `/umut/{id}`
- Route name: `umut.update`
- ID berasal dari data baris.
- Form menggunakan method spoofing Laravel sesuai implementasi.

Pertahankan nilai awal dan nama field. Jangan melakukan penyimpanan hanya pada state frontend.

Jika server berhasil memperbarui data, flash message yang tersedia adalah:

`Nominal UMUT berhasil diupdate`

Setelah berhasil, pertahankan perilaku kembali ke halaman rekap sesuai implementasi yang ada.

Dialog konfirmasi sebelum menyimpan tidak diperlukan apabila aksi sudah jelas dan perubahan baru dikirim saat submit. Konfirmasi sebelum menutup modal hanya diperlukan jika terdapat perubahan yang belum disimpan.

### Ekspor

Ekspor menggunakan:
- Method: `GET`
- URL: `/export-umut`
- Route name: `export.umut-excel`

Parameter:
- `tahun`
- `bulan`
- `pt`

Pertahankan parameter dan nilai yang dipilih pengguna.

Label aksi harus menjelaskan bahwa file yang dihasilkan adalah Excel dan konteks periode apabila tersedia.

Jangan mengklaim ekspor berhasil hanya karena tombol diklik. Feedback keberhasilan atau kegagalan hanya diberikan apabila hasil proses dapat diketahui oleh browser.

## States dan Feedback

State yang perlu ditangani:

### Form
- Initial.
- Required validation.
- Submitting.
- Backend error.

### Rekap
- Populated.
- Empty result.
- Backend error.

### Edit
- Modal closed.
- Modal open.
- Validation error.
- Saving.
- Success.
- Update error.
- Unsaved changes ketika modal ditutup.

### Export
- Ready.
- Processing apabila dapat diketahui.
- Error apabila dapat dideteksi.

Ketentuan:
- Busy state mencegah submit ganda.
- Nilai input tidak hilang ketika server mengembalikan error.
- Dataset kosong menampilkan empty state yang menjelaskan bahwa tidak ada hasil rekap.
- Nilai nol tetap ditampilkan sebagai nol.
- Jangan menyamakan dataset kosong dengan hasil perhitungan bernilai nol.
- Feedback mengikuti spesifikasi Feedback Components.
- Jangan menggunakan SweetAlert atau native browser popup untuk implementasi feedback baru.

Pencarian, sorting, dan pagination lokal hanya diterapkan apabila implementasi source atau plugin yang tersedia memang mendukungnya. Perilaku tabel tersebut **Belum Terverifikasi** sebelum pemeriksaan langsung.

Jangan menambahkan server-side pagination atau endpoint baru.

## Responsive

### Desktop — 1440 px
- Form pemilihan PT dan periode disusun secara proporsional.
- Ringkasan hasil mudah dipindai.
- Tabel mempertahankan seluruh kolom informasi harian dan nominal.
- Aksi edit dan ekspor mudah ditemukan.
- Identitas karyawan dapat menggunakan sticky column apabila tidak mengganggu struktur tabel.

### Tablet — 768 px
- Form dapat menggunakan dua kolom atau ditumpuk sesuai ruang.
- Tabel menggunakan horizontal scroll pada container tersendiri.
- Identitas karyawan dapat dibuat sticky apabila tetap nyaman digunakan.
- Kontrol edit tetap dapat diakses.

### Mobile — 375 px
- Form ditampilkan bertumpuk.
- Tombol submit dan ekspor menyesuaikan lebar layar.
- Tabel menggunakan horizontal scroll dengan area scroll yang jelas.
- Identitas karyawan dan informasi nominal tetap dapat diakses.
- Tombol edit memiliki target sentuh yang memadai.

### Modal

- Pada desktop, modal menggunakan lebar yang nyaman untuk form.
- Pada tablet dan mobile, modal dapat hampir full-screen.
- Field ditampilkan bertumpuk.
- Footer action tetap mudah diakses tanpa menutupi konten.
- Modal mendukung keyboard navigation, focus management, dan Escape apabila aman.
- Jika terdapat perubahan yang belum disimpan, berikan konfirmasi sebelum modal ditutup.

## Backend Contract

### Routes

| Method | URL | Route Name | Keterangan |
|---|---|---|---|
| GET | `/umut` | Sesuai implementasi | Menampilkan form |
| POST | `/umut/rekap-umut` | `umut.rekap` | Memproses rekap |
| GET | `/umut/rekap-umut` | `umut.rekap` | Menampilkan rekap |
| PUT | `/umut/{id}` | `umut.update` | Memperbarui nominal |
| GET | `/export-umut` | `export.umut-excel` | Ekspor Excel |

### Form dan Query Parameters

Rekap:
- `pt`
- `tahun`
- `bulan`

Update:
- `nik`
- `name`
- `meal`
- `transport`
- ID pada path.

Ekspor:
- `tahun`
- `bulan`
- `pt`

### Data Hasil

Service menyediakan data:
- `rekap`
- `days`
- `umuts`
- `schedules`
- `totalHari`

Nama nilai pada setiap baris mengikuti implementasi aktual.

Akses halaman dan aksi mengikuti role `superadmin` dan `admin` sesuai middleware serta otorisasi backend.

Seluruh perubahan hanya boleh dilakukan pada frontend di dalam `resources/`.

Jangan mengubah route, controller, model, service, query, kalkulasi, validasi, struktur data, maupun kontrak backend. Jika kebutuhan UI memerlukan perubahan backend, hentikan implementasi pada bagian tersebut dan laporkan keterbatasannya.