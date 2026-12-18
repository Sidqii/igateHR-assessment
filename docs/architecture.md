# Frontend Architecture

## Profil teknologi yang memiliki bukti source

Implementasi yang diaudit menggunakan:

- Blade view yang dirender oleh server
- integrasi Laravel dan Vite
- Tailwind CSS 4 dan custom CSS module
- vanilla JavaScript module
- ApexCharts
- `<dialog>` native
- perilaku table lokal yang diimplementasikan dengan JavaScript
- Axios untuk bootstrap request layer

Profil ini merupakan contoh referensi. Basis pengetahuan ini bukan kewajiban untuk mengadopsi teknologi tersebut.

## Pola struktur

Frontend yang maintainable memisahkan:

- entry point dan setup aplikasi
- layout dan application shell
- reusable component
- composition khusus halaman
- module interaksi
- module presentasi
- request/service adapter
- chart/config module
- design token dan responsive style

Gunakan terminologi dan organisasi native target. Kedalaman folder harus mencerminkan tanggung jawab, bukan sebuah template.

## Bukti organisasi IGATEHR

- Blade view menyusun layout dan component.
- CSS custom diimpor melalui application stylesheet terpusat.
- JavaScript setup module mendaftarkan navigasi, feedback, table, form, chart, dan perilaku halaman.
- Chart module memisahkan lifecycle, parsing payload, konfigurasi, theme, dan opsi halaman.
- Request service code mengadaptasi kontrak server yang sudah ada.

Detail ini menjelaskan contoh implementasi dan dapat berbeda secara signifikan pada React, Vue, Angular, situs statis, atau proyek server-rendered lain.

## Titik masuk dan lifecycle

Inisialisasi shared behavior satu kali saat application startup. Module khusus halaman harus dibatasi pada elemen halaman atau framework lifecycle hook. Bersihkan dynamic instance saat node dihapus atau navigasi menghentikannya.

**Source Verified - Contoh IGATEHR:** instance chart dilacak, diperbarui saat theme berubah, dihancurkan saat terlepas, dan diawasi untuk perubahan payload.

## Kepemilikan data

Data hasil server-rendering sebaiknya tetap dirender oleh server kecuali arsitektur target sengaja memindahkannya ke client. Client state tidak boleh menjadi second source of truth bagi nilai milik server.

Table state lokal sesuai untuk baris yang berada di client. Server pagination dan filtering memerlukan kontrak yang kompatibel.

## Batas request

Request adapter sebaiknya:

- mempertahankan endpoint dan nama payload yang ada
- memunculkan Loading State dan Error Handling secara eksplisit
- mem-parsing dan memvalidasi data secara disengaja
- tidak mengasumsikan bentuk response
- menghindari pembaruan UI yang sudah kedaluwarsa jika response async dapat mengalami race

## Pemeriksaan maintainability

Sebelum mengubah atau menghapus code:

- telusuri setiap selector dan framework hook
- periksa variasi desktop, mobile, dan theme
- verifikasi preservasi route dan kontrak
- verifikasi perilaku keyboard
- jalankan test/build command relevan yang paling kecil
- hapus code usang hanya setelah penggunaan dikonfirmasi
