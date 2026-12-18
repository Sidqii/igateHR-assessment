# Panduan Adaptasi

Gunakan basis pengetahuan ini sebagai standar acuan untuk frontend design dan engineering. Dokumen ini bukan resep migrasi dan bukan kewajiban untuk menyalin implementasi source.

## Alur kerja agent yang wajib diikuti

1. **Audit proyek target.** Periksa framework, component yang ada, style, routing, state, asset, dan setup pengujian.
2. **Identifikasi kontrak.** Pertahankan route, bentuk request dan response, field, authentication, authorization, serta perilaku server-rendered yang sudah ada kecuali ada persetujuan perubahan secara eksplisit.
3. **Petakan tujuan kualitas ke pola yang ada.** Pilih prinsip dan pola yang menyelesaikan masalah target dengan perubahan paling kecil.
4. **Adaptasi, jangan menyalin.** Terjemahkan peran token dan tanggung jawab component ke convention proyek target. Jangan menyalin nama proyek, domain bisnis, route, selector, atau struktur payload.
5. **Verifikasi implementasi.** Uji perilaku dan presentasi untuk framework target serta viewport yang benar-benar didukung proyek.
6. **Laporkan bukti.** Pisahkan perilaku Source Verified, perilaku Runtime Verified, convention proyek, Recommendation, dan hal yang belum diketahui.

## Urutan prioritas

Saat menerapkan basis pengetahuan ini, gunakan urutan prioritas berikut:

1. Fungsionalitas target yang sudah ada serta persyaratan bisnis.
2. Arsitektur target beserta kontrak teknis yang sudah berlaku.
3. Prinsip UX, Accessibility, dan usability.
4. Pola reusable dari basis pengetahuan ini.
5. Contoh implementasi spesifik IGATEHR.

Pola referensi tidak boleh menggantikan fungsi, persyaratan bisnis, arsitektur, atau kontrak proyek target. Contoh Source Verified tetap berupa bukti implementasi pada IGATEHR dan bukan asumsi bahwa pola yang sama sudah tersedia pada target. Sebuah Recommendation tetap merupakan Recommendation sampai diimplementasikan dan diverifikasi pada proyek target.

## Batas adaptasi

Saat melakukan adaptasi:

- Petakan peran visual seperti canvas, surface, text, border, dan semantic state ke mekanisme design token proyek target.
- Buat ulang perilaku component dengan menggunakan kemampuan native framework atau platform.
- Pertahankan data milik server dan batas authorization.
- Simpan code spesifik framework dalam contoh implementasi yang diberi label jelas.
- Hapus terminologi spesifik domain sebelum menerapkan panduan pada produk lain.
- Hentikan dan laporkan jika proyek target tidak dapat mendukung perubahan dalam ruang lingkup frontend.

## Output minimum audit

Sebelum implementasi, pastikan telah ditetapkan:

- Framework dan build tool yang didukung.
- Batas component yang sudah ada.
- Mekanisme tipografi, token, dan theme yang sudah ada.
- Struktur navigasi dan responsive.
- Data state yang tersedia untuk UI.
- Perilaku Loading State, Validation State, Empty State, Error State, Success State, dan confirmation yang sudah ada.
- Constraint keyboard, focus, dialog, table, chart, dan perangkat mobile.
- Test atau command validasi yang relevan.

## Validasi visual

Gunakan proses visual validation yang tersedia pada proyek target, tanpa mengharuskan tool atau framework tertentu:

- Ambil tangkapan layar sebelum dan sesudah pada halaman serta state yang dipengaruhi perubahan.
- Verifikasi tampilan pada viewport desktop, tablet, dan mobile yang memang didukung proyek.
- Periksa overflow, lebar konten, pemotongan teks, wrapping, dan konsistensi jarak.
- Periksa tema light dan dark bila proyek mendukung keduanya.
- Verifikasi state component yang relevan, termasuk default, hover, focus, loading, disabled, validation, empty, error, dan success.
- Bandingkan area yang tidak berubah untuk memastikan tidak ada regresi visual yang tidak disengaja.

Prioritaskan pemeriksaan pada ukuran dan browser yang menjadi baseline proyek. Gunakan test otomatis atau tool tangkapan layar hanya jika proyek sudah menyediakan atau mengizinkannya.
