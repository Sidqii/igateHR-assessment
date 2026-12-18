# Pola Frontend

## Kerangka aplikasi

Gunakan satu shell untuk halaman aplikasi: navigasi utama yang persist atau dapat diciutkan, account control, metadata workspace, konten utama, dan footer. Pisahkan Authentication dalam shell tersendiri.

**Source Verified - Contoh IGATEHR:** aplikasi menggunakan shell berbasis header, area profile desktop, navigasi mobile yang responsive, dan workspace terpusat.

## Navigasi responsive

Pertahankan destination dan aturan role yang sama pada desktop maupun mobile. Navigasi desktop dapat dibuat lebih ringkas atau beralih menjadi drawer/mobile menu. State saat ini harus eksplisit dan direpresentasikan secara programatik dengan `aria-current="page"`.

Jangan membiarkan placeholder link menjadi target navigasi. Arahkan ke destination nyata yang sudah ada atau tampilkan unavailable state yang jujur hanya jika proyek target mengizinkannya.

## Composition halaman

1. Page heading: tujuan dan konteks.
2. Ringkasan utama: metric atau hasil utama.
3. Panel konten terkait.
4. Detail sekunder atau record pendukung.
5. Aksi dan feedback.

Gunakan pola dashboard atau ringkasan hanya jika konten memang berorientasi ringkasan. Jangan memaksa setiap halaman operasional menjadi card grid.

## Alur form

- Kirim kontrak server yang sudah ada tanpa perubahan.
- Pertahankan nilai setelah validation gagal.
- Tampilkan inline field error di dekat field.
- Nonaktifkan atau tandai aksi submit saat proses berlangsung.
- Cegah pengiriman ganda.
- Kembalikan focus atau sediakan navigasi yang jelas setelah alur gagal atau berhasil.
- Reset pilihan turunan secara sengaja ketika pilihan induk berubah.

**Source Verified - Contoh IGATEHR:** submit login menetapkan `aria-busy`, menonaktifkan button, menampilkan spinner/loading label, dan mengembalikan state pada `pageshow`.

## Pilihan dependen

Untuk opsi dependen:

1. Reset dan nonaktifkan control downstream ketika induk berubah.
2. Tampilkan loading atau prompt pemilihan yang eksplisit.
3. Isi pilihan downstream dari kontrak yang sudah ada.
4. Tangani response empty dan error secara terpisah.
5. Lindungi UI dari response async yang sudah kedaluwarsa jika implementasi memungkinkan.

**Source Verified - Contoh IGATEHR:** source memuat divisi dan karyawan dengan kontrak request yang ada serta menampilkan text loading, empty, dan error.

**Belum diverifikasi:** mekanisme pengendalian race untuk request yang saling tumpang tindih tidak terbukti pada source dan tidak boleh diperlakukan sebagai fitur yang sudah diimplementasikan.

## Tabel data

- Gunakan header semantik dan aksi per baris.
- Pertahankan filtering dan sorting sesuai mekanisme kepemilikan data yang sebenarnya.
- Tampilkan jumlah hasil dan posisi halaman.
- Bedakan no-match state dari Empty State umum.
- Batasi horizontal overflow pada area table.
- Pertahankan sorting melalui keyboard dan control halaman yang dapat diakses.

**Source Verified - Contoh IGATEHR:** source mendukung pencarian lokal, sorting, pagination, dan export dengan page size 10/25/50/100.

## Chart dan ringkasan

Pasangkan ringkasan visual dengan text yang dapat diakses. Validasi bentuk payload sebelum rendering. Perlakukan category yang hilang, series yang tidak cocok, dan seluruh data bernilai null sebagai Empty State atau Error State yang berbeda atau eksplisit jika implementasi dapat membedakannya.

**Source Verified - Contoh IGATEHR:** lifecycle chart memvalidasi payload, memperbarui theme, mendeteksi elemen yang terlepas, dan menghancurkan instance yang sudah kedaluwarsa.

## Konfirmasi

Gunakan confirmation untuk aksi destruktif atau konsekuensial, bukan untuk setiap aksi rutin. Nyatakan konsekuensinya dan gunakan label penerimaan yang jelas, positif, atau destruktif. Cancel sebaiknya menjadi initial focus yang aman. Submit harus mencegah aksi ganda dan menonaktifkan penutupan sampai aman dilakukan.

**Source Verified - Contoh IGATEHR:** dialog confirmation native digunakan untuk aksi konsekuensial berbasis navigasi.

## Feedback request async

Tampilkan loading hanya untuk operasi yang benar-benar memiliki fase async. Pertahankan konten berguna sebelumnya jika memungkinkan. Jangan menampilkan success sampai request atau server redirect selesai. Error harus spesifik dan dapat ditindaklanjuti jika kontrak menyediakan pesan.
