# Design System

## Fondasi visual yang memiliki bukti source

Implementasi yang diaudit menggunakan CSS custom property pada theme root dengan mode light, dark, dan system yang berbeda. Peran utama meliputi:

- peran page canvas dan surface
- teks primary, muted, dan secondary
- peran border dan input
- peran interactive, success, warning, danger, dan information
- peran table, sidebar, leave/status, focus, backdrop, dan shadow

Ini merupakan contoh implementasi tokenization. Proyek target sebaiknya menggunakan peran semantik yang setara, bukan menyalin nilai spesifik IGATEHR.

## Token implementasi yang memiliki bukti source

Source mendefinisikan warna brand, antara lain:

- Pacific blue `#000b70`
- Danpac blue `#003adc`
- luminescent blue `#5bffff`

Source juga mendefinisikan nilai surface, text, border, semantic, chart, sidebar, dan danger-action untuk mode light maupun dark. DM Sans digunakan sebagai base font; Manrope digunakan untuk display heading; Dancing Script tersedia sebagai asset font tambahan. Google Fonts dimuat melalui CSS.

Nilai tersebut merupakan **Source Verified - Contoh IGATEHR**, bukan persyaratan portabel.

## Strategi token

Definisikan token semantik, bukan warna lokal untuk setiap component:

- canvas
- surface dan surface-subtle
- primary dan secondary text
- muted text
- border dan strong border
- interactive dan interactive-hover
- success, warning, danger, dan information
- focus, disabled, backdrop, dan elevation

Component menggunakan peran semantik. Token brand dapat menjadi sumber satu atau beberapa peran. Dark mode harus dirancang berdasarkan peran dan kontras, bukan dengan mengganti otomatis seluruh nilai Light Mode.

## Perilaku theme

**Source Verified - Contoh IGATEHR:** source menyimpan `light`, `dark`, atau `system` di local storage dan menerapkan `data-theme` pada root. Mode system mengikuti `prefers-color-scheme`.

Component yang mendukung theme harus dapat diperbarui tanpa reload halaman. Chart dan elemen yang dirender secara dinamis sebaiknya mengikuti theme-change event aplikasi.

## Tipografi

Gunakan hierarki tipe yang kecil dan konsisten untuk:

- page title
- section heading
- body
- compact body
- label
- caption

Gunakan keluarga sans-serif untuk UI kecuali platform target mensyaratkan sebaliknya. Display font dan decorative font tidak boleh mengurangi keterbacaan atau mendominasi layar operasional.

## Spacing dan shape

CSS yang diaudit menggunakan radius kecil, surface button dan field sekitar 5–6 px, serta radius yang lebih besar untuk dialog. Spacing bersifat ringkas dan berorientasi pada tugas. Proyek target sebaiknya menetapkan skala spacing kecil dan menggunakannya secara konsisten alih-alih menyalin nilai individual.

## Layout

**Source Verified - Breakpoint IGATEHR saat ini:**

- navigasi utama beralih ke pola mobile navigation pada `900px`
- aturan stacking ringkas dimulai pada `640px`
- penyesuaian table/report terjadi pada `1120px`

Source menggunakan workspace konten yang lebar, bukan mobile shell dengan ukuran tetap. Authentication menggunakan split screen yang beradaptasi menjadi satu kolom.

Gunakan kebutuhan konten aktual proyek target untuk menentukan lebar container dan breakpoint. Jangan memperlakukan nilai piksel pada hasil audit sebagai standar universal.

## Visualisasi data

Chart sebaiknya memiliki:

- judul yang jelas dan konteks yang dapat diakses
- unit dan periode apabila tersedia
- label dan legenda
- nilai tooltip yang mudah dibaca
- fallback tekstual untuk data kosong atau tidak valid
- warna canvas, grid, text, dan tooltip yang mengikuti theme

**Source Verified - Contoh IGATEHR:** ApexCharts diinisialisasi dari payload node tertanam, memvalidasi bentuk category dan series, mendukung pembaruan theme, dan mengganti chart yang tidak valid atau kosong dengan text state.
