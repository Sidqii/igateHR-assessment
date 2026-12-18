# UI States

## Model state

Nama state adalah kategori semantik, bukan state machine framework yang wajib digunakan. Sebuah halaman atau component hanya perlu mengimplementasikan state yang didukung oleh data dan perilakunya.

| State | Panduan |
|---|---|
| Initial | Jangan menampilkan success atau failure yang menyesatkan. Render control yang tersedia. |
| Loading | Jelaskan apa yang sedang dimuat atau diproses dan cegah aksi yang saling bertabrakan. |
| Populated | Tampilkan data source beserta konteks yang relevan. |
| Success | Konfirmasi hasil yang telah selesai tanpa menyatakan bahwa operasi yang belum diketahui telah berhasil. |
| Empty | Jelaskan bahwa tidak ada data dan hindari kesan bahwa kondisi tersebut adalah kegagalan. |
| No match | Jelaskan bahwa filter atau pencarian tidak menemukan data lokal yang cocok. |
| Validation | Hubungkan error dengan field atau aksi yang relevan. Pertahankan input yang valid. |
| Error | Berikan penjelasan ringkas yang dapat ditindaklanjuti jika tersedia. |
| Partial | Identifikasi bagian yang berhasil dimuat dan bagian yang tidak. |
| Disabled | Jelaskan atau tampilkan posisi control disabled secara jelas; jangan menyiratkan bahwa pekerjaan yang tidak tersedia sedang aktif. |

## Loading

- Submit button harus mencegah aksi ganda.
- Regional loading harus lokal pada region yang diperbarui.
- Hindari full-page blocking kecuali seluruh halaman benar-benar tidak dapat digunakan.
- Loading text atau accessible busy state diperlukan untuk operasi yang berlangsung lebih lama daripada satu frame.

**Source Verified - Contoh IGATEHR:** submit login dan form menggunakan loading label serta control disabled; pilihan dependen menggunakan loading text.

## Empty dan no-match

Bedakan:

- tidak ada source data
- tidak ada data di bawah filter saat ini
- pencarian tidak memiliki kecocokan
- data bernilai nol yang valid

**Source Verified - Contoh IGATEHR:** table lokal membedakan text empty umum dan text no-search-match. Lifecycle chart membedakan payload empty dan payload tidak valid.

## Error

Tempelkan feedback error pada operasi atau field yang relevan. Jangan memunculkan detail internal sensitif atau stack trace. Pertahankan data yang aman untuk dipertahankan. Gunakan retry hanya jika kontrak target mendukungnya.

## Success

Gunakan konfirmasi yang singkat dan spesifik. Feedback success sebaiknya dapat ditutup otomatis jika tidak penting atau dapat ditindaklanjuti. Success yang persist dapat menutupi state berikutnya dan sebaiknya digunakan secara terbatas.

**Source Verified - Contoh IGATEHR:** alert success dan info ditutup otomatis setelah periode waktu tertentu; alert error dan validation bersifat persist.

## Validation

Utamakan inline field error yang terhubung dengan field dan ringkasan ringkas untuk beberapa error. Validasi browser native tidak cukup untuk setiap workflow dan mungkin tidak sesuai dengan presentasi custom. Pertahankan pesan validation server dan nilai field.

**Source Verified - Contoh IGATEHR:** error validation server dirender dalam alert stack yang sudah ada.

## Chart dan metrik

Metric harus membedakan:

- nol sebagai nilai nyata
- data tidak tersedia
- kalkulasi atau loading gagal
- data lama atau parsial

Jangan menambah derived metric yang tidak disediakan source.
