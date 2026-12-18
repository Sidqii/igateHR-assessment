# Components

## Kontrak component

Spesifikasi component sebaiknya mendefinisikan:

- tanggung jawab
- input wajib dan opsional
- variasi
- state
- perilaku event atau slot
- Accessibility
- perilaku responsive
- referensi implementasi spesifik framework

Jangan membuat property yang tidak ada pada implementasi target.

## Component reusable yang memiliki bukti source

### Judul halaman

Menampilkan eyebrow, title, description, dan aksi opsional. Source menggunakan markup page-heading secara konsisten untuk halaman server-rendered.

**Source Verified:** struktur utama terdiri atas area copy dan area aksi; pada viewport kecil, area aksi mengambil lebar penuh.

### Button

**Source Verified:** variasi yang tersedia meliputi primary/interactive, line/secondary, ink, green, danger, small, dan wide. State yang tersedia meliputi default, hover, focus-visible, disabled, dan loading.

Tombol loading menampilkan spinner, sedangkan submit login menonaktifkan tombol dan menetapkan `aria-busy="true"`.

**Recommendation:** pemetaan lintas proyek dapat menggunakan primary, secondary, tertiary, destructive, dan busy. Sesuaikan nama variasi dengan system target.

### Kontrol form

**Source Verified:** text input, select, textarea, date grid, checkbox control, label, hint, dan field error menggunakan CSS bersama. Focus menggunakan border dan ring; control disabled menggunakan state netral.

Label harus tetap terlihat. Field wajib tidak boleh hanya dibedakan dengan warna. Inline error harus terhubung dengan field jika didukung framework.

### Card dan panel

Gunakan card atau panel hanya untuk mengelompokkan satu tujuan yang koheren atau informasi yang saling berkaitan. Hindari nested card dekoratif. Struktur page, panel, dan metric harus memiliki heading yang jelas dan copy pendukung yang ringkas.

### Table

**Source Verified:** pencarian lokal, sorting, pagination, pemilihan page size, dan perilaku export diimplementasikan dengan JavaScript. Page size adalah `10`, `25`, `50`, atau `100`. Header sorting dapat dioperasikan dengan pointer maupun keyboard dan memunculkan `aria-sort`. Pagination menampilkan jumlah hasil secara live serta label yang dapat diakses. Table lebar menggunakan container overflow lokal.

Untuk proyek target, perilaku lokal hanya sesuai jika data benar-benar berada di client. Jangan mengubah data server-paginated menjadi client pagination secara otomatis.

### Modal dan dialog

**Source Verified:** `<dialog>` native digunakan untuk confirmation dan alur edit. Confirmation memiliki judul, deskripsi, tombol cancel dan accept, serta mengembalikan focus ke trigger setelah ditutup. Control dikunci saat pengiriman berlangsung dan Escape tidak menutup dialog pada proses tersebut.

Dialog membutuhkan title, tujuan yang jelas, initial focus, perilaku cancel, perilaku busy, dan pemulihan focus yang dapat diprediksi.

### Toast dan alert

**Source Verified:** feedback session server dan validation dirender dalam alert stack tetap. Toast success/info ditutup otomatis; alert error dan validation bersifat persist sampai ditutup. Timer dapat dijeda saat hover atau focus.

Toast tidak boleh menghalangi control penting. Inline alert tetap ditempatkan dekat konteks halaman atau form yang relevan.

### Dropdown dan profile menu

**Source Verified:** profile menu memunculkan `aria-expanded`, ditutup saat terjadi outside click atau Escape, dan mengembalikan focus ke trigger setelah Escape. Control profile khusus mobile juga diimplementasikan.

### Chart

Chart merupakan tanggung jawab component yang mengelola canvas, validasi payload, pembaruan theme, fallback empty/error, dan lifecycle cleanup. Informasi tekstual tidak boleh hanya bergantung pada tooltip atau warna.

**Source Verified:** Chart memvalidasi kategori dan series, menampilkan fallback untuk payload kosong atau tidak lengkap, memperbarui tema, dan menghancurkan instance yang tidak terhubung atau kedaluwarsa.

## Tabel state dan variasi

| Component | State atau variasi Source Verified |
|---|---|
| Button | default, hover, focus-visible, disabled, loading, danger |
| Form | default, filled, focus, disabled, validation error |
| Alert | success, error, persistent validation, dismissible |
| Dialog | open, cancel, submit busy, close, focus restoration |
| Table | populated, search no-match, empty, sorted, paginated |
| Chart | payload, empty, invalid, render error, theme update |
| Navigation | default, active, expanded/collapsed, mobile open |

State yang tidak diimplementasikan pada source tetap merupakan Recommendation kecuali diverifikasi secara independen.
