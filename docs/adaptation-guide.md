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

- Fungsionalitas dan kontrak yang sudah ada pada proyek target memiliki prioritas di atas contoh dalam basis ini.
- Prinsip universal memiliki prioritas di atas detail implementasi.
- Contoh Source Verified dapat menjadi acuan solusi, bukan asumsi bahwa pola tersebut sudah ada pada target.
- Sebuah Recommendation tetap merupakan Recommendation sampai diimplementasikan dan diverifikasi pada proyek target.
- Jangan membuat endpoint, field, kemampuan framework, fitur Accessibility, atau perilaku yang tidak tersedia secara asumtif.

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
