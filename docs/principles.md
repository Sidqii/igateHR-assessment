# Prinsip Frontend

## Hierarki visual

Susun informasi berdasarkan tingkat kepentingannya: tujuan halaman, data utama, konteks pendukung, aksi, dan metadata. Satu aksi utama harus lebih jelas secara visual daripada alternatif lain. Jangan menggunakan card atau penekanan dekoratif untuk konten yang tidak saling berkaitan.

## Konsistensi dan perilaku yang dapat diprediksi

Gunakan penamaan, spacing, warna, ukuran component, dan lokasi interaksi yang stabil. Konten yang serupa harus memiliki struktur dan affordance yang serupa. Variasi harus menyampaikan makna, bukan sekadar perbedaan visual yang bersifat arbitrer.

## Kepadatan informasi

Prioritaskan label yang ringkas, pengelompokan yang mudah dipindai, serta unit atau periode yang terlihat. Angka memerlukan konteks; chart memerlukan ringkasan tekstual atau sumber data yang dapat diakses. Hindari menyembunyikan informasi penting hanya di balik hover.

## Penggunaan ulang dengan batas yang jelas

Buat shared component untuk tanggung jawab berulang yang memiliki struktur dan perilaku konsisten. Jangan membuat helper atau component hanya karena markup-nya serupa. Pertahankan workflow khusus ketika abstraksi akan menyembunyikan control flow atau menambah konfigurasi.

## Tanggung jawab yang eksplisit

Pisahkan layout, presentasi, interaksi, adaptasi data, dan komposisi halaman sesuai framework target. Pastikan side effect terlihat. Pertahankan code khusus halaman untuk perilaku yang benar-benar khusus pada halaman tersebut.

## Pertahankan kontrak

Pekerjaan frontend harus mempertahankan route, field, method request, bentuk response, session, authorization, dan output server-rendered yang sudah ada. Perubahan presentasi tidak boleh mengubah fungsionalitas atau makna bisnis secara diam-diam.

## State yang progresif

Setiap UI yang didorong oleh data atau aksi harus menjelaskan state saat ini: initial, busy, populated, success, empty, invalid, error, disabled, atau partial. Jangan menampilkan data lama seolah-olah masih aktual setelah refresh gagal.

## Responsive Design sebagai perilaku bawaan

Rancang untuk viewport terkecil yang didukung terlebih dahulu lalu perluas secara sengaja. Lakukan reflow konten sebelum mengecilkan elemennya. Batasi horizontal scrolling pada area data yang lebar. Pertahankan prioritas aksi dan informasi di seluruh breakpoint.

## Accessibility merupakan bagian dari perilaku

Gunakan struktur semantik, focus yang terlihat, nama yang dapat diakses, label programatik, live region bila sesuai, operabilitas keyboard, dan penanda status selain warna. Persyaratan Accessibility harus divalidasi menggunakan keyboard dan screen reader, bukan hanya disimpulkan dari markup.

## Maintainability

Utamakan struktur yang mudah dibaca dan penamaan deskriptif daripada shorthand yang terlalu canggih. Sentralisasikan token dan perilaku yang benar-benar digunakan bersama. Hapus selector usang dan component duplikat hanya setelah melakukan pemeriksaan penggunaan dan kontrak.
