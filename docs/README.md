# Basis Pengetahuan Frontend Engineering dan Design

Basis pengetahuan ini merangkum prinsip frontend, pola, spesifikasi, dan bukti implementasi yang dapat digunakan kembali dari frontend yang telah diaudit. Dokumen ini bukan salinan suatu aplikasi dan tidak mengharuskan proyek target menggunakan framework atau model domain tertentu.

## Label status

- **Source Verified:** dikonfirmasi melalui inspeksi source code saat ini.
- **Runtime Verified:** dikonfirmasi melalui eksekusi aplikasi aktual.
- **Documented Only:** terdapat pada dokumentasi lama tetapi belum diverifikasi terhadap implementasi saat ini.
- **Recommendation:** praktik yang disarankan dan belum tentu telah diimplementasikan.

Dokumen atau bukti IGATEHR yang berasal dari source tetap ditandai sebagai referensi implementasi, bukan persyaratan universal.

## Peta pengetahuan

| Dokumen | Tujuan |
|---|---|
| [Panduan Adaptasi](adaptation-guide.md) | Cara agent menerapkan basis pengetahuan ini pada proyek yang berbeda. |
| [Prinsip](principles.md) | Prinsip UX, UI, engineering, dan maintainability yang tidak bergantung pada teknologi tertentu. |
| [Design System](design-system.md) | Fondasi visual, strategi token, tipografi, layout, dan aturan chart. |
| [Components](components.md) | Tanggung jawab, variasi, state, dan Component Composition yang dapat digunakan kembali. |
| [Pola](patterns.md) | Pola navigasi, data, form, feedback, dashboard, dan interaksi async. |
| [UI States](ui-states.md) | Panduan untuk Loading State, Empty State, Error State, Success State, Validation State, Disabled State, dan Partial State. |
| [Arsitektur](architecture.md) | Struktur frontend, convention, dependency, dan batas tanggung jawab. |
| [Ringkasan Audit](audit-summary.md) | Bukti, pemisahan detail proyek, materi yang dipertahankan, perubahan, dan gap yang masih terbuka. |

## Cara menggunakan

1. Baca [Panduan Adaptasi](adaptation-guide.md) sebelum melakukan perubahan.
2. Terapkan [Prinsip](principles.md) dan [UI States](ui-states.md) sebagai constraint kualitas.
3. Gunakan [Design System](design-system.md) dan [Components](components.md) sebagai referensi yang dapat digunakan kembali, bukan sebagai nilai yang wajib diikuti.
4. Gunakan [Pola](patterns.md) untuk memilih pendekatan implementasi.
5. Sesuaikan seluruh panduan dengan arsitektur dan kontrak yang sudah ada pada proyek target.

## Ruang lingkup

Basis ini mencakup frontend engineering, UI, UX, responsive Design, Accessibility, dan dependency presentasi. Basis ini tidak mendefinisikan perilaku backend, API, skema database, route, atau aturan bisnis.
