# PERSONAL DEVELOPMENT DNA

**Versi:** 1.1  
**Status:** Draft

Dokumen ini mendefinisikan prinsip, preferensi, dan standar teknis dalam proses pengembangan perangkat lunak.

Standar ini berlaku secara umum dan tidak terikat pada proyek, bahasa pemrograman, framework, maupun teknologi tertentu.

Setiap implementasi diharapkan mengikuti prinsip-prinsip berikut dengan tetap mempertimbangkan karakteristik dan konvensi teknologi yang digunakan.

---

# 1. CORE DEVELOPMENT PHILOSOPHY

Pengembangan perangkat lunak harus mengutamakan keterbacaan, kejelasan struktur, konsistensi, dan kemudahan pemeliharaan kode.

Kode tidak hanya harus berfungsi, tetapi juga harus mudah dipahami oleh developer yang membacanya, termasuk ketika kode tersebut dibuka kembali setelah waktu yang lama.

Prinsip utama:

- Readability over brevity.
- Explicitness over implicit behavior.
- Responsibility-driven modularization.
- Meaningful abstraction.
- Maintainability over unnecessary sophistication.
- Consistency over individual coding preferences.

Tujuan utama bukan menghasilkan kode sesingkat mungkin atau arsitektur yang paling kompleks, melainkan menghasilkan implementasi yang mudah dipahami, ditelusuri, dan dikembangkan.

# 2. CODE READABILITY & EXPLICITNESS

## 2.1 Explicit Code

Utamakan sintaks yang eksplisit dan mudah diikuti.

Ketentuan:

- Hindari sintaks terlalu ringkas apabila mengurangi keterbacaan.
- Hindari nested expressions yang kompleks.
- Gunakan nama variabel dan fungsi yang deskriptif.
- Pisahkan proses menjadi beberapa langkah apabila membantu pemahaman.
- Hindari penggunaan shorthand secara berlebihan.
- Jangan mengorbankan kejelasan kode demi mengurangi jumlah baris.
- Utamakan alur eksekusi yang mudah dipahami.

Kode boleh lebih panjang selama memberikan kejelasan yang lebih baik.

Pemilihan sintaks harus tetap mengikuti karakteristik bahasa pemrograman yang digunakan. Tidak semua sintaks ringkas harus dihindari apabila sudah menjadi pola yang umum dan mudah dipahami.

## 2.2 Naming Convention

Gunakan penamaan yang menggambarkan tujuan dan tanggung jawabnya.

Hindari:

- Nama variabel yang terlalu pendek tanpa konteks.
- Nama fungsi yang ambigu.
- Singkatan yang tidak umum.
- Penamaan berbeda untuk fungsi yang memiliki tanggung jawab serupa.
- Penamaan yang tidak mencerminkan perilaku aktual.

Naming convention harus konsisten dalam satu ekosistem dan mengikuti konvensi teknologi yang digunakan.

## 2.3 Comments & Documentation

Komentar wajib diberikan pada bagian yang memiliki kompleksitas atau alasan implementasi yang tidak langsung terlihat.

Prioritaskan komentar untuk:

- Conditional logic kompleks.
- Data transformation.
- Perhitungan tertentu.
- Workaround.
- Interaksi antar-module yang tidak sederhana.
- Aturan atau perilaku khusus yang harus dipertahankan.

Komentar harus menjelaskan alasan atau konteks implementasi, bukan sekadar mengulang sintaks.

Hindari komentar berlebihan pada kode yang sudah jelas dengan sendirinya.

# 3. ABSTRACTION & MODULARIZATION

## 3.1 Responsibility-Driven Separation

Pemisahan kode dilakukan berdasarkan tanggung jawab.

Ketentuan:

- Pisahkan fungsi ketika memiliki tanggung jawab yang berbeda.
- Jangan memecah fungsi hanya karena jumlah barisnya panjang.
- Method yang cukup panjang boleh dipertahankan selama alurnya tetap jelas.
- Hindari helper yang tidak memberikan manfaat nyata.
- Hindari abstraction yang justru membuat alur eksekusi sulit ditelusuri.
- Pastikan setiap bagian memiliki tujuan dan tanggung jawab yang dapat dijelaskan.

## 3.2 Module Organization

Setiap module harus memiliki tanggung jawab yang jelas.

Hindari:

- Satu file yang menangani terlalu banyak hal berbeda.
- Duplikasi logic yang seharusnya dapat digunakan bersama.
- Ketergantungan antar-module yang tidak diperlukan.
- Struktur folder yang terlalu dalam tanpa alasan.
- Pemisahan module yang hanya menambah kompleksitas tanpa manfaat nyata.

Struktur module harus mengikuti kebutuhan dan tanggung jawab aktual sistem.

# 4. REUSABLE COMPONENTS & ABSTRACTION

Abstraksi dan penggunaan ulang kode harus didasarkan pada kebutuhan nyata, bukan sekadar kemiripan implementasi.

Pertimbangan utama:

1. **Usage Frequency:** bagian kode telah atau berpotensi digunakan kembali pada beberapa tempat.
2. **Independent Responsibility:** bagian kode memiliki tanggung jawab yang jelas dan dapat dipisahkan.
3. **Structural & Behavioral Consistency:** struktur, perilaku, serta kebutuhan bagian kode cukup konsisten untuk diabstraksikan.

## 4.1 Reusability Criteria

Jangan membuat reusable component, helper, atau module hanya karena dua implementasi memiliki kemiripan.

Evaluasi:

- Apakah struktur implementasinya konsisten?
- Apakah tanggung jawabnya sama?
- Apakah perilakunya memiliki pola serupa?
- Apakah data dan parameter yang diterima memiliki pola serupa?
- Apakah variasinya masih dapat dikelola melalui interface yang jelas?
- Apakah abstraksi mengurangi duplikasi tanpa menambah kompleksitas?

## 4.2 Abstraction Responsibility

Setiap abstraksi harus:

- Memiliki tanggung jawab spesifik.
- Memiliki interface atau parameter yang jelas.
- Meminimalkan ketergantungan yang tidak diperlukan.
- Dapat digunakan tanpa harus mengetahui detail internal pemanggil.
- Memiliki alasan yang jelas untuk dipisahkan.

## 4.3 Abstraction Limitations

Hindari:

- Generic abstraction dengan terlalu banyak conditional.
- Parameter konfigurasi yang tidak diperlukan.
- Abstraksi yang terlalu kompleks untuk mengakomodasi kebutuhan khusus.
- Abstraksi yang menyembunyikan alur eksekusi.
- Abstraksi yang membuat debugging lebih sulit.

Implementasi khusus tetap diperbolehkan apabila memiliki kebutuhan dan perilaku yang unik.

# 5. ARCHITECTURE & STRUCTURE

Arsitektur dan struktur proyek harus modular, konsisten, dan mengikuti tanggung jawab aktual setiap bagian sistem.

Ketentuan:

- Pisahkan tanggung jawab berdasarkan fungsi dan kebutuhan.
- Gunakan struktur yang mudah dipahami dan ditelusuri.
- Hindari ketergantungan yang tidak diperlukan.
- Pertahankan konsistensi struktur antarbagian yang memiliki tanggung jawab serupa.
- Hindari over-engineering.
- Jangan memaksakan pola arsitektur populer apabila tidak sesuai dengan kebutuhan sistem.

Struktur folder, module, class, dan file harus mencerminkan tanggung jawab aktual, bukan sekadar mengikuti pola tertentu.

# 6. TECHNOLOGY & FRAMEWORK CONVENTIONS

Implementasi harus mengikuti karakteristik, konvensi, dan praktik umum dari teknologi yang digunakan.

Ketentuan:

- Gunakan pola implementasi yang sesuai dengan bahasa pemrograman dan framework.
- Jangan memaksakan pola dari teknologi lain apabila tidak sesuai.
- Hindari penggunaan fitur atau abstraksi framework tanpa memahami tanggung jawabnya.
- Pertahankan konsistensi implementasi dalam satu ekosistem.
- Utamakan solusi native atau bawaan teknologi apabila sudah memadai.
- Hindari dependensi tambahan yang tidak memberikan manfaat signifikan.

Preferensi pribadi tidak boleh mengorbankan kompatibilitas, stabilitas, dan keterbacaan implementasi.

# 7. IMPLEMENTATION QUALITY

Setiap implementasi harus mempertimbangkan kualitas kode secara menyeluruh.

Ketentuan:

- Hindari duplikasi yang tidak diperlukan.
- Hindari global state yang tidak terkontrol.
- Hindari side effect yang tidak jelas.
- Pastikan alur data dapat ditelusuri.
- Pastikan error handling sesuai dengan tanggung jawab implementasi.
- Pertimbangkan kemungkinan perubahan dan pengembangan berikutnya.
- Hindari optimasi prematur.
- Lakukan optimasi berdasarkan kebutuhan dan bukti yang relevan.

Kode yang berfungsi belum tentu merupakan implementasi yang baik. Kualitas implementasi juga dinilai dari kejelasan, konsistensi, dan kemudahan pemeliharaannya.

# 8. EXISTING SYSTEM & CONTRACT PRESERVATION

Dalam mengembangkan sistem yang sudah ada, implementasi harus menghormati arsitektur, perilaku, dan kontrak sistem yang telah berjalan.

Ketentuan:

- Pahami implementasi aktual sebelum melakukan perubahan.
- Pertahankan kontrak antarbagian sistem yang tidak termasuk dalam ruang lingkup perubahan.
- Jangan mengubah perilaku sistem tanpa alasan dan persetujuan yang jelas.
- Hindari perubahan yang menimbulkan regresi pada bagian lain.
- Jangan mengasumsikan struktur atau perilaku sistem tanpa melakukan pemeriksaan.
- Identifikasi ketergantungan sebelum mengubah implementasi.
- Laporkan keterbatasan apabila kebutuhan tidak dapat dipenuhi tanpa perubahan di luar kewenangan.

Perubahan harus dilakukan secara terarah dan tidak boleh merusak perilaku sistem yang sudah berjalan.

# 9. AGENT IMPLEMENTATION STANDARDS

Agent bertanggung jawab atas proses analisis, perencanaan, penulisan, dan implementasi kode sesuai kebutuhan yang diberikan.

Setiap implementasi wajib:

- Memahami struktur dan implementasi yang sudah ada sebelum melakukan perubahan.
- Mengikuti Personal Development DNA ini.
- Mengikuti batasan dan kebutuhan proyek terkait.
- Menyusun rencana implementasi sebelum melakukan perubahan yang signifikan.
- Menghindari perubahan di luar ruang lingkup.
- Menggunakan abstraksi berdasarkan kebutuhan nyata.
- Memastikan kode yang dihasilkan dapat dijelaskan.
- Melakukan pemeriksaan dan pengujian yang relevan.
- Menyediakan ringkasan perubahan untuk kebutuhan review.

Agent tidak boleh menganggap implementasi selesai hanya karena kode berhasil dibuat.

Setiap keputusan teknis harus memiliki alasan yang dapat dijelaskan dan dipertanggungjawabkan.

# 10. CODE REVIEW & APPROVAL

Pemilik proyek atau Technical Owner bertanggung jawab melakukan review dan memberikan persetujuan terhadap implementasi.

Setiap hasil pekerjaan harus menyertakan:

1. File yang dibuat.
2. File yang dimodifikasi.
3. Tanggung jawab setiap file.
4. Alur interaksi antar-module atau komponen.
5. Perubahan terhadap perilaku dan kontrak sistem.
6. Keputusan arsitektur.
7. Alasan penggunaan abstraksi.
8. Potensi konsekuensi perubahan.
9. Hasil pengujian.
10. Hal yang masih membutuhkan perhatian.

Setiap perubahan penting harus dapat dijelaskan secara teknis agar dapat dipahami, ditinjau, dan dipelihara oleh pemilik proyek.

Implementasi yang belum mendapatkan persetujuan tidak boleh dianggap sebagai hasil akhir yang telah disetujui.

---

# FUNDAMENTAL PRINCIPLE

**Build code that is easy to understand, easy to trace, and easy to maintain.**

The goal is not to write the shortest code or the most sophisticated architecture.

The goal is to build software that remains understandable, consistent, and maintainable throughout its development lifecycle.