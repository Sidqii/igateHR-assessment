# Authentication

## Overview dan Layout

**Aktual:** halaman guest yang terkonfirmasi adalah `/` (login), `/forgot-password`, dan `/reset-password/{token}`.

Tujuannya mengautentikasi pengguna atau memulihkan akun. Login berhasil mengarahkan pengguna ke `/home`.

Role pengguna yang dikenali pada route terlindungi adalah `superadmin`, `admin`, dan `user`.

### Authentication Layout

**Rekomendasi:** seluruh halaman autentikasi menggunakan pola Split-screen Authentication yang terdiri dari dua panel.

**Panel kiri — Branding Panel**

Berfungsi sebagai identitas visual IGATEHR dan Danpac.

Konten:
- Logo Danpac.
- Nama atau identitas IGATEHR.
- Headline singkat yang menggambarkan sistem HR.
- Deskripsi singkat pendukung.
- Ilustrasi atau visual branding yang relevan.
- Identitas perusahaan pada bagian bawah jika diperlukan.

Panel branding harus konsisten pada halaman login, forgot password, dan reset password.

Hindari terlalu banyak informasi, dekorasi, atau konten marketing. Prioritaskan identitas perusahaan dan kesan profesional.

**Panel kanan — Authentication Panel**

Menampung form autentikasi sesuai halaman yang sedang dibuka.

- Login: email, password, remember me, forgot password, dan tombol masuk.
- Forgot password: email dan tombol pengiriman reset link.
- Reset password: password baru, konfirmasi password, dan tombol penyimpanan.

Panel form memiliki lebar maksimum yang terkontrol, heading yang jelas, dan ruang antar elemen yang nyaman.

### Proporsi dan Responsive

**Desktop (1440 px)**

- Menggunakan dua kolom.
- Branding panel sekitar 55% lebar viewport.
- Authentication panel sekitar 45%.
- Konten form memiliki lebar maksimum agar tetap nyaman dibaca.
- Kedua panel memenuhi tinggi viewport.

**Tablet (768 px)**

- Tetap mempertahankan dua panel apabila ruang masih mencukupi.
- Proporsi panel dapat disesuaikan.
- Authentication panel harus mempertahankan lebar minimum yang nyaman untuk form.
- Jika dua panel tidak lagi nyaman, branding dapat diringkas tanpa menghilangkan identitas Danpac.

**Mobile (375 px)**

- Menggunakan satu kolom.
- Authentication panel memenuhi lebar layar.
- Branding panel disembunyikan atau diringkas menjadi identitas logo sederhana.
- Padding konten sekitar 20 px.
- Input dan tombol menggunakan lebar penuh.
- Tidak boleh terjadi horizontal overflow.

## Komponen dan Interaksi

| Komponen | Data / Aksi | Perilaku dan State |
|---|---|---|
| Login Form | `email`, `password`, `remember`; POST `/login` | Pengguna mengisi form lalu submit. Saat submitting, tombol menampilkan busy state dan mencegah double submit. Login berhasil mengikuti redirect server ke `/home`. Invalid credentials menampilkan pesan backend `Email atau Password Salah`; akun nonaktif menampilkan `Akun tidak aktif`. Pertahankan email yang valid ketika terjadi error. |
| Forgot Password Form | `email`; POST `/forgot-password` | Submit mengirim permintaan reset password. Tampilkan `status` atau error validasi dari backend di dekat form. Jangan mengungkap apakah email terdaftar jika backend tidak memberikan informasi tersebut. |
| Reset Password Form | `token` hidden, `email`, `password`, `password_confirmation`; POST `/reset-password` | Token berasal dari link reset. Submit mempertahankan email dan menampilkan error field atau server. Success mengikuti status dan redirect backend menuju login. |
| Logout | GET `/logout` (kontrak aktual) | Shell menampilkan custom confirmation dialog. Setelah pengguna menyetujui, navigasikan melalui mekanisme logout yang tersedia. Success mengikuti flash `Berhasil logout`. HTTP method dan kontrak route tidak boleh diubah. |

### Password Visibility

Input password dapat menyediakan kontrol tampil/sembunyikan password.

- Kontrol memiliki accessible name yang jelas.
- Perubahan visibility tidak boleh menghapus atau mengubah nilai input.
- Status visibility dapat diakses melalui keyboard.
- Kontrol tetap terbaca pada Light Mode dan Dark Mode.

## Feedback dan UI States

State yang perlu didukung:

- Initial.
- Browser/server validation.
- Submitting.
- Error.
- Success/redirect.

Perilaku:
- Gunakan inline validation untuk error yang terkait dengan field.
- Gunakan inline alert atau toast untuk flash message yang tidak terkait langsung dengan field.
- Pertahankan nilai input yang masih valid ketika terjadi error.
- Jangan membuat loading palsu untuk halaman yang dirender langsung oleh server.
- Tombol submit menampilkan busy state selama request berlangsung.
- Redirect login hanya menggunakan satu mekanisme. Ikuti redirect dari respons server dan jangan menambahkan timer redirect kedua di frontend.

Session timeout masih **Belum Terverifikasi**.

Unauthorized harus mengikuti respons akses yang tersedia. Jangan mengarang alur atau respons backend baru.

## Responsive dan Accessibility

Validasi pada ukuran target:

- 1440 px: dua panel dengan proporsi sekitar 55:45.
- 768 px: dua panel adaptif selama form tetap nyaman; branding dapat diringkas jika ruang terbatas.
- 375 px: satu kolom, branding diringkas atau disembunyikan, padding sekitar 20 px, field dan tombol full width.

Accessibility:
- Setiap input memiliki label eksplisit.
- Pesan error terhubung ke input melalui `aria-describedby`.
- Input invalid menggunakan `aria-invalid`.
- Fokus diarahkan ke ringkasan error atau input pertama yang bermasalah sesuai kebutuhan.
- Pesan penting diumumkan kepada screen reader.
- Password visibility memiliki nama aksesibel.
- Indikator fokus terlihat.
- Target sentuh kontrol interaktif minimal 44 × 44 px pada mobile.
- Konten branding dekoratif tidak boleh mengganggu urutan pembacaan screen reader.

## Theme Support

Seluruh halaman autentikasi mendukung Light Mode dan Dark Mode.

- Gunakan token dari Design System.
- Background, branding panel, authentication panel, input, tombol, alert, dan focus state mengikuti tema aktif.
- Identitas biru Danpac tetap menjadi aksen visual utama.
- Logo harus memiliki kontras memadai terhadap background. Gunakan variasi aset logo yang tersedia apabila diperlukan.
- Ilustrasi dan visual branding harus tetap terlihat pada kedua tema.
- Jangan membuat implementasi tema terpisah untuk setiap halaman autentikasi.

Preferensi tema mengikuti mekanisme frontend yang ditetapkan pada Design System.

## Backend Contract

Route dan field yang terkonfirmasi:

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Login (`login`) |
| POST | `/login` | Autentikasi dengan `email`, `password`, `remember` |
| GET | `/forgot-password` | Form lupa password |
| POST | `/forgot-password` | Permintaan reset password dengan `email` |
| GET | `/reset-password/{token}` | Form reset password |
| POST | `/reset-password` | Reset dengan `token`, `email`, `password`, `password_confirmation` |
| GET | `/logout` | Logout |

Ketentuan:
- Pertahankan CSRF pada seluruh form yang membutuhkan.
- Jangan mengubah route, HTTP method, nama field, atau kontrak request/response.
- Jangan mengubah aturan autentikasi, validasi, maupun otorisasi backend.
- Detail aturan password, respons pengiriman reset link, expiry token, dan status session masih **Belum Terverifikasi**.
- Route guest, auth, dan pembatasan role tidak boleh diubah.