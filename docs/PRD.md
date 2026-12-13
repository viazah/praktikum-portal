# PRD Portal Institusi [UNIVERSITAS REPUBLIK INDONESIA]

## 1. Latar belakang dan tujuan
Portal profil resmi sebagai pusat informasi, yang kontennya dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni),
profil (visi-misi), program studi, fasilitas, detail dan pencarian berita,
footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita,
pengumuman, program studi, fasilitas, testimoni, tautan, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides,
testimonials, site_links

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, PostgreSQL melalui Supabase.
Gunakan Eloquent dan migration yang portabel; hindari SQL khusus vendor database.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px
