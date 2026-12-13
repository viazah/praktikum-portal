<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;

class PublicPageController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'slides' => [
                [
                    'eyebrow' => 'Penerimaan Mahasiswa Baru 2027',
                    'title' => 'Membangun Generasi Pemimpin Berdaya Saing Global',
                    'description' => 'Pendidikan bermutu, riset berdampak, dan ruang tumbuh bagi pemimpin masa depan Indonesia.',
                    'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=2000&q=85',
                    'alt' => 'Gedung kampus Universitas Republik Indonesia',
                ],
                [
                    'eyebrow' => 'Riset & Inovasi Nasional',
                    'title' => 'Ilmu Pengetahuan untuk Kemajuan Bangsa',
                    'description' => 'Kolaborasi lintas disiplin menghadirkan solusi berkelanjutan bagi masyarakat dan dunia.',
                    'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=2000&q=85',
                    'alt' => 'Kegiatan riset di laboratorium universitas',
                ],
            ],
            'news' => collect($this->newsItems())->take(3),
            'announcements' => [
                ['category' => 'Akademik', 'date' => '10 Des 2026', 'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027'],
                ['category' => 'Beasiswa', 'date' => '07 Des 2026', 'title' => 'Pembukaan Beasiswa Unggulan Pascasarjana URI'],
                ['category' => 'Penelitian', 'date' => '03 Des 2026', 'title' => 'Panggilan Proposal Hibah Riset Internal Tahun 2027'],
                ['category' => 'Umum', 'date' => '29 Nov 2026', 'title' => 'Penyesuaian Jam Layanan Perpustakaan Akhir Tahun'],
            ],
            'programs' => collect($this->programItems())->take(3),
            'facilities' => collect($this->facilityItems())->take(3),
            'testimonials' => [
                ['quote' => 'Lingkungan riset yang terbuka dan bimbingan dosen membantu saya menerbitkan riset sebelum lulus.', 'name' => 'Nadia Kusumawardhani', 'role' => 'Alumni Ilmu Komputer 2024'],
                ['quote' => 'Program pertukaran dan beasiswa riset memberi saya perspektif global sekaligus kepedulian pada negeri.', 'name' => 'Bagas Prakoso', 'role' => 'Mahasiswa Magister Teknik'],
            ],
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'vision' => 'Menjadi universitas unggul dan berintegritas yang berkontribusi bagi kemajuan ilmu pengetahuan, kemanusiaan, dan kedaulatan bangsa.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan adaptif terhadap perubahan zaman.',
                'Mengembangkan riset multidisiplin yang berdampak bagi masyarakat dan pembangunan berkelanjutan.',
                'Melaksanakan pengabdian kepada masyarakat berlandaskan ilmu pengetahuan dan nilai kebangsaan.',
                'Membangun tata kelola universitas yang transparan, profesional, dan berintegritas.',
            ],
        ]);
    }

    public function programs()
    {
        return view('public.programs', ['programs' => $this->programItems()]);
    }

    public function facilities()
    {
        return view('public.facilities', ['facilities' => $this->facilityItems()]);
    }

    public function newsIndex(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $items = collect($this->newsItems())
            ->filter(fn (array $item) => $query === '' || str_contains(mb_strtolower($item['title'].' '.$item['excerpt']), mb_strtolower($query)))
            ->when($category !== '', fn (Collection $items) => $items->where('category', $category))
            ->values();

        return view('public.news.index', [
            'news' => $this->paginate($items, 6, $request),
            'query' => $query,
            'category' => $category,
            'categories' => collect($this->newsItems())->pluck('category')->unique()->values(),
        ]);
    }

    public function newsShow(string $slug)
    {
        $news = collect($this->newsItems())->firstWhere('slug', $slug);
        abort_if($news === null, 404);

        return view('public.news.show', [
            'article' => $news,
            'latestNews' => collect($this->newsItems())->reject(fn (array $item) => $item['slug'] === $slug)->take(4),
        ]);
    }

    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = Paginator::resolveCurrentPage();
        $pageItems = $items->forPage($page, $perPage)->values();

        return new Paginator($pageItems, $items->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    private function newsItems(): array
    {
        return [
            [
                'slug' => 'uri-kukuhkan-2450-wisudawan-desember-2026',
                'category' => 'Institusi',
                'date' => '11 Desember 2026',
                'short_date' => '11 Des 2026',
                'author' => 'Biro Humas & Protokol URI',
                'title' => 'URI Kukuhkan 2.450 Wisudawan Periode Desember 2026',
                'excerpt' => 'Upacara wisuda berlangsung khidmat di Auditorium Utama dengan 38 persen lulusan meraih predikat cumlaude.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Para wisudawan merayakan kelulusan',
                'paragraphs' => [
                    'JAKARTA — Universitas Republik Indonesia (URI) mengukuhkan 2.450 lulusan program Sarjana, Magister, dan Doktor pada upacara wisuda periode Desember 2026 di Auditorium Utama Kampus Terpadu Nusantara.',
                    'Rektor Prof. Dr. Ir. Agung Pratama, M.Sc. menyampaikan bahwa 38 persen lulusan tahun ini meraih predikat cumlaude. Para lulusan juga berkontribusi pada lebih dari 410 publikasi ilmiah terindeks nasional dan internasional.',
                    'Universitas turut memberikan penghargaan Adhi Karya Akademik kepada mahasiswa berprestasi di bidang inovasi teknologi bersih, kebijakan publik, dan kewirausahaan sosial.',
                ],
            ],
            [
                'slug' => 'inovasi-panel-surya-raih-paten-nasional',
                'category' => 'Riset',
                'date' => '08 Desember 2026',
                'short_date' => '08 Des 2026',
                'author' => 'LPPM Universitas Republik Indonesia',
                'title' => 'Inovasi Panel Surya Efisiensi Tinggi Raih Paten Nasional',
                'excerpt' => 'Tim peneliti URI mengembangkan sel surya hibrida yang dirancang untuk menghasilkan energi bersih di iklim tropis.',
                'image' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Panel surya untuk pengembangan energi terbarukan',
                'paragraphs' => [
                    'Tim peneliti lintas disiplin Fakultas Teknik Universitas Republik Indonesia memperoleh paten nasional atas pengembangan sel surya hibrida berbahan perovskit-silikon yang dirancang khusus untuk iklim tropis.',
                    'Purwarupa yang diuji di laboratorium energi terbarukan URI menunjukkan efisiensi konversi daya yang menjanjikan untuk kebutuhan energi bersih.',
                    'Hasil riset ini akan dikembangkan bersama mitra untuk mendukung pemanfaatan energi terbarukan di lingkungan kampus dan masyarakat.',
                ],
            ],
            [
                'slug' => 'simposium-internasional-ekonomi-hijau',
                'category' => 'Akademik',
                'date' => '04 Desember 2026',
                'short_date' => '04 Des 2026',
                'author' => 'Kantor Urusan Internasional URI',
                'title' => 'Simposium Internasional Ekonomi Hijau Digelar di Kampus',
                'excerpt' => 'Akademisi dari berbagai negara merumuskan gagasan transisi energi dan ketahanan pangan berkelanjutan.',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Forum akademik di auditorium kampus',
                'paragraphs' => [
                    'Fakultas Ekonomi dan Bisnis bersama Fakultas Hukum URI menyelenggarakan Simposium Internasional Ekonomi Hijau dan Tata Kelola Energi Berkelanjutan.',
                    'Forum ini membahas rekomendasi kebijakan untuk pembiayaan transisi energi serta penguatan ketahanan pangan berbasis teknologi ramah lingkungan di kawasan Asia Tenggara.',
                    'Gagasan dari simposium akan menjadi bahan kajian akademik dan kolaborasi lintas institusi pada tahun mendatang.',
                ],
            ],
            [
                'slug' => 'layanan-akses-jurnal-global-24-jam',
                'category' => 'Akademik',
                'date' => '01 Desember 2026',
                'short_date' => '01 Des 2026',
                'author' => 'UPT Perpustakaan Pusat URI',
                'title' => 'Peresmian Layanan Akses Jurnal Global 24 Jam bagi Mahasiswa',
                'excerpt' => 'Mahasiswa dan dosen kini dapat mengakses koleksi jurnal internasional melalui layanan digital perpustakaan.',
                'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Ruang baca perpustakaan universitas',
                'paragraphs' => [
                    'UPT Perpustakaan Pusat Universitas Republik Indonesia meluncurkan portal akses repositori ilmiah yang terhubung dengan berbagai penerbit jurnal internasional.',
                    'Mahasiswa dan dosen dapat mengakses sumber ilmiah dari mana saja menggunakan akun akademik universitas.',
                    'Layanan ini merupakan bagian dari transformasi digital URI untuk mendukung produktivitas riset dan kualitas pembelajaran.',
                ],
            ],
            [
                'slug' => 'kolaborasi-kampus-dan-masyarakat',
                'category' => 'Institusi',
                'date' => '27 November 2026',
                'short_date' => '27 Nov 2026',
                'author' => 'Biro Humas & Protokol URI',
                'title' => 'URI Perluas Kolaborasi Pengabdian dengan Masyarakat',
                'excerpt' => 'Program kemitraan baru mempertemukan dosen, mahasiswa, dan komunitas untuk menjawab kebutuhan lokal.',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Kolaborasi komunitas dan civitas akademika',
                'paragraphs' => [
                    'Universitas Republik Indonesia memperluas program kemitraan pengabdian yang mempertemukan dosen, mahasiswa, dan komunitas di berbagai daerah.',
                    'Program berfokus pada pendidikan, penguatan usaha lokal, dan pemanfaatan teknologi tepat guna.',
                    'Kolaborasi ini menjadi bagian dari komitmen URI untuk menghadirkan manfaat nyata dari ilmu pengetahuan.',
                ],
            ],
            [
                'slug' => 'mahasiswa-uri-raih-prestasi-nasional',
                'category' => 'Prestasi',
                'date' => '22 November 2026',
                'short_date' => '22 Nov 2026',
                'author' => 'Biro Kemahasiswaan URI',
                'title' => 'Mahasiswa URI Raih Prestasi pada Kompetisi Inovasi Nasional',
                'excerpt' => 'Tim mahasiswa membawa pulang penghargaan melalui inovasi teknologi yang menjawab tantangan perkotaan.',
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Mahasiswa mengikuti kegiatan akademik',
                'paragraphs' => [
                    'Tim mahasiswa Universitas Republik Indonesia meraih penghargaan pada kompetisi inovasi tingkat nasional berkat karya teknologi untuk mendukung layanan perkotaan.',
                    'Karya tersebut dikembangkan dengan pendampingan lintas fakultas dan melalui serangkaian uji coba bersama mitra masyarakat.',
                    'Prestasi ini menambah daftar kontribusi mahasiswa URI dalam mengembangkan solusi kreatif bagi tantangan bangsa.',
                ],
            ],
            [
                'slug' => 'program-pertukaran-mahasiswa-asia',
                'category' => 'Akademik',
                'date' => '18 November 2026',
                'short_date' => '18 Nov 2026',
                'author' => 'Kantor Urusan Internasional URI',
                'title' => 'URI Buka Pendaftaran Program Pertukaran Mahasiswa Asia',
                'excerpt' => 'Kesempatan belajar lintas negara tersedia bagi mahasiswa untuk memperluas pengalaman akademik dan budaya.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Mahasiswa mengikuti kegiatan belajar bersama',
                'paragraphs' => [
                    'Universitas Republik Indonesia membuka pendaftaran program pertukaran mahasiswa dengan sejumlah perguruan tinggi mitra di Asia.',
                    'Peserta akan mengikuti perkuliahan lintas kampus dan kegiatan kolaboratif yang memperkaya pengalaman akademik maupun budaya.',
                    'Informasi persyaratan dan jadwal program tersedia melalui Kantor Urusan Internasional URI.',
                ],
            ],
            [
                'slug' => 'pekan-kreativitas-civitas-uri',
                'category' => 'Kemahasiswaan',
                'date' => '12 November 2026',
                'short_date' => '12 Nov 2026',
                'author' => 'Biro Kemahasiswaan URI',
                'title' => 'Pekan Kreativitas Civitas URI Hadirkan Karya Lintas Disiplin',
                'excerpt' => 'Mahasiswa dari berbagai fakultas menampilkan karya, pertunjukan, dan gagasan sosial di kampus.',
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=85',
                'alt' => 'Kegiatan mahasiswa di lingkungan kampus',
                'paragraphs' => [
                    'Pekan Kreativitas Civitas URI menghadirkan rangkaian pameran, pertunjukan, dan diskusi yang melibatkan mahasiswa dari berbagai fakultas.',
                    'Kegiatan ini menjadi ruang bagi mahasiswa untuk bertukar gagasan, memperlihatkan proses berkarya, dan membangun kolaborasi baru.',
                    'Universitas terus mendorong kegiatan kemahasiswaan sebagai bagian penting dari pengalaman belajar yang utuh.',
                ],
            ],
        ];
    }

    private function programItems(): array
    {
        return [
            ['icon' => '⌘', 'faculty' => 'Fakultas Ilmu Komputer', 'description' => 'Rekayasa perangkat lunak, keamanan informasi, dan kecerdasan buatan untuk masa depan digital.', 'levels' => 'S1 / S2 / S3', 'count' => '6 Program Studi', 'accreditation' => 'Unggul'],
            ['icon' => '⚙', 'faculty' => 'Fakultas Teknik & Energi', 'description' => 'Teknik elektro, sipil, mesin, serta pengembangan energi berkelanjutan.', 'levels' => 'S1 / S2 / S3', 'count' => '9 Program Studi', 'accreditation' => 'Unggul'],
            ['icon' => '§', 'faculty' => 'Fakultas Hukum & Kebijakan Publik', 'description' => 'Ilmu hukum, administrasi negara, dan hubungan internasional berperspektif global.', 'levels' => 'S1 / S2', 'count' => '7 Program Studi', 'accreditation' => 'Unggul'],
            ['icon' => '∑', 'faculty' => 'Fakultas Ekonomi & Bisnis', 'description' => 'Ekonomi, manajemen, dan akuntansi berbasis inovasi dan tanggung jawab sosial.', 'levels' => 'S1 / S2 / S3', 'count' => '8 Program Studi', 'accreditation' => 'Unggul'],
            ['icon' => '✚', 'faculty' => 'Fakultas Kesehatan Masyarakat', 'description' => 'Pendidikan dan riset kesehatan untuk meningkatkan kualitas hidup masyarakat.', 'levels' => 'S1 / S2', 'count' => '6 Program Studi', 'accreditation' => 'A'],
            ['icon' => '文', 'faculty' => 'Fakultas Ilmu Sosial & Humaniora', 'description' => 'Kajian sosial, komunikasi, dan budaya untuk masyarakat yang inklusif.', 'levels' => 'S1 / S2', 'count' => '6 Program Studi', 'accreditation' => 'Unggul'],
        ];
    }

    private function facilityItems(): array
    {
        return [
            ['name' => 'Perpustakaan Pusat & Arsip Digital', 'description' => 'Koleksi buku, jurnal internasional, ruang kolaborasi, dan layanan akses digital untuk mendukung kegiatan akademik.', 'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Rak buku di perpustakaan pusat'],
            ['name' => 'Laboratorium Komputasi & AI', 'description' => 'Ruang eksperimen dan komputasi untuk riset data, kecerdasan buatan, dan pengembangan teknologi.', 'image' => 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Peralatan laboratorium riset'],
            ['name' => 'Auditorium & Pusat Mahasiswa', 'description' => 'Ruang serbaguna untuk wisuda, konferensi ilmiah, pertunjukan, serta kegiatan kemahasiswaan.', 'image' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Auditorium untuk kegiatan universitas'],
            ['name' => 'Pusat Olahraga Terpadu', 'description' => 'Fasilitas olahraga dan kebugaran yang mendorong gaya hidup aktif dan kebersamaan civitas akademika.', 'image' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Lapangan olahraga universitas'],
            ['name' => 'Ruang Kreasi Mahasiswa', 'description' => 'Area terbuka bagi komunitas mahasiswa untuk berkolaborasi, menyelenggarakan kegiatan, dan mengembangkan gagasan.', 'image' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Mahasiswa berkolaborasi di ruang kampus'],
            ['name' => 'Klinik & Layanan Konseling', 'description' => 'Layanan kesehatan dan konseling yang mendukung kesejahteraan fisik serta mental mahasiswa.', 'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=85', 'alt' => 'Layanan kesehatan kampus'],
        ];
    }
}
