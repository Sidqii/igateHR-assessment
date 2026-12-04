# Dashboard

## Overview / Layout

`GET /home` (`home`) digunakan oleh user terautentikasi dengan role `superadmin`, `admin`, dan `user`.

Dashboard dirender melalui `DashboardController@index` menggunakan server-side rendering. Visualisasi data menggunakan ApexCharts.

Dashboard merangkum tiga area informasi utama:
- Kehadiran.
- Keterlambatan.
- Saldo cuti.

Landing Page merupakan halaman terpisah di `/landing` dan menjadi tujuan setelah login berhasil. Greeting ditampilkan di Landing Page; `/home` tetap menjadi Dashboard dan satu-satunya link menu terkait di Sidebar adalah Dashboard.

Tidak ditemukan filter periode maupun asynchronous chart loader pada implementasi saat ini. Jangan menambahkan filter, request chart terpisah, atau interaksi yang membutuhkan dukungan backend baru.

Susunan informasi yang direkomendasikan:

1. Page title dan konteks dashboard.
2. Ringkasan KPI.
3. Visualisasi data yang dikelompokkan berdasarkan topik.
4. Ringkasan tekstual untuk membantu memahami visualisasi.

Gunakan hierarki visual yang jelas agar informasi utama dapat dipahami dengan cepat.

## Komponen dan Data

### KPI

Tampilkan ringkasan untuk:
- Attendance.
- Keterlambatan.
- Leave balance.

Pertahankan nilai, label, dan makna data yang disediakan controller.

Aturan penyajian:
- Angka utama menjadi elemen paling menonjol.
- Label KPI harus mudah dipahami.
- Satuan dan periode hanya ditampilkan jika sumber datanya tersedia.
- Jangan membuat persentase, perbandingan, atau interpretasi tambahan yang tidak didukung data backend.
- Jangan mengubah definisi KPI berdasarkan asumsi dari nama variabel.

### Charts

Implementasi Blade saat ini memiliki enam visualisasi:
- Kehadiran: pie dan bar.
- Keterlambatan: pie dan bar.
- Cuti: pie dan column.

Payload dan kategori data dari controller harus dipertahankan. Namun, jenis chart boleh disesuaikan untuk meningkatkan keterbacaan dan relevansi visualisasi selama makna, kategori, dan nilai datanya tidak berubah.

Arah visualisasi yang direkomendasikan:
- Gunakan line chart untuk data keterlambatan dan cuti apabila payload menyediakan urutan data berdasarkan waktu sehingga tren dapat dibaca dengan benar.
- Gunakan bar chart untuk perbandingan kategori atau nilai antarperiode.
- Gunakan pie/donut hanya apabila data memang merepresentasikan komposisi atau proporsi yang relevan.

Pemilihan chart harus mengikuti karakteristik data, bukan sekadar preferensi visual.

Nama variabel spesifik, relasi antarseries, kategori, dan granularitas periode seluruh chart **Belum Terverifikasi** dalam spesifikasi ini. Periksa `DashboardController@index` dan `home.blade.php` sebelum menentukan konfigurasi akhir.

Jangan membuat series, kategori, atau titik data baru yang tidak tersedia dari backend.

## Interaksi dan State

Tidak ada filter atau aksi chart yang terverifikasi.

Alur utama:
- Initial server render.
- Populated state ketika data tersedia.
- Empty state ketika tidak ada data untuk ditampilkan.
- Error state hanya ketika kegagalan dapat dideteksi secara nyata.

Ketentuan:
- Nilai nol tetap ditampilkan sebagai `0` apabila memang merupakan nilai data.
- Koleksi kosong dibedakan dari nilai nol.
- Data parsial tidak boleh membuat seluruh dashboard gagal ditampilkan apabila komponen lainnya masih dapat dirender.
- Jangan menampilkan skeleton asynchronous atau tombol retry untuk endpoint yang tidak tersedia.
- Feedback error halaman mengikuti spesifikasi Feedback Components.

## Responsive

### Desktop — 1440 px
- KPI ditampilkan berjajar.
- Chart menggunakan dua kolom apabila ukuran visualisasi dan keterbacaannya tetap memadai.
- Informasi utama memiliki hierarki yang jelas.

### Tablet — 768 px
- KPI menggunakan dua kolom.
- Chart dapat menggunakan satu atau dua kolom berdasarkan ruang yang tersedia.
- Hindari label, legenda, dan tooltip yang saling bertumpuk.

### Mobile — 375 px
- KPI ditampilkan bertumpuk atau dua kolom apabila label tetap terbaca.
- Chart menggunakan satu kolom.
- Legenda dapat melakukan wrap.
- Label dan tooltip tidak boleh terpotong oleh container.

Setiap chart harus memiliki judul, informasi periode atau satuan apabila tersedia, serta ringkasan tekstual. Jangan mengandalkan warna sebagai satu-satunya pembeda informasi.

## Backend Contract

Kontrak yang terverifikasi:
- Method: `GET`
- URL: `/home`
- Route name: `home`
- Role: `superadmin`, `admin`, `user`
- Controller: `DashboardController@index`
- Rendering: server-side Blade.
- Tidak ditemukan request chart terpisah.

Nama variabel lengkap, payload chart, sumber periode, penanganan data null, dan mekanisme error **Belum Terverifikasi** sampai dibandingkan langsung dengan controller dan view.

Seluruh perubahan hanya boleh dilakukan pada frontend di dalam `resources/`.

Jangan mengubah business logic, controller, model, route, query, struktur payload, atau kontrak backend. Jika kebutuhan desain memerlukan perubahan backend, hentikan implementasi pada bagian tersebut dan laporkan keterbatasannya.