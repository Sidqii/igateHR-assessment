# Design System

## Arah Visual

**Rekomendasi:** antarmuka HR enterprise yang tenang, bersih, informatif, dan berorientasi tugas.

Identitas biru Danpac yang sudah ada menjadi aksen utama. Gunakan bidang putih atau netral, hierarki tipografi yang jelas, dan pemisahan informasi yang terstruktur. Hindari dekorasi berlebihan, gradient yang tidak memiliki fungsi, dan penggunaan card secara berlebihan.

Logo yang sudah ada dapat dipertahankan.

Design system mendukung dua tema:

- **Light Mode:** tampilan terang sebagai tema default.
- **Dark Mode (Night Mode):** tampilan gelap untuk kenyamanan penggunaan pada kondisi pencahayaan rendah.

Kedua tema harus memiliki struktur, hierarki, dan tingkat keterbacaan yang sama. Dark Mode bukan sekadar membalik warna Light Mode.

Semua angka, status, dan chart harus tetap memiliki informasi tekstual yang dapat dipahami tanpa bergantung pada warna.

## Token Fondasi

Nilai di bawah merupakan rekomendasi awal, bukan token yang sudah tersedia di source. Sesuaikan dengan identitas visual logo Danpac dan lakukan pengujian kontras sebelum implementasi.

### Brand dan Semantic Colors

| Peran | Nilai rekomendasi | Pemakaian |
|---|---|---|
| Brand 700 | `#1D4ED8` | Tombol utama, link, aksen aktif |
| Brand 50 | `#EFF6FF` | Background selected pada Light Mode |
| Success | `#15803D` | Status berhasil |
| Warning | `#B45309` | Status perhatian |
| Danger | `#B91C1C` | Error dan tindakan destruktif |
| Info | `#0369A1` | Informasi |

Warna semantic tidak boleh digunakan sebagai satu-satunya pembeda status. Setiap status harus memiliki teks atau ikon yang menjelaskan maknanya.

Untuk badge dan alert, gunakan kombinasi foreground dan background yang sesuai dengan tema serta memiliki kontras memadai.

### Light Mode

| Token | Nilai | Pemakaian |
|---|---|---|
| Canvas | `#F8FAFC` | Latar utama aplikasi |
| Surface | `#FFFFFF` | Card, form, modal, tabel |
| Surface Secondary | `#F1F5F9` | Area sekunder dan hover |
| Ink | `#111827` | Teks utama |
| Muted | `#6B7280` | Teks sekunder |
| Border | `#E5E7EB` | Batas dan pemisah |
| Brand Surface | `#EFF6FF` | Area aktif atau terpilih |

### Dark Mode

| Token | Nilai | Pemakaian |
|---|---|---|
| Canvas | `#0F172A` | Latar utama aplikasi |
| Surface | `#1E293B` | Card, form, modal, tabel |
| Surface Secondary | `#334155` | Area sekunder dan hover |
| Ink | `#F1F5F9` | Teks utama |
| Muted | `#94A3B8` | Teks sekunder |
| Border | `#334155` | Batas dan pemisah |
| Brand Surface | `#1E3A8A` | Area aktif atau terpilih |

Warna brand dan semantic dapat disesuaikan untuk mempertahankan keterbacaan pada latar gelap. Jangan menggunakan nilai warna Light Mode secara otomatis pada Dark Mode tanpa pengujian kontras.

### Aturan Penggunaan Warna

- Gunakan token berdasarkan peran, bukan berdasarkan nama warna.
- Komponen harus menggunakan token tema, bukan hardcoded color yang tersebar.
- Perubahan tema harus berlaku konsisten pada seluruh komponen.
- Status berhasil, perhatian, error, dan informasi harus tetap dapat dibedakan pada kedua tema.
- Jangan menggunakan warna merah atau hijau sebagai satu-satunya indikator.
- Pastikan teks, ikon, border, dan elemen interaktif memiliki kontras yang memadai.

## Tipografi, Jarak, dan Bentuk

Gunakan satu keluarga sans-serif UI yang tersedia dan konsisten. Font aktual yang dimuat perlu diverifikasi dari source.

Skala tipografi rekomendasi:

| Penggunaan | Ukuran |
|---|---:|
| Caption | 12 px |
| Body Compact | 14 px |
| Body | 16 px |
| Section Heading | 20 px |
| Page Title | 24 px |
| KPI / Hero | 30 px |

Body menggunakan line-height sekitar 1.45–1.6. Label tidak boleh lebih kecil dari 12 px.

### Spacing

Gunakan basis 4 px:

`4, 8, 12, 16, 24, 32, 40, 48`

Gunakan spacing secara konsisten untuk jarak antar elemen, padding komponen, dan pemisahan section.

### Radius dan Shadow

- Field dan button: 6 px.
- Card dan dialog: 10 px.
- Pill hanya untuk badge atau komponen yang memang membutuhkan bentuk tersebut.
- Shadow ringan digunakan terutama untuk overlay dan elemen yang membutuhkan elevasi.
- Gunakan border untuk membedakan permukaan normal.

Pada Dark Mode, hindari shadow berlebihan. Gunakan perbedaan surface dan border untuk membangun hierarki visual.

## Layout dan Responsive

Gunakan grid 12 kolom pada desktop dengan lebar konten utama maksimum sekitar 1280 px, kecuali tabel yang memang membutuhkan area lebih luas.

Sidebar desktop sekitar 256 px dan topbar harus memiliki hierarki yang jelas.

Breakpoint rekomendasi:

| Perangkat | Breakpoint |
|---|---|
| Mobile | < 640 px |
| Tablet | 640–1023 px |
| Desktop | ≥ 1024 px |

Validasi wajib pada target berikut:

- Desktop: 1440 px.
- Tablet: 768 px.
- Mobile: 375 px.

### Aturan Layout Aplikasi Utama

**Desktop (1440 px)**
- Sidebar menetap.
- Konten dapat menggunakan dua atau lebih kolom sesuai kebutuhan informasi.
- Jaga lebar konten agar tidak terlalu melebar.

**Tablet (768 px)**
- Sidebar berubah menjadi drawer.
- KPI menggunakan dua kolom jika ruang mencukupi.
- Form dapat menggunakan dua kolom apabila tetap nyaman digunakan.

**Mobile (375 px)**
- Gunakan satu kolom.
- Sidebar menggunakan drawer.
- Filter dan form ditumpuk secara vertikal.
- Chart tetap terbaca dan tidak menyebabkan overflow halaman.
- Tombol utama dapat menggunakan lebar penuh.
- Dialog menyesuaikan lebar layar dan tidak terpotong.

### Authentication Layout

Halaman authentication menggunakan pola **Split-screen Authentication** yang berbeda dari layout aplikasi utama.

Pola ini digunakan pada:
- Login.
- Forgot password.
- Reset password.

Authentication Layout tidak menggunakan sidebar maupun topbar dashboard.

**Branding Panel (kiri)**

- Menampilkan logo Danpac dan identitas IGATEHR.
- Memuat headline singkat dan deskripsi pendukung.
- Dapat menampilkan ilustrasi atau visual branding yang relevan.
- Identitas perusahaan dapat ditempatkan pada bagian bawah.
- Konten branding konsisten di seluruh halaman authentication.
- Hindari dekorasi dan konten marketing berlebihan.

**Authentication Panel (kanan)**

- Menampilkan form sesuai halaman yang sedang dibuka.
- Memiliki heading dan deskripsi yang jelas.
- Lebar form dibatasi agar nyaman dibaca.
- Menggunakan spacing yang konsisten.
- Seluruh field dan tombol mengikuti aturan komponen.

**Desktop (1440 px)**
- Menggunakan dua kolom.
- Branding Panel sekitar 55% lebar viewport.
- Authentication Panel sekitar 45%.
- Kedua panel memenuhi tinggi viewport.
- Konten form memiliki lebar maksimum yang terkontrol.

**Tablet (768 px)**
- Dua panel tetap digunakan selama Authentication Panel memiliki lebar yang nyaman.
- Proporsi panel dapat disesuaikan.
- Branding dapat diringkas apabila ruang terbatas.
- Jika dua panel mengganggu kenyamanan form, gunakan satu kolom dengan branding yang diringkas.

**Mobile (375 px)**
- Menggunakan satu kolom.
- Authentication Panel memenuhi lebar layar.
- Branding Panel disembunyikan atau diringkas menjadi identitas logo.
- Padding konten sekitar 20 px.
- Input dan tombol menggunakan lebar penuh.
- Tidak boleh terjadi horizontal overflow.

### Responsive Table

- Jangan menghilangkan informasi penting hanya karena layar kecil.
- Gunakan horizontal scroll pada container tabel jika jumlah kolom terlalu banyak.
- Pastikan horizontal scroll tidak menyebabkan seluruh halaman ikut bergeser.
- Kolom prioritas dan aksi harus tetap mudah ditemukan.
- Jika menggunakan penyederhanaan tampilan, informasi penting tetap harus dapat diakses.

## Ikon dan Aturan Komponen

Gunakan satu keluarga ikon outline yang konsisten dengan ukuran 16, 20, atau 24 px.

- Ikon dekoratif disembunyikan dari pembaca layar.
- Ikon aksi harus memiliki nama aksesibel.
- Tombol memiliki variasi primary, secondary, tertiary, dan danger.
- Input selalu memiliki label.
- Card hanya digunakan untuk mengelompokkan informasi yang bermakna.
- Badge menunjukkan status yang memiliki nama.
- Table menjaga header kolom dan akses terhadap aksi per baris.
- Modal hanya digunakan untuk tugas yang membutuhkan fokus pengguna.

Ukuran ikon tidak sama dengan ukuran area interaksi. Tombol dan kontrol interaktif harus memiliki area klik yang memadai. Target sentuh minimal 44 × 44 px pada perangkat mobile.

Fokus keyboard harus terlihat jelas pada kedua tema.

Detail implementasi komponen dijelaskan dalam [Shared Components](shared-components.md).

## Chart dan Visualisasi Data

Chart harus mengutamakan keterbacaan dan kemudahan memahami informasi.

Setiap chart harus memiliki:
- Judul yang menjelaskan informasi.
- Satuan dan periode apabila tersedia dari data.
- Legenda yang mudah dibaca.
- Tooltip dengan nilai dan satuan yang jelas.
- Fallback tekstual ketika data kosong atau visualisasi tidak dapat ditampilkan.

Aturan tambahan:

- Jangan menjadikan tooltip sebagai satu-satunya sumber informasi.
- Jangan membiarkan legenda menutupi area visualisasi.
- Pastikan label sumbu dan angka tetap terbaca.
- Pada layar kecil, prioritaskan keterbacaan daripada memaksakan semua elemen tampil sekaligus.
- Warna series harus dapat dibedakan pada Light Mode maupun Dark Mode.
- Chart harus menyesuaikan warna teks, grid, tooltip, dan background berdasarkan tema aktif.

Jangan menambahkan metrik atau perhitungan bisnis yang tidak disediakan backend.

## Theme Mode

Aplikasi menyediakan Light Mode dan Dark Mode.

### Pemilihan Tema

Pengguna dapat mengganti tema melalui kontrol pada topbar.

Pilihan tema:
- Light.
- Dark.
- System.

**System** mengikuti preferensi tema perangkat pengguna.

### Perilaku Tema

- Light Mode menjadi tema default apabila pengguna belum memiliki preferensi dan perangkat tidak memberikan preferensi khusus.
- Jika pengguna memilih System, tema mengikuti preferensi perangkat.
- Preferensi tema pengguna disimpan di browser.
- Tema yang dipilih harus tetap konsisten saat berpindah halaman dan memuat ulang aplikasi.
- Perubahan tema berlaku pada seluruh bagian aplikasi tanpa memerlukan reload halaman apabila memungkinkan.
- Komponen yang muncul secara dinamis harus mengikuti tema aktif.
- Tema harus diterapkan secara konsisten pada halaman authentication maupun halaman utama aplikasi.

Jangan menyimpan preferensi tema ke database atau menambahkan endpoint baru. Implementasi tema merupakan tanggung jawab frontend.

### Konsistensi Dark Mode

Dark Mode harus diterapkan pada:
- Background aplikasi dan sidebar.
- Topbar dan navigasi.
- Card dan KPI.
- Form dan seluruh input.
- Table dan pagination.
- Button, badge, dan link.
- Modal dan popover.
- Toast, alert, confirmation, loading, empty, dan error state.
- Chart dan tooltip.
- Dropdown serta komponen interaktif lainnya.
- Branding dan authentication panel.

Tidak boleh ada komponen yang tertinggal menggunakan warna Light Mode ketika Dark Mode aktif.

## Konsistensi

- Pertahankan istilah Bahasa Indonesia yang ringkas dan mudah dipahami.
- Judul halaman, jarak, kontrol, pesan, dan pola state harus konsisten lintas modul.
- Komponen reusable harus mengikuti token design system.
- Light Mode dan Dark Mode harus mempertahankan hierarki visual dan keterbacaan yang setara.
- Hindari penggunaan warna, spacing, radius, dan typography secara acak.
- Jangan menambahkan filter, metrik, atau perhitungan bisnis yang tidak disediakan backend.

Seluruh rekomendasi visual tetap tunduk pada batasan scope proyek dan harus mempertahankan kontrak aplikasi yang sudah tersedia.