## 1. Konteks Proyek

IGATEHR merupakan aplikasi Human Resource Information System (HRIS) yang telah dikembangkan untuk PT DANPACPHARMA.

Proyek ini secara khusus berfokus pada peningkatan tampilan antarmuka dan pengalaman pengguna (UI/UX) dari aplikasi yang sudah ada.

Implementasi backend, proses bisnis, perilaku aplikasi, dan kontrak pertukaran data yang telah berjalan dianggap sebagai ketetapan dan tidak boleh diubah.

Seluruh pengembangan harus mengikuti arsitektur proyek yang sudah ada serta mempertahankan semua fungsionalitas aplikasi.

## 2. Tujuan Utama

Tujuan utama pengembangan adalah meningkatkan kualitas frontend IGATEHR agar memiliki antarmuka yang konsisten, intuitif, responsif, dan mudah dipelihara.

Pengembangan diperbolehkan mencakup perubahan visual secara menyeluruh maupun penyusunan ulang layout frontend yang sudah ada, selama seluruh kontrak backend dan fungsionalitas aplikasi tetap terjaga.

Tujuan proyek ini bukan untuk membangun ulang aplikasi ataupun mengubah proses bisnis yang sudah berjalan.

## 3. Ruang Lingkup yang Diizinkan

Seluruh pekerjaan implementasi wajib berada di dalam direktori `resources/`.

Area yang diperbolehkan meliputi:

### 3.1 Blade Views

Lokasi: `resources/views/`

Aktivitas yang diperbolehkan:

- Merancang ulang layout halaman yang sudah ada.
- Meningkatkan kualitas navigasi, sidebar, header, dan struktur halaman.
- Memperbaiki tampilan form, tabel, card, modal, dan elemen antarmuka lainnya.
- Meningkatkan hierarki visual dan penyusunan informasi.
- Membuat atau meningkatkan reusable Blade components.
- Memperbaiki tampilan responsif.
- Meningkatkan penyajian feedback dan interaksi pengguna.
- Menata ulang file frontend jika diperlukan, selama referensi route dan integrasi backend yang sudah ada tetap valid.

### 3.2 CSS dan Styling

Lokasi: `resources/css/`

Aktivitas yang diperbolehkan:

- Meningkatkan konsistensi visual.
- Membuat atau menyempurnakan design tokens.
- Memperbaiki tipografi, warna, jarak, border, shadow, dan properti visual lainnya.
- Meningkatkan styling responsif.
- Menyempurnakan styling komponen.
- Menghapus styling yang sudah tidak digunakan selama penghapusannya tidak memengaruhi fungsionalitas aplikasi.

### 3.3 JavaScript

Lokasi: `resources/js/`

Aktivitas yang diperbolehkan:

- Meningkatkan interaksi frontend.
- Memperbaiki interaksi modal, dropdown, navigasi, dan form.
- Meningkatkan feedback dan penyajian informasi di sisi frontend.
- Memperbaiki struktur dan pengorganisasian kode JavaScript.
- Menyempurnakan implementasi JavaScript yang sudah ada tanpa mengubah kontrak backend.
- Meningkatkan penyajian chart dengan tetap mempertahankan sumber data dan struktur payload yang sudah digunakan.

### 3.4 Aset Frontend

Lokasi: `resources/`

Aktivitas yang diperbolehkan:

- Menambahkan atau menata aset frontend.
- Meningkatkan penggunaan ikon dan sumber daya visual lainnya.
- Menambahkan aset khusus frontend yang diperlukan untuk mendukung desain antarmuka.

Setiap aset atau dependensi baru harus kompatibel dengan lingkungan proyek yang sudah ada dan tidak boleh mengharuskan perubahan di luar ruang lingkup yang diizinkan.

## 4. Ruang Lingkup yang Dilarang

Direktori dan file berikut berada di luar ruang lingkup pengembangan dan tidak boleh dimodifikasi.

| Area | Batasan |
|---|---|
| `app/` | Tidak boleh mengubah controller, model, middleware, service, job, maupun logika backend. |
| `routes/` | Tidak boleh menambah, menghapus, atau mengubah route. |
| `database/` | Tidak boleh mengubah migration, seeder, skema, maupun struktur database. |
| `config/` | Tidak boleh mengubah konfigurasi aplikasi. |
| `bootstrap/` | Tidak boleh mengubah konfigurasi bootstrap framework. |
| `storage/` | Tidak boleh mengubah penyimpanan aplikasi maupun file runtime yang dihasilkan. |
| `vendor/` | Tidak boleh memodifikasi dependensi vendor. |
| `tests/` | Tidak boleh mengubah implementasi pengujian. |
| Docker dan file deployment | Tidak boleh mengubah konfigurasi infrastruktur maupun deployment. |
| Konfigurasi root proyek | Tidak boleh mengubah Composer, NPM, file environment, maupun konfigurasi root lainnya. |

**Penting:** Daftar di atas bukan berarti area yang tidak tercantum otomatis boleh dimodifikasi. Seluruh perubahan implementasi wajib tetap berada di dalam `resources/`.

Jika suatu pekerjaan membutuhkan perubahan di luar `resources/`, hentikan implementasi dan laporkan kebutuhan tersebut tanpa melakukan perubahan.

## 5. Perlindungan Kontrak Backend

Backend harus diperlakukan sebagai sistem yang tidak boleh diubah (*immutable*).

Seluruh kontrak backend yang sudah ada wajib dipertahankan sebagaimana implementasinya saat ini.

Hal ini mencakup, tetapi tidak terbatas pada:

- URL dan nama route.
- HTTP method.
- Controller action dan perilakunya.
- Variabel backend beserta nama aslinya.
- Nama parameter request.
- Nama field form.
- Nama input dan nilai yang diharapkan.
- Aturan validasi dan respons validasi.
- Struktur dan format response.
- Variabel session dan perilaku autentikasi.
- Perilaku otorisasi dan pembatasan akses berdasarkan role.
- Logika bisnis yang sudah ada.
- Relasi database dan struktur data.
- Endpoint AJAX beserta kontrak request dan response.
- Mekanisme export dan download.

Perubahan frontend harus menyesuaikan diri dengan backend yang sudah ada, bukan sebaliknya.

Jangan mengganti nama, menghapus, menggantikan, atau mengubah interpretasi variabel backend maupun parameter request hanya agar implementasi frontend terlihat lebih rapi.

## 6. Pemeliharaan Fungsionalitas

Seluruh fungsionalitas aplikasi yang sudah ada wajib tetap berjalan setelah peningkatan frontend dilakukan.

Hal ini mencakup:

- Autentikasi dan pengelolaan session.
- Navigasi dan visibilitas menu berdasarkan role.
- Form dan proses pengiriman data yang sudah ada.
- Feedback validasi input.
- Request AJAX dan pemilihan data yang saling bergantung.
- Tabel dan penyajian data.
- Chart dan informasi dashboard.
- Proses operasional absensi.
- Proses evaluasi karyawan.
- Operasional yang berkaitan dengan UMUT.
- Export PDF dan Excel.
- Interaksi modal yang sudah ada.
- Alur kerja aplikasi lainnya.

Tampilan visual dan pengalaman interaksi boleh berubah, tetapi perilaku dasar aplikasi harus tetap konsisten.

Jangan menghapus fitur yang sudah ada hanya karena implementasi atau tampilannya kurang nyaman.

Jika suatu fitur tidak dapat dipertahankan dalam batasan pengembangan frontend saja, laporkan keterbatasannya.

## 7. Area Peningkatan UI/UX

Area berikut menjadi fokus utama pengembangan.

### 7.1 Konsistensi Visual

- Membangun bahasa desain yang konsisten.
- Menggunakan tipografi, warna, spacing, dan styling komponen yang seragam.
- Mempertahankan pola antarmuka yang konsisten di seluruh halaman.

### 7.2 Pengalaman Pengguna

- Meningkatkan kejelasan navigasi.
- Mengurangi kompleksitas visual yang tidak diperlukan.
- Memperbaiki hierarki informasi.
- Membuat setiap tindakan dan hasilnya lebih mudah dipahami.
- Menyediakan tampilan loading, success, error, dan empty state yang jelas jika diperlukan.

### 7.3 Desain Responsif

- Meningkatkan tampilan untuk desktop, tablet, dan perangkat mobile.
- Memastikan form, tabel, navigasi, dan komponen lainnya tetap dapat digunakan pada berbagai ukuran layar.
- Menghindari horizontal overflow dan layout yang rusak.

### 7.4 Komponen Antarmuka

- Meningkatkan tampilan button, input, select, card, table, modal, dropdown, dan notification.
- Menggunakan reusable components ketika struktur, perilaku, dan tanggung jawabnya memang layak untuk diabstraksikan.
- Mempertahankan komponen khusus halaman apabila abstraksi justru menambah kompleksitas yang tidak diperlukan.

### 7.5 Aksesibilitas dan Kemudahan Penggunaan

- Mempertahankan kontras warna dan keterbacaan tipografi.
- Menyediakan label dan status interaksi yang jelas.
- Memastikan elemen interaktif mudah dipahami dan digunakan.
- Tidak hanya mengandalkan warna untuk menyampaikan informasi penting.

## 8. Batasan Implementasi

Sebelum mengimplementasikan fitur atau perubahan desain, Agent wajib:

1. Memeriksa implementasi frontend yang sudah ada.
2. Mengidentifikasi variabel backend, route, dan interaksi yang digunakan oleh halaman terkait.
3. Memahami integrasi frontend dengan backend yang sudah berjalan.
4. Merencanakan perubahan sesuai ruang lingkup yang diizinkan.
5. Memastikan seluruh kontrak dan fungsionalitas yang sudah ada tetap terjaga.

Selama implementasi:

- Jangan membuat variabel backend atau endpoint baru berdasarkan asumsi.
- Jangan mengubah kontrak request maupun response yang sudah ada.
- Jangan menggunakan mock data sebagai pengganti data aplikasi yang sebenarnya.
- Jangan melewati atau mengakali perilaku autentikasi maupun otorisasi.
- Jangan membuat solusi frontend yang mengubah aturan bisnis.
- Jangan memodifikasi file di luar ruang lingkup untuk memaksakan implementasi frontend.

Jika suatu peningkatan membutuhkan perubahan backend, hentikan implementasi dan jelaskan:

- Kebutuhan frontend yang ingin dipenuhi.
- Keterbatasan backend yang menghalangi implementasi.
- Alasan kebutuhan tersebut tidak dapat diselesaikan dalam batasan frontend-only.

Tunggu persetujuan eksplisit sebelum mempertimbangkan perubahan terhadap batasan proyek.

## 9. Validasi dan Kriteria Penerimaan

Peningkatan frontend hanya dapat dianggap selesai apabila:

- Seluruh file yang dimodifikasi berada di dalam `resources/`.
- Seluruh kontrak backend tetap tidak berubah.
- Form yang sudah ada tetap menggunakan nama field dan perilaku pengiriman yang sesuai.
- Integrasi AJAX yang sudah ada tetap berfungsi.
- Mekanisme export dan download tetap berfungsi.
- Perilaku berdasarkan role tetap terjaga.
- Antarmuka hasil pengembangan bersifat responsif.
- Tidak ada fungsionalitas lama yang terhapus secara tidak sengaja.
- Implementasi mengikuti standar pengkodean yang ditetapkan dalam `agents.md`.
- Setiap fungsionalitas yang belum terverifikasi atau keterbatasan yang diketahui dilaporkan secara jelas.

## 10. Hubungan dengan AGENTS.md

Dokumen ini mendefinisikan ruang lingkup dan batasan pengembangan frontend IGATEHR.

Sementara itu, `agents.md` mendefinisikan prinsip pengkodean, standar implementasi, preferensi arsitektur, dan metode kerja yang wajib diikuti Agent.

Kedua dokumen wajib dipatuhi secara bersamaan.

Jika suatu pendekatan implementasi bertentangan dengan ruang lingkup ini, maka ketentuan ruang lingkup harus diutamakan dibandingkan kemudahan implementasi.

---

## Aturan Utama Pengembangan

**Tingkatkan frontend. Pertahankan backend.**

Agent bertanggung jawab mengimplementasikan peningkatan frontend sekaligus menjaga integritas aplikasi yang sudah ada.

Backend bukan bagian dari penugasan pengembangan ini dan wajib dibiarkan tanpa perubahan.