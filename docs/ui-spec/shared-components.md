# Shared Components

Semua komponen mengikuti [Design System](design-system.md), mendukung Light Mode dan Dark Mode, serta mengikuti aturan aksesibilitas keyboard dan [Feedback Components](feedback-components.md).

Dokumen ini menjelaskan tanggung jawab, perilaku, dan state komponen. Ini merupakan spesifikasi, bukan implementasi.

## Komponen

| Komponen | Tanggung Jawab, Data, dan Interaksi |
|---|---|
| Button | Primary untuk aksi utama, secondary untuk alternatif, tertiary untuk aksi ringan, dan danger untuk aksi destruktif. Label menggunakan kata kerja yang jelas. Mendukung state default, hover, focus, disabled, dan busy. Busy mempertahankan ukuran komponen serta mencegah aksi ganda. Target sentuh minimal 44 × 44 px pada mobile. |
| Text Input / Select / Date | Label selalu terlihat, hint dan error terhubung secara programatik, serta nilai input lama dari server tetap dipertahankan sesuai perilaku yang tersedia. Required harus jelas. Mendukung state default, focus, filled, disabled, invalid, dan loading apabila diperlukan. Read-only hanya digunakan jika sesuai kebutuhan. Hidden field hanya digunakan untuk mempertahankan kontrak yang memang sudah ada. Date range tetap menggunakan dua nilai (`tgl_awal`, `tgl_akhir`) apabila nama tersebut terkonfirmasi pada implementasi backend. Jangan mengubah format atau nama field tanpa verifikasi. |
| Card / Section | Mengelompokkan satu tujuan atau kumpulan informasi terkait. Memiliki heading jelas dan padding konsisten. Hindari penumpukan card dekoratif. KPI card memuat label, angka, unit, dan konteks yang memang disediakan. |
| Badge | Menampilkan status singkat dengan teks. Mendukung semantic success, warning, danger, info, dan neutral. Warna bukan satu-satunya penanda status. |
| Table | Header kolom semantik, nama aksi per baris jelas, dan perubahan sorting diumumkan kepada pembaca layar. Search dan pagination mengikuti sumber lokal yang tersedia. Mendukung state populated, empty, no match, dan error secara terpisah. Pada mobile, horizontal scroll hanya berlaku pada container tabel dan tidak menghilangkan field backend. |
| Modal | Digunakan untuk edit UMUT atau aksi terfokus. Memiliki judul, konten/form, cancel, dan save jika diperlukan. Mendukung focus trap, fokus awal yang tepat, pengembalian fokus setelah ditutup, serta Escape apabila aman. Background tidak dapat diinteraksikan selama modal terbuka. Jika terdapat perubahan yang belum disimpan, berikan konfirmasi sebelum menutup. Mendukung busy saat penyimpanan. Pada mobile, modal menyesuaikan layar dan dapat hampir full-screen. |
| Chart | Menampilkan judul, data aktual, label, legenda, tooltip yang terbaca, dan ringkasan tekstual. Empty dan zero dibedakan. Warna bukan satu-satunya pembeda series. Mendukung tema aktif, termasuk background, label, grid, dan tooltip. Sumber ApexCharts yang ada dipertahankan kecuali ada keputusan terpisah. |
| Navigation Item | Mengarah ke tujuan route nyata. Mendukung active, expanded, dan current state. Visibilitas berdasarkan role mengikuti otorisasi backend. Tidak ada tujuan akhir `#`. |
| Search / Pagination | Search, sorting, dan pagination dilakukan secara lokal apabila memang disediakan plugin atau implementasi yang tersedia. Tampilkan jumlah data hanya jika sumber informasinya tersedia. Jangan mengubah mekanisme menjadi server-side tanpa dukungan backend. |
| Authentication Layout | Mengatur struktur Split-screen Authentication dengan Branding Panel dan Authentication Panel. Digunakan bersama oleh halaman login, forgot password, dan reset password. Branding Panel mempertahankan identitas Danpac dan IGATEHR, sedangkan Authentication Panel menampilkan konten form sesuai halaman. Mendukung responsive layout dan Light/Dark Mode. Tidak menangani autentikasi, validasi, maupun business logic. |

## Authentication Layout

Authentication Layout merupakan pola layout reusable khusus halaman autentikasi.

Struktur terdiri dari:

**Branding Panel**
- Menampilkan logo Danpac dan identitas IGATEHR.
- Memuat headline dan deskripsi singkat.
- Dapat menampilkan ilustrasi atau visual branding.
- Mempertahankan identitas visual yang sama pada seluruh halaman autentikasi.

**Authentication Panel**
- Menjadi tempat konten halaman autentikasi.
- Menampilkan heading, deskripsi, form, dan feedback sesuai kebutuhan halaman.
- Lebar form dibatasi agar nyaman dibaca.
- Menggunakan spacing dan komponen form dari Design System.

### Perilaku Layout

- Login, forgot password, dan reset password menggunakan struktur layout yang sama.
- Perpindahan halaman tidak mengubah identitas dan struktur Branding Panel.
- Konten Authentication Panel berubah mengikuti halaman yang sedang dibuka.
- Tidak menggunakan sidebar maupun topbar dashboard.
- Pada desktop menggunakan dua kolom dengan proporsi rekomendasi sekitar 55:45.
- Pada tablet, proporsi dapat disesuaikan atau branding diringkas apabila ruang tidak mencukupi.
- Pada mobile, Authentication Panel menggunakan satu kolom dan Branding Panel disembunyikan atau diringkas menjadi identitas logo.

Authentication Layout hanya mengatur presentasi dan struktur halaman. Seluruh route, request, response, validasi, dan mekanisme autentikasi tetap mengikuti implementasi backend yang tersedia.

## Theme Support

Seluruh komponen wajib mendukung Light Mode dan Dark Mode.

- Gunakan design token untuk warna background, teks, border, dan semantic state.
- Hindari hardcoded color yang menyebabkan komponen tertinggal pada tema tertentu.
- Hover, focus, disabled, selected, dan invalid state harus tetap terlihat pada kedua tema.
- Pastikan kontras teks, ikon, border, dan elemen interaktif tetap memadai.
- Komponen yang dimuat secara dinamis harus mengikuti tema aktif.

Tidak boleh ada komponen yang hanya berfungsi dengan baik pada salah satu tema.

## Responsive dan Accessibility

Seluruh komponen harus mengikuti breakpoint dan aturan responsive pada [Design System](design-system.md).

- **1440 px:** layout penuh dan proporsi komponen sesuai kebutuhan.
- **768 px:** komponen dapat melakukan wrap atau menggunakan dua kolom jika tetap terbaca.
- **375 px:** layout ditumpuk, kontrol menyesuaikan lebar layar, dan interaksi tetap nyaman.

Aturan aksesibilitas:

- Fokus keyboard harus terlihat.
- Input memiliki label programatik.
- Ikon aksi memiliki nama aksesibel.
- Status dan perubahan penting dapat dibaca screen reader.
- Target sentuh minimal 44 × 44 px pada mobile.
- Kontras mengikuti persyaratan Design System.
- Jangan mengandalkan warna atau tooltip sebagai satu-satunya sumber informasi.

Authentication Layout juga harus memperhatikan urutan pembacaan screen reader, fokus keyboard, dan keterbacaan konten pada kedua tema.

Komponen harus mempertahankan fungsi dan kontrak aplikasi yang sudah tersedia. Jangan menambahkan field, endpoint, atau business logic baru hanya untuk memenuhi kebutuhan tampilan.