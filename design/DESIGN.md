# Sistem Desain — Portal Universitas Republik Indonesia

Dokumen ini disusun berdasarkan lima berkas HTML dan tangkapan layar di folder `design/`.

## Sumber Desain

- `beranda_portal_uri.html` / `beranda_portal_uri.png`
- `daftar_detail_berita.html` / `daftar_detail_berita.png`
- `login_admin.html` / `login_admin.png`
- `dashboard_admin.html` / `dashboard_admin.png`
- `tabel_form_kelola_berita.html` / `tabel_form_kelola_berita.png`

## Prinsip Visual

- Identitas akademik formal dengan palet biru tua dan aksen emas.
- Kontras tegas untuk navigasi, heading, tombol utama, dan status.
- Permukaan sebagian besar putih dengan latar abu-ungu sangat muda.
- Kartu menggunakan border tipis, sudut sedang, dan pembatas internal; bayangan tidak dominan.
- Ikon Material Symbols digunakan konsisten sebagai penguat identitas, bukan dekorasi berlebihan.
- Antarmuka admin menggunakan sidebar vertikal berwarna primary sebagai struktur utama.

## Warna

### Warna Utama

| Peran | Nilai |
|---|---|
| Primary | `#0F2B5B` |
| On primary | `#FFFFFF` |
| Primary container | `#142F5F` |
| On primary container | `#D9E2FF` |
| Primary soft | `#EDF0FF` |
| On primary soft | `#0F2B5B` |
| Accent | `#D4A017` |
| On accent | `#261A00` |
| Accent container | `#FFEFD5` |
| On accent container | `#5C4300` |

### Permukaan dan Teks

| Peran | Nilai |
|---|---|
| Background | `#FAF8FD` |
| On background | `#1A1B1F` |
| Surface | `#FFFFFF` |
| Surface container low | `#F4F3F8` |
| Surface container | `#EFEDF2` |
| Surface container high | `#E9E7EC` |
| On surface | `#1A1B1F` |
| On surface variant | `#44474F` |
| Outline | `#747780` |
| Outline variant | `#D5D7E0` |

### Status

| Status | Latar | Teks |
|---|---|---|
| Success | `#DCFCE7` | `#14532D` |
| Warning | `#FEF3C7` | `#78350F` |
| Error | `#FFDAD6` | `#93000A` |
| Success solid | `#1B6E3A` | `#FFFFFF` |
| Warning solid | `#987100` | `#070707` |
| Error solid | `#BA1A1A` | `#FFFFFF` |

## Tipografi

- **Display dan headline:** `Crimson Pro`, fallback sans-serif.
- **Title, body, dan label:** `Lato`, fallback sans-serif.
- **Monospace:** `Source Code Pro`, monospace.
- Ikon: `Material Symbols Outlined/Rounded/Sharp`.

### Skala Teks

| Token | Ukuran | Tinggi baris | Ketebalan | Letter spacing |
|---|---:|---:|---:|---:|
| Display lg | 48 px | 56 px | 700 | -0.5 px |
| Display lg mobile | 32 px | 38 px | 700 | -0.25 px |
| Display md | 38 px | 46 px | 700 | -0.25 px |
| Display md mobile | 28 px | 34 px | 700 | 0 px |
| Headline lg | 30 px | 38 px | 700 | -0.2 px |
| Headline md | 24 px | 32 px | 600 | 0 px |
| Headline sm | 20 px | 28 px | 700 | 0 px |
| Title lg | 18 px | 26 px | 700 | 0 px |
| Title md | 16 px | 24 px | 700 | 0.1 px |
| Body lg | 16 px | 26 px | 400 | 0 px |
| Body md | 14 px | 22 px | 400 | 0.1 px |
| Body sm | 12 px | 18 px | 400 | 0.15 px |
| Label lg | 14 px | 20 px | 700 | 0.2 px |
| Label md | 12 px | 16 px | 700 | 0.3 px |
| Label sm | 11 px | 14 px | 700 | 0.4 px |
| Mono md | 13 px | 18 px | 500 | 0 px |

## Jarak dan Grid

| Token | Nilai |
|---|---:|
| Gutter xs | 4 px |
| Gutter sm | 8 px |
| Gutter md | 16 px |
| Gutter lg | 24 px |
| Gutter xl | 32 px |
| Section | 64 px |
| Page margin | 32 px |

- Kontainer publik maksimum: `1280 px` atau `max-w-7xl`.
- Sidebar admin: `256 px`.
- Tinggi topbar: `80 px`.
- Jarak vertikal section utama: `64 px`.
- Grid publik: 12 kolom; misalnya artikel 8 kolom dan aside 4 kolom.
- Grid program/fasilitas: beberapa kolom dengan jarak `24 px`.
- Transisi permukaan: `120 ms` untuk hover dan `250 ms` untuk surface enter.

## Radius dan Border

| Token | Nilai |
|---|---:|
| Small | 4 px |
| Default | 8 px |
| Medium | 12 px |
| Large | 16 px |
| Pill/full | 9999 px |

- Tombol dan input utama umumnya menggunakan radius default atau small.
- Kartu dan panel menggunakan radius medium (`12 px`).
- Badge, chip, status, dan indikator menggunakan radius pill.
- Aksen emas sering digunakan sebagai border atas, border bawah, atau border aktif sisi kiri.

## Komponen Publik

### Header dan Navigasi

- Utility bar berwarna primary container dengan telepon, email, tautan SIAKAD, perpustakaan, dan Portal Admin.
- Header utama berwarna primary dengan tinggi 80 px.
- Logo institusi menggunakan ikon bangunan dalam kotak aksen emas.
- Navigasi utama menggunakan label bold; halaman aktif diberi warna aksen dan garis bawah aksen.
- Tombol Pendaftaran PMB berwarna aksen emas.

### Hero Carousel

- Gambar latar penuh dengan lapisan biru gelap.
- Label kecil berwarna aksen.
- Heading display besar berwarna putih.
- Deskripsi berwarna `on-primary-container`.
- Tombol utama aksen emas dan tombol sekunder dengan border putih transparan.
- Kontrol slide melingkar dengan indikator titik.

### Sambutan

- Layout dua kolom: foto/identitas rektor dan teks sambutan.
- Nama pejabat ditempatkan pada panel primary dengan aksen emas.
- Kutipan atau blok informasi menggunakan latar primary soft dan border aksen.

### Kartu Berita

- Permukaan putih, border outline variant, dan radius medium.
- Gambar sebagai area atas kartu.
- Kategori, judul, ringkasan, tanggal, dan tautan disusun vertikal.
- Grid berita 3 kolom pada halaman beranda.

### Kartu Program Studi

- Permukaan latar background.
- Ikon dalam kotak primary soft.
- Badge akreditasi berwarna success container.
- Jenjang dan jumlah prodi ditampilkan sebagai metadata mono.

### Fasilitas dan Testimoni

- Kartu fasilitas memiliki gambar, judul, dan deskripsi ringkas.
- Testimoni berupa blockquote putih dalam grid dua kolom.
- Avatar bundar dan identitas narasumber ditempatkan di bagian bawah.

### Breadcrumb dan Daftar Berita

- Breadcrumb kecil memakai body 12 px.
- Tab kategori menggunakan panel surface container low.
- Kolom pencarian memakai ikon dan border outline variant.
- Artikel detail menggunakan card utama 8 kolom dan aside 4 kolom.
- Daftar berita terbaru memakai header primary dan thumbnail kecil.

### Footer

- Latar primary dengan border atas aksen emas.
- Grid alamat, sistem informasi, layanan, dan kontak.
- Logo atau nama institusi ditampilkan ulang.
- Copyright dan label portal ditempatkan pada bagian paling bawah.

## Komponen Admin

### Sidebar

- Lebar tetap `256 px`.
- Latar primary dan teks on-primary-container.
- Header brand berukuran 80 px.
- Menu aktif memakai primary container, teks aksen, dan border kiri emas 4 px.
- Menu bawah untuk melihat portal publik dan keluar.

### Topbar

- Tinggi `80 px`, latar surface, border bawah outline variant.
- Judul halaman di kiri.
- Tombol aksi di kanan.
- Avatar pengguna bundar dan nama administrator di kanan.

### Card Ringkasan

- Empat atau beberapa kartu statistik dalam grid responsif.
- Border outline variant, radius medium, dan padding 16–24 px.
- Angka utama berukuran headline atau display sekunder.
- Ikon dalam kotak berwarna soft atau accent container.

### Tabel

- Header latar surface container low.
- Border antarbaris outline variant.
- Padding sel 16 px secara horizontal.
- Kolom judul, kategori, tanggal, status, dan aksi.
- Status diterbitkan memakai success container; draf memakai warning container.
- Tabel utama dilengkapi pencarian, filter, pagination, dan overflow horizontal.

### Form

- Label body atau label md di atas control.
- Input, select, dan textarea memakai border outline variant.
- Focus menggunakan border primary dan ring tipis primary.
- Placeholder berwarna outline.
- Upload file menggunakan border putus-putus, latar surface container low, dan tombol pilih berkas.
- Tombol aksi diposisikan di footer form: sekunder di kiri dan primary di kanan.

### Login Admin

- Latar abu-ungu muda dengan header kembali ke portal dan versi sistem.
- Card login berukuran maksimum 448 px dengan border dan radius medium.
- Header card berwarna primary dengan ikon emas dan border bawah emas.
- Email dan kata sandi memakai input dengan ikon.
- Checkbox ingat sesi dan tautan lupa kata sandi pada satu baris.
- Informasi keamanan ditempatkan dalam panel surface container low.

## Status dan Feedback

- Terbit: success container/green text.
- Draf: warning container/brown text.
- Aksen prioritas dan kategori: accent container.
- Teks aksi utama: primary atau on-primary.
- Hover tombol: mengubah latar ke primary container atau opacity; transisi 120 ms.
- Tombol destructive: teks merah `#BA1A1A` pada aksi hapus.

## Pola Implementasi

- Gunakan variabel semantik daripada nilai warna mentah ketika ada token yang setara.
- Gunakan `Crimson Pro` untuk display/headline dan `Lato` untuk title/body/label.
- Gunakan `Source Code Pro` untuk metadata teknis atau nilai numerik kode.
- Pertahankan header publik dan admin sebagai elemen tetap yang konsisten antar halaman.
- Pertahankan border tipis `outline-variant` sebagai pembagi utama, bukan bayangan berat.
- Gunakan radius medium untuk panel, radius small/default untuk control, dan pill untuk status/badge.
