# Employees

## Overview

Modul Employees mencakup dua halaman:

1. Daftar karyawan melalui `GET /karyawan`.
2. Employee Performance melalui `GET /karyawan-performance`.

Kedua halaman tersedia untuk role `superadmin` dan `admin`.

Controller menyediakan koleksi data melalui server-side rendering:
- `allEmployees` untuk daftar karyawan.
- `employee` untuk Employee Performance.

Kedua halaman berorientasi pada pencarian dan pemindaian informasi. Gunakan susunan:
1. Page title dan konteks halaman.
2. Jumlah data apabila tersedia.
3. Search dan kontrol tabel.
4. Tabel data.

Kedua halaman memiliki tujuan informasi berbeda. Jangan menyamakan struktur atau hierarki kolom tanpa memeriksa kebutuhan datanya.

## Komponen dan Workflow

### Daftar Karyawan — `/karyawan`

Menampilkan direktori karyawan menggunakan koleksi `allEmployees`.

Fokus tampilan:
- Identitas karyawan.
- Informasi yang tersedia pada kolom tabel.
- Kemudahan pencarian dan pemindaian data.

Kolom spesifik harus mengikuti implementasi Blade. Jangan menambahkan informasi yang tidak disediakan.

### Employee Performance — `/karyawan-performance`

Menampilkan data performa karyawan menggunakan koleksi `employee`.

Fokus tampilan:
- Informasi performa yang benar-benar tersedia.
- Kemudahan membaca dan membandingkan data.
- Pengelompokan informasi berdasarkan struktur data aktual.

Kolom dan definisi performa harus diperiksa langsung dari Blade dan controller sebelum implementasi.

Jangan membuat KPI, skor, ranking, badge performa, atau interpretasi tambahan yang tidak didukung sumber data.

### Perilaku Tabel

Kedua halaman menggunakan Simple-DataTables.

Fitur yang dipertahankan:
- Search lokal.
- Sorting lokal.
- Pagination lokal.

Alur interaksi:
- Pengguna mengetik pencarian → baris tersaring secara lokal.
- Pengguna memilih header kolom → urutan data berubah secara lokal.
- Pengguna berpindah halaman → subset data berubah secara lokal.

Tidak boleh ada request baru ke backend hanya karena pencarian, sorting, atau perpindahan halaman.

Tampilkan jumlah hasil hanya jika total yang valid tersedia dari data atau plugin.

Bedakan jumlah seluruh koleksi dari jumlah hasil pencarian apabila keduanya tersedia.

## States dan Feedback

State yang perlu ditangani:
- Initial.
- Populated.
- Empty dataset.
- Empty search result.
- Server error.

Ketentuan:
- Empty dataset menampilkan pesan bahwa belum ada data karyawan.
- Empty search result menampilkan pesan bahwa tidak ada data yang cocok dengan pencarian.
- Sorting dan pagination mempertahankan query pencarian.
- Jika perubahan pencarian membuat halaman aktif tidak valid, kembalikan pagination ke halaman yang valid.
- Jangan menampilkan loading asynchronous karena tidak ada proses pemuatan data asynchronous yang terverifikasi.
- Error server mengikuti Feedback Components.

Tidak ada aksi edit atau delete yang terverifikasi pada halaman ini. Jangan menambahkan aksi tersebut.

Akses yang tidak diizinkan mengikuti middleware dan otorisasi backend yang tersedia.

## Responsive

### Desktop — 1440 px
- Tabel menampilkan kolom yang tersedia secara penuh.
- Search dan informasi jumlah data mudah ditemukan.
- Spacing dan hierarki tabel mendukung pemindaian data.

### Tablet — 768 px
- Toolbar search menyesuaikan lebar layar.
- Tabel menggunakan horizontal scroll pada container tersendiri.
- Header dan isi kolom tetap terbaca.

### Mobile — 375 px
- Search menggunakan lebar penuh.
- Tabel menggunakan horizontal scroll lokal.
- Informasi tidak boleh dihilangkan hanya untuk menyesuaikan lebar layar.
- Kolom penting dapat diprioritaskan secara visual, tetapi seluruh data tetap dapat diakses.

Jangan mengubah pagination lokal menjadi server-side atau memuat ulang data melalui endpoint baru.

## Backend Contract

| Method | URL | Route Name | Akses |
|---|---|---|---|
| GET | `/karyawan` | `karyawan.index` | `superadmin`, `admin` |
| GET | `/karyawan-performance` | `karyawan.karyawan-performance` | `superadmin`, `admin` |

Sumber data:
- `DataController::showAllEmployee` → `allEmployees`.
- `DataController::getEmployeePerformance` → `employee`.

Data disediakan melalui server-rendered Blade.

Kolom aktual harus mengikuti Blade. Pagination bukan server-side processing.

Rincian KPI dan definisi performa **Belum Terverifikasi** dan tidak boleh disimpulkan dari nama halaman.

Seluruh perubahan hanya boleh dilakukan pada frontend di dalam `resources/`.

Jangan mengubah route, controller, model, query, struktur data, business logic, maupun kontrak backend. Jika kebutuhan UI memerlukan perubahan backend, hentikan implementasi pada bagian tersebut dan laporkan keterbatasannya.