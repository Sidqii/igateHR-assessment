# Attendance

## Overview / Workflow

Modul Attendance mencakup dua alur utama:

1. Rekap absensi seorang karyawan melalui `/absensi`.
2. Rekap absensi banyak karyawan melalui `/absen-karyawan`.

Akses `/absensi` tersedia untuk user terautentikasi dengan role `superadmin`, `admin`, dan `user`. Route rekap karyawan tertentu berada dalam grup admin/superadmin.

Alur utama:

Pilih karyawan atau periode/rentang tanggal → submit form → server memproses POST → hasil ditampilkan melalui server-rendered view → pencarian, sorting, dan pagination lokal → ekspor PDF atau Excel.

Pemilihan filter tidak langsung memuat hasil. Request hasil hanya dilakukan ketika pengguna menekan tombol submit.

Halaman `/evaluasi` termasuk modul Evaluation dan didokumentasikan secara terpisah pada `evaluation.md`.

## Komponen dan Data

### Rekap Absensi Individual — `/absensi`

Form menyediakan pilihan:
- `karyawan`
- `periode`
- `range`

Nama field mengikuti kontrak yang terlihat pada implementasi Blade.

Area pemilihan tanggal menyesuaikan mode periode yang dipilih. Tombol submit mengirimkan:

- Method: `POST`
- URL: `/absensi/list`
- Route name: `absensi.list`

Setelah berhasil diproses, hasil menampilkan:
- Filter yang dipilih.
- Ringkasan informasi absensi.
- Chart kehadiran, keterlambatan, dan cuti.
- Tabel hasil.
- Aksi ekspor PDF dan Excel.

Visualisasi aktual menggunakan pie dan bar chart. Jenis chart boleh disesuaikan untuk meningkatkan keterbacaan selama makna, kategori, dan nilai data tetap dipertahankan.

Tabel hasil menggunakan Simple-DataTables. Search, sorting, dan pagination tetap dilakukan secara lokal. Jangan mengubahnya menjadi server-side processing.

### Rekap Absensi Banyak Karyawan — `/absen-karyawan`

Halaman ini hanya tersedia untuk role `admin` dan `superadmin`.

Form menyediakan:
- `pt`
- Hidden field `periode=range_tgl`
- `tgl_awal`
- `tgl_akhir`

Submit mengirimkan:

- Method: `POST`
- URL: `/absen-karyawan/rekap`

Hasil ditampilkan sebagai tabel rekap per karyawan.

Form ekspor PDF dan Excel menggunakan hidden fields dari hasil rekap. Field yang terlihat antara lain:
- `user_id`
- `id_karyawan`
- `first_name`
- `last_name`
- `branch`
- Parameter periode dan tanggal.
- Nilai KPI.
- Payload chart.

Pertahankan nama, struktur, dan nilai field sesuai implementasi yang tersedia. Jangan menghapus atau mengganti hidden field hanya karena tidak ditampilkan secara visual.

## Interaksi, State, dan Feedback

### Filter dan Submit

- Perubahan filter mempertahankan nilai pilihan pengguna.
- Area input tanggal mengikuti mode periode.
- Submit menampilkan busy state selama proses yang dapat diketahui browser.
- Cegah double submit selama request berlangsung.
- Setelah berhasil, hasil menampilkan konteks filter yang digunakan.
- Validasi server ditampilkan dekat field terkait.
- Nilai input tetap dipertahankan ketika validasi gagal.

Jangan menambahkan request otomatis atau AJAX untuk memuat hasil apabila tidak didukung implementasi yang tersedia.

### Tabel

Tabel mendukung:
- Search.
- Sorting.
- Pagination lokal.

Bedakan state berikut:
- **Populated:** data tersedia.
- **Empty:** tidak ada data hasil rekap.
- **No search match:** data tersedia, tetapi tidak ada hasil yang cocok dengan pencarian.

Pada mobile, tabel menggunakan horizontal scroll pada container tersendiri tanpa menghilangkan kolom atau field yang diperlukan.

### Ekspor

Aksi ekspor yang tersedia:
- PDF melalui form POST ke `/export-pdf`.
- Excel melalui form POST ke `/export-absen-excel`.

Sebagian view membuka hasil PDF pada tab baru. Pertahankan perilaku target tab sesuai implementasi yang ada.

Ketentuan:
- Label tombol menjelaskan format ekspor.
- Konteks periode ditampilkan apabila tersedia.
- Pertahankan seluruh hidden fields yang dibutuhkan oleh form ekspor.
- Busy state hanya ditampilkan selama proses yang dapat diketahui browser.
- Jangan mengklaim ekspor berhasil hanya karena tombol diklik.
- Kegagalan download **Belum Terverifikasi**. Tampilkan feedback hanya jika kegagalan dapat dideteksi melalui mekanisme yang tersedia.
- Jangan membuat endpoint atau mekanisme ekspor baru.

### State Data dan Error

State yang perlu ditangani:
- Initial.
- Validation.
- Submitting.
- Populated result.
- Empty dataset.
- No search match.
- Backend error.
- Export processing atau error apabila dapat dideteksi.

Untuk chart:
- Nilai nol tetap ditampilkan sebagai nol.
- Dataset kosong memiliki empty state tersendiri.
- Error hanya ditampilkan ketika kegagalan benar-benar dapat dideteksi.

Jangan mengubah rumus atau business logic perhitungan hari kerja, kehadiran, keterlambatan, maupun cuti.

Gunakan Feedback Components untuk seluruh pesan validasi, loading, konfirmasi, dan error. Hindari SweetAlert dan native browser popup untuk implementasi feedback baru.

## Responsive

### Desktop — 1440 px
- Filter ditampilkan inline atau dalam grid.
- Ringkasan KPI dan chart dikelompokkan berdasarkan informasi terkait.
- Tabel menggunakan ruang yang tersedia.
- Tombol aksi tetap mudah ditemukan.

### Tablet — 768 px
- Filter menggunakan dua kolom atau ditumpuk sesuai kebutuhan.
- Chart dapat menggunakan dua kolom selama tetap terbaca.
- Tabel menggunakan horizontal scroll pada container tersendiri.

### Mobile — 375 px
- Filter ditampilkan bertumpuk.
- Tombol submit dan ekspor dapat menggunakan lebar penuh.
- Ringkasan KPI dan chart menggunakan satu kolom.
- Tabel memiliki scroll container yang terlabel.
- Kolom penting tetap dapat diakses tanpa membuat seluruh halaman melebar.

## Backend Contract

### Routes

| Method | URL | Route Name / Akses |
|---|---|---|
| GET | `/absensi` | `absensi.index` |
| POST | `/absensi/list` | `absensi.list` |
| POST | `/export-pdf` | Sesuai implementasi form yang tersedia |
| POST | `/export-absen-excel` | Sesuai implementasi form yang tersedia |
| GET | `/absen-karyawan` | Admin / superadmin |
| POST | `/absen-karyawan/rekap` | Sesuai implementasi route yang tersedia |

Field form dan hidden fields mengikuti implementasi Blade yang sudah ada.

Detail validasi, response controller, kombinasi mode `periode` dan `range`, serta mekanisme kegagalan ekspor perlu diperiksa kembali sebelum implementasi.

Tidak ditemukan API AJAX untuk pemrosesan utama hasil rekap.

Seluruh perubahan hanya boleh dilakukan pada frontend di dalam `resources/`.

Jangan mengubah route, controller, model, query, validasi, business logic, struktur payload, maupun kontrak backend. Jika kebutuhan UI memerlukan perubahan backend, hentikan implementasi pada bagian tersebut dan laporkan keterbatasannya.