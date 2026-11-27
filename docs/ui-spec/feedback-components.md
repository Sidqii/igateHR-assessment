# Custom Feedback Components

SweetAlert dan native browser popup bukan pola UI untuk implementasi baru. Seluruh feedback menggunakan komponen custom yang mengikuti [Design System](design-system.md), mendukung Light Mode dan Dark Mode, serta menggunakan teks Bahasa Indonesia yang singkat dan jelas.

Setiap feedback harus memiliki indikator visual dan informasi tekstual. Jangan mengandalkan warna atau ikon saja.

## Toast

Variasi: success, error, warning, dan info.

Struktur:
- Ikon atau indikator status.
- Pesan singkat.
- Tombol tutup opsional.

Digunakan untuk hasil singkat yang tidak membutuhkan keputusan pengguna.

Penempatan:
- Desktop: kanan atas, di bawah topbar.
- Mobile: bagian atas dengan lebar viewport dikurangi margin aman.

Perilaku:
- Success dan info: durasi rekomendasi 5 detik.
- Warning dan error biasa: durasi rekomendasi 8 detik.
- Error penting atau yang membutuhkan tindak lanjut: tetap ditampilkan sampai ditutup pengguna.
- Toast tidak boleh menutupi aksi utama atau informasi penting.
- Pengguna dapat menutup toast secara manual.
- Toast error untuk masalah yang memengaruhi form atau section harus disertai feedback pada konteks terkait, bukan hanya toast.

Accessibility:
- Gunakan `role="status"` untuk informasi dan keberhasilan.
- Gunakan `role="alert"` untuk error yang benar-benar mendesak.
- Tombol close memiliki accessible name.
- Toast tidak boleh mengambil atau memindahkan fokus secara otomatis.

## Inline Alert

Variasi: info, success, warning, dan error.

Struktur:
- Ikon atau indikator status.
- Judul atau pesan.
- Aksi opsional jika relevan.

Diletakkan dekat section atau form yang terdampak.

Perilaku:
- Tetap tampil sampai kondisi terselesaikan atau pengguna menutupnya apabila memang dapat di-dismiss.
- Aksi hanya ditampilkan jika tersedia dan relevan.
- Pada mobile menggunakan lebar penuh.
- Error validasi field tetap ditampilkan melalui inline validation, bukan hanya alert umum.

Accessibility:
- Gunakan `role="alert"` untuk error penting.
- Gunakan `aria-live="polite"` untuk update biasa.
- Jangan mengumumkan pesan yang sama berulang kali tanpa perubahan kondisi.

## Confirmation Dialog

Digunakan untuk tindakan yang memiliki konsekuensi penting atau sulit dibatalkan, seperti logout atau tindakan destruktif.

Struktur:
- Judul yang menjelaskan tindakan.
- Deskripsi konsekuensi yang spesifik.
- Tombol sekunder untuk batal.
- Tombol primary atau destructive untuk melanjutkan.

Perilaku:
- Default fokus diarahkan ke tombol batal.
- Escape membatalkan dialog apabila aman.
- Fokus terperangkap selama dialog terbuka.
- Fokus dikembalikan ke elemen pemicu setelah dialog ditutup.
- Background tidak dapat diinteraksikan selama dialog terbuka.
- Tombol tindakan harus menggunakan label spesifik, seperti "Hapus data" atau "Keluar", bukan sekadar "Ya".
- Jika tindakan sedang diproses, tombol tidak boleh memicu aksi berulang.
- Jangan menutup dialog ketika proses belum selesai tanpa penanganan yang sesuai.
- Jika ada perubahan yang belum disimpan, berikan konfirmasi sebelum meninggalkan proses.

Pada mobile, dialog memiliki margin aman dan tombol dengan area sentuh yang memadai.

Confirmation dialog tidak boleh menggantikan validasi.

## Inline Validation

Error ditampilkan secara spesifik di bawah input yang bermasalah.

Perilaku:
- Setiap pesan terhubung dengan input melalui `aria-describedby`.
- Input invalid menggunakan `aria-invalid`.
- Validasi dapat muncul setelah submit atau interaksi yang sesuai.
- Ketika server menolak input, tampilkan error backend pada field terkait.
- Nilai input yang masih valid tetap dipertahankan.
- Untuk banyak error, ringkasan form dapat ditampilkan.
- Fokus diarahkan ke ringkasan atau input pertama yang bermasalah sesuai kebutuhan.

Validasi tidak boleh hanya menggunakan border atau warna.

Jangan mengubah aturan validasi backend melalui frontend. Frontend hanya menyampaikan hasil validasi yang tersedia dan memberikan bantuan interaksi.

## Loading Indicator

Variasi:
- Inline spinner untuk aksi atau proses singkat.
- Section/page skeleton untuk pemuatan konten.
- Progress indicator apabila progres aktual tersedia.

Perilaku:
- Hanya digunakan untuk proses asynchronous yang benar-benar berlangsung.
- Sertakan label status seperti "Memuat divisi..." atau "Menyimpan...".
- Gunakan `aria-busy="true"` pada area yang sedang diproses.
- Nonaktifkan hanya kontrol yang terkait dengan proses tersebut.
- Busy state mempertahankan ukuran komponen agar layout tidak berubah secara tiba-tiba.
- Skeleton hanya digunakan ketika struktur konten yang akan ditampilkan sudah diketahui.
- Jangan menampilkan persentase atau progres yang tidak tersedia dari proses sebenarnya.
- Hindari spinner tanpa keterangan untuk proses yang berlangsung lama.
- Jangan membuat loading palsu untuk konten yang sudah dirender oleh server.

Pada request yang bergantung pada pilihan sebelumnya:
- Reset state pilihan turunan ketika pilihan induk berubah.
- Abaikan response dari request lama yang sudah tidak relevan.
- Jangan menampilkan hasil request lama sebagai hasil pilihan terbaru.

## Empty State

Variasi:
- No data.
- No search result.
- No available option.

Struktur:
- Judul yang menjelaskan kondisi.
- Keterangan tambahan jika diperlukan.
- Aksi opsional hanya jika memang tersedia.

Contoh:
- "Belum ada data absensi untuk filter ini."
- "Tidak ada karyawan aktif di divisi ini."
- "Tidak ditemukan karyawan yang sesuai pencarian."

Perilaku:
- Bedakan data kosong, hasil pencarian kosong, dan pilihan yang tidak tersedia.
- Nilai nol adalah data valid, bukan empty state.
- Jangan menampilkan angka, chart, atau data dummy untuk mengisi kondisi kosong.
- Jangan menyarankan tindakan yang tidak dapat dilakukan pengguna.
- Pada mobile, gunakan susunan vertikal dan lebar yang menyesuaikan layar.

## Error State

Variasi:
- Section/request error.
- Form submission error.
- Page-level error.

Struktur:
- Pesan yang menjelaskan apa yang gagal.
- Keterangan singkat jika diperlukan.
- Aksi pemulihan apabila tersedia.

Perilaku:
- Jelaskan kegagalan tanpa menampilkan detail teknis atau informasi sensitif.
- Tampilkan error sedekat mungkin dengan konteks yang terdampak.
- Tombol coba lagi hanya ditampilkan jika operasi yang sama aman dan benar-benar dapat diulang.
- Jangan mengulang operasi yang berpotensi menyebabkan duplikasi atau efek samping tanpa mekanisme yang sesuai.
- Pertahankan input pengguna ketika memungkinkan.
- Page-level error tidak boleh menghilangkan seluruh navigasi jika navigasi masih dapat digunakan.

Pada mobile, error state menggunakan lebar penuh dan tetap mudah dibaca.

Jangan menggunakan `alert()`, `confirm()`, `prompt()`, atau SweetAlert untuk implementasi feedback baru.

## Theme dan Accessibility

Seluruh feedback harus mendukung Light Mode dan Dark Mode.

- Gunakan token warna semantic dari Design System.
- Pastikan teks, ikon, border, backdrop, dan focus state terbaca pada kedua tema.
- Jangan menggunakan warna sebagai satu-satunya indikator status.
- Fokus keyboard harus terlihat.
- Status penting harus dapat diumumkan kepada screen reader.
- Hindari animasi yang berlebihan dan hormati preferensi reduced motion.
- Target sentuh tombol interaktif minimal 44 × 44 px pada mobile.

Seluruh komponen feedback harus mempertahankan kontrak aplikasi dan tidak menambahkan endpoint, validasi, atau business logic baru.