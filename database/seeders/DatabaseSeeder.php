<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Generate a crisp dark-obsidian & vermilion SVG preview asset on public storage.
     */
    private function generateProjectSvg(string $path, string $title, string $category, string $subtitle, string $accent = '#E04F1F'): string
    {
        $safeTitle = htmlspecialchars(mb_strimwidth($title, 0, 38, '...'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $safeCategory = htmlspecialchars(strtoupper($category), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $safeSubtitle = htmlspecialchars(mb_strimwidth($subtitle, 0, 56, '...'), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450" width="800" height="450" fill="none">
  <defs>
    <radialGradient id="glow" cx="72%" cy="38%" r="58%">
      <stop offset="0%" stop-color="{$accent}" stop-opacity="0.62"/>
      <stop offset="55%" stop-color="#7C2D12" stop-opacity="0.22"/>
      <stop offset="100%" stop-color="#110D0A" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="ribbon" x1="20%" y1="0%" x2="95%" y2="100%">
      <stop offset="0%" stop-color="#FB923C" stop-opacity="0.24"/>
      <stop offset="55%" stop-color="{$accent}" stop-opacity="0.35"/>
      <stop offset="100%" stop-color="#110D0A" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <rect width="800" height="450" fill="#110D0A"/>
  <ellipse cx="590" cy="180" rx="340" ry="240" fill="url(#glow)"/>
  <path d="M240 -40 C420 120, 590 160, 860 320 L860 490 C560 380, 360 220, 140 60 Z" fill="url(#ribbon)"/>
  <rect x="44" y="42" width="12" height="12" rx="2.5" fill="#FFFFFF" fill-opacity="0.92"/>
  <rect x="62" y="42" width="12" height="12" rx="2.5" fill="{$accent}"/>
  <text x="88" y="53" fill="#B5B0AC" font-family="Inter, system-ui, sans-serif" font-size="13" font-weight="600" letter-spacing="1.4">{$safeCategory}</text>
  <text x="44" y="290" fill="#FFFFFF" font-family="Inter, system-ui, sans-serif" font-size="32" font-weight="500">{$safeTitle}</text>
  <text x="44" y="330" fill="#B5B0AC" font-family="Inter, system-ui, sans-serif" font-size="16">{$safeSubtitle}</text>
  <line x1="44" y1="382" x2="756" y2="382" stroke="#FFFFFF" stroke-opacity="0.12"/>
  <text x="44" y="410" fill="#F47A38" font-family="JetBrains Mono, monospace" font-size="12">UNKNOWN.PORTFOLIO</text>
  <text x="756" y="410" text-anchor="end" fill="#B5B0AC" font-family="JetBrains Mono, monospace" font-size="12">800x450</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin & Test Users
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'              => 'Regular User',
                'password'          => Hash::make('password'),
                'role'              => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Categories
        $webDev = Category::updateOrCreate(['name' => 'Web Development'], ['slug' => 'web-development']);
        $mobileDev = Category::updateOrCreate(['name' => 'Mobile App'], ['slug' => 'mobile-app']);
        $uiux = Category::updateOrCreate(['name' => 'UI/UX Design'], ['slug' => 'ui-ux-design']);
        $machineLearning = Category::updateOrCreate(['name' => 'Data & AI'], ['slug' => 'data-ai']);

        // Technologies
        $laravel  = Technology::firstOrCreate(['name' => 'Laravel'], ['color' => '#E04F1F']);
        $tailwind = Technology::firstOrCreate(['name' => 'Tailwind CSS'], ['color' => '#06B6D4']);
        $alpine   = Technology::firstOrCreate(['name' => 'Alpine.js'], ['color' => '#38BDF8']);
        $mysql    = Technology::firstOrCreate(['name' => 'MySQL'], ['color' => '#F47A38']);

        // Skills
        Skill::firstOrCreate(['name' => 'PHP & Laravel'], ['description' => 'Backend development with Laravel ecosystem', 'level' => 90]);
        Skill::firstOrCreate(['name' => 'Tailwind CSS'], ['description' => 'Utility-first modern styling', 'level' => 85]);
        Skill::firstOrCreate(['name' => 'JavaScript / Alpine.js'], ['description' => 'Interactive UI features', 'level' => 80]);
        Skill::firstOrCreate(['name' => 'Database Design & MySQL'], ['description' => 'Relational schemas and indexing', 'level' => 75]);
        Skill::firstOrCreate(['name' => 'RESTful API & Integration'], ['description' => 'API contracts and services', 'level' => 85]);

        // Experiences
        if (Experience::count() === 0) {
            Experience::create([
                'position'    => 'Full-stack Web Developer',
                'company'     => 'Digital Creative Agency',
                'start_year'  => '2024',
                'end_year'    => null,
                'description' => 'Mengembangkan aplikasi web berbasis Laravel dan Tailwind CSS untuk klien internasional.',
            ]);
            Experience::create([
                'position'    => 'Junior Frontend Developer',
                'company'     => 'Software House Nusantara',
                'start_year'  => '2022',
                'end_year'    => '2024',
                'description' => 'Membangun antarmuka interaktif yang responsif dan terhubung dengan backend REST API.',
            ]);
        }

        // Educations
        if (Education::count() === 0) {
            Education::create([
                'degree'      => 'S1 Teknik Informatika',
                'institution' => 'Universitas Gadjah Mada',
                'start_year'  => '2022',
                'end_year'    => null,
                'gpa'         => '3.85 / 4.00',
            ]);
            Education::create([
                'degree'      => 'SMA Negeri 1',
                'institution' => 'Jurusan MIPA',
                'start_year'  => '2019',
                'end_year'    => '2022',
                'gpa'         => null,
            ]);
        }

        // Sample Contacts
        if (Contact::count() === 0) {
            Contact::create([
                'name'    => 'Budi Santoso',
                'email'   => 'budi@example.com',
                'subject' => 'Kolaborasi Sistem Kampus',
                'message' => 'Halo, kami tertarik berdiskusi mengenai pengembangan portal akademik.',
                'is_read' => false,
            ]);
            Contact::create([
                'name'    => 'Rina Wijaya',
                'email'   => 'rina@example.com',
                'subject' => 'Permintaan Penawaran Landing Page',
                'message' => 'Apakah tersedia untuk mengerjakan aplikasi katalog produk bulan depan?',
                'is_read' => false,
            ]);
            Contact::create([
                'name'    => 'Dimas Pratama',
                'email'   => 'dimas@example.com',
                'subject' => 'Tanya Arsitektur REST API',
                'message' => 'Terima kasih atas dokumentasi API yang sudah dibagikan sebelumnya.',
                'is_read' => true,
            ]);
        }

        // 22 Sample Projects (18 published + 4 draft) with generated SVG thumbnails & gallery
        $projects = [
            [
                'title'        => 'Portfolio & Project Showcase Platform',
                'slug'         => 'portfolio-project-showcase-platform',
                'description'  => 'Platform pengelolaan portofolio proyek terintegrasi dengan galeri lightbox dan dashboard statistik.',
                'tech'         => 'Laravel, Tailwind CSS, Alpine.js, MySQL',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-01-15',
                'link'         => 'https://github.com/example/portfolio-platform',
            ],
            [
                'title'        => 'E-Commerce Marketplace App',
                'slug'         => 'e-commerce-marketplace-app',
                'description'  => 'Sistem e-commerce dengan integrasi payment gateway, multi-vendor, dan pelacakan pesanan.',
                'tech'         => 'Laravel, Vue.js, MySQL, Redis',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-02-10',
                'link'         => 'https://github.com/example/marketplace-app',
            ],
            [
                'title'        => 'Mobile Task & Habit Tracker',
                'slug'         => 'mobile-task-habit-tracker',
                'description'  => 'Aplikasi seluler produktivitas untuk melacak kebiasaan harian dan tugas tim.',
                'tech'         => 'Flutter, Firebase, REST API',
                'category'     => $mobileDev,
                'technology'   => $alpine,
                'status'       => 'draft',
                'project_date' => '2026-02-20',
            ],
            [
                'title'        => 'Sistem Informasi Akademik Kampus',
                'slug'         => 'sistem-informasi-akademik-kampus',
                'description'  => 'Aplikasi manajemen KRS, jadwal kuliah, nilai mahasiswa, dan presensi berbasis web.',
                'tech'         => 'Laravel, MySQL, Tailwind CSS',
                'category'     => $webDev,
                'technology'   => $mysql,
                'status'       => 'published',
                'project_date' => '2026-03-05',
            ],
            [
                'title'        => 'Landing Page SaaS Analytics',
                'slug'         => 'landing-page-saas-analytics',
                'description'  => 'Desain antarmuka modern dan responsif untuk produk analitik bisnis berbasis cloud.',
                'tech'         => 'Tailwind CSS, Alpine.js',
                'category'     => $uiux,
                'technology'   => $tailwind,
                'status'       => 'published',
                'project_date' => '2026-03-18',
            ],
            [
                'title'        => 'Dashboard Prediksi Penjualan AI',
                'slug'         => 'dashboard-prediksi-penjualan-ai',
                'description'  => 'Visualisasi data historis dan prediksi tren penjualan menggunakan model machine learning.',
                'tech'         => 'Python, Laravel, MySQL',
                'category'     => $machineLearning,
                'technology'   => $mysql,
                'status'       => 'published',
                'project_date' => '2026-04-02',
            ],
            [
                'title'        => 'Aplikasi Kasir & Inventori Toko',
                'slug'         => 'aplikasi-kasir-inventori-toko',
                'description'  => 'Point of Sale (POS) dengan manajemen stok real-time dan laporan laba rugi harian.',
                'tech'         => 'Laravel, MySQL, Alpine.js',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-04-22',
            ],
            [
                'title'        => 'UI Kit Design System Nusantara',
                'slug'         => 'ui-kit-design-system-nusantara',
                'description'  => 'Kumpulan komponen UI yang konsisten dan aksesibel untuk pengembangan aplikasi web.',
                'tech'         => 'Tailwind CSS, Figma',
                'category'     => $uiux,
                'technology'   => $tailwind,
                'status'       => 'published',
                'project_date' => '2026-05-11',
            ],
            [
                'title'        => 'Aplikasi Booking Klinik Kesehatan',
                'slug'         => 'aplikasi-booking-klinik-kesehatan',
                'description'  => 'Pendaftaran pasien online, antrean poliklinik, dan rekam medis elektronik.',
                'tech'         => 'Laravel, Tailwind CSS, MySQL',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-06-01',
            ],
            [
                'title'        => 'Chatbot Layanan Pelanggan',
                'slug'         => 'chatbot-layanan-pelanggan',
                'description'  => 'Asisten virtual otomatis untuk menjawab pertanyaan umum pelanggan secara real-time.',
                'tech'         => 'Alpine.js, REST API, MySQL',
                'category'     => $machineLearning,
                'technology'   => $alpine,
                'status'       => 'published',
                'project_date' => '2026-06-19',
            ],
            [
                'title'        => 'Aplikasi Absensi GPS Karyawan',
                'slug'         => 'aplikasi-absensi-gps-karyawan',
                'description'  => 'Presensi berbasis lokasi dan swafoto dengan rekapitulasi lembur dan cuti.',
                'tech'         => 'Flutter, Laravel, MySQL',
                'category'     => $mobileDev,
                'technology'   => $mysql,
                'status'       => 'published',
                'project_date' => '2026-07-08',
            ],
            [
                'title'        => 'Portal Berita & Majalah Digital',
                'slug'         => 'portal-berita-majalah-digital',
                'description'  => 'CMS publikasi artikel dengan kategori, pencarian cepat, dan mode baca.',
                'tech'         => 'Laravel, Tailwind CSS',
                'category'     => $webDev,
                'technology'   => $tailwind,
                'status'       => 'draft',
                'project_date' => '2026-08-14',
            ],
            [
                'title'        => 'Sistem Manajemen Event Kampus',
                'slug'         => 'sistem-manajemen-event-kampus',
                'description'  => 'Pendaftaran peserta seminar, QR check-in panitia, dan penerbitan sertifikat otomatis.',
                'tech'         => 'Laravel, Tailwind CSS, MySQL',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-08-25',
            ],
            [
                'title'        => 'Katalog Produk UMKM Yogyakarta',
                'slug'         => 'katalog-produk-umkm-yogyakarta',
                'description'  => 'Direktori produk kerajinan lokal lengkap dengan filter kategori, pencarian, dan kontak penjual.',
                'tech'         => 'Laravel, Alpine.js, Tailwind CSS',
                'category'     => $webDev,
                'technology'   => $tailwind,
                'status'       => 'published',
                'project_date' => '2026-09-03',
            ],
            [
                'title'        => 'Sistem Pelacakan Pengiriman Kurir',
                'slug'         => 'sistem-pelacakan-pengiriman-kurir',
                'description'  => 'Aplikasi seluler dan API pelacakan resi paket secara bertahap dari gudang ke penerima.',
                'tech'         => 'Laravel, REST API, MySQL',
                'category'     => $mobileDev,
                'technology'   => $mysql,
                'status'       => 'published',
                'project_date' => '2026-09-17',
            ],
            [
                'title'        => 'Audit Aksesibilitas Web Otomatis',
                'slug'         => 'audit-aksesibilitas-web-otomatis',
                'description'  => 'Dashboard pemeriksaan kontras warna, struktur heading, dan kelengkapan label form.',
                'tech'         => 'Alpine.js, Tailwind CSS',
                'category'     => $uiux,
                'technology'   => $alpine,
                'status'       => 'published',
                'project_date' => '2026-09-29',
            ],
            [
                'title'        => 'Klasifikasi Sentimen Ulasan Produk',
                'slug'         => 'klasifikasi-sentimen-ulasan-produk',
                'description'  => 'Pipeline pemrosesan teks ulasan pelanggan untuk memetakan sentimen positif dan keluhan.',
                'tech'         => 'Python, Laravel, MySQL',
                'category'     => $machineLearning,
                'technology'   => $mysql,
                'status'       => 'published',
                'project_date' => '2026-10-08',
            ],
            [
                'title'        => 'Portal Donasi & Transparansi Dana',
                'slug'         => 'portal-donasi-transparansi-dana',
                'description'  => 'Platform penggalangan dana sosial dengan catatan penyaluran terbuka dan bukti transaksi.',
                'tech'         => 'Laravel, Tailwind CSS, MySQL',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-10-19',
            ],
            [
                'title'        => 'Aplikasi Reservasi Ruang Laboratorium',
                'slug'         => 'aplikasi-reservasi-ruang-laboratorium',
                'description'  => 'Penjadwalan penggunaan ruang praktikum, persetujuan kepala lab, dan deteksi bentrok jadwal.',
                'tech'         => 'Laravel, Alpine.js, MySQL',
                'category'     => $webDev,
                'technology'   => $laravel,
                'status'       => 'published',
                'project_date' => '2026-10-30',
            ],
            [
                'title'        => 'Desain Antarmuka Dompet Digital',
                'slug'         => 'desain-antarmuka-dompet-digital',
                'description'  => 'Eksplorasi alur transaksi QRIS, riwayat mutasi, dan kartu kontrol anggaran bulanan.',
                'tech'         => 'Figma, Tailwind CSS',
                'category'     => $uiux,
                'technology'   => $tailwind,
                'status'       => 'published',
                'project_date' => '2026-11-12',
            ],
            [
                'title'        => 'Sistem Monitoring Kualitas Udara IoT',
                'slug'         => 'sistem-monitoring-kualitas-udara-iot',
                'description'  => 'Pengumpulan data sensor PM2.5 dan CO2 lewat endpoint API dengan peringatan ambang batas.',
                'tech'         => 'Laravel, MySQL, Alpine.js',
                'category'     => $machineLearning,
                'technology'   => $alpine,
                'status'       => 'draft',
                'project_date' => '2026-11-24',
            ],
            [
                'title'        => 'Aplikasi Catatan Keuangan Mahasiswa',
                'slug'         => 'aplikasi-catatan-keuangan-mahasiswa',
                'description'  => 'Pencatatan pemasukan dan pengeluaran harian ringan untuk perangkat mobile.',
                'tech'         => 'Flutter, REST API, MySQL',
                'category'     => $mobileDev,
                'technology'   => $mysql,
                'status'       => 'draft',
                'project_date' => '2026-12-01',
            ],
        ];

        $accents = ['#E04F1F', '#F47A38', '#10B981', '#38BDF8'];

        foreach ($projects as $index => $item) {
            $slug = $item['slug'];
            $categoryModel = $item['category'];
            $technologyModel = $item['technology'];
            $accent = $accents[$index % count($accents)];

            $thumbPath = $this->generateProjectSvg(
                "projects/thumbnails/{$slug}.svg",
                $item['title'],
                $categoryModel->name,
                $item['tech'],
                $accent
            );

            $project = Project::updateOrCreate(
                ['slug' => $slug],
                [
                    'title'        => $item['title'],
                    'description'  => $item['description'],
                    'tech'         => $item['tech'],
                    'link'         => $item['link'] ?? null,
                    'category_id'  => $categoryModel->id,
                    'tech_id'      => $technologyModel->id,
                    'status'       => $item['status'],
                    'project_date' => $item['project_date'],
                    'thumbnail'    => $thumbPath,
                ]
            );

            // Generate 2 gallery SVG images for the first 6 published projects
            if ($index < 6 && $project->status === 'published') {
                foreach ([1 => 'Tampilan Utama & Alur Kerja', 2 => 'Detail Fitur & Pengelolaan Data'] as $order => $caption) {
                    $galleryPath = $this->generateProjectSvg(
                        "projects/gallery/{$slug}-{$order}.svg",
                        "{$item['title']} #{$order}",
                        "Galeri · {$categoryModel->name}",
                        $caption,
                        $accent
                    );

                    ProjectImage::firstOrCreate(
                        [
                            'project_id' => $project->id,
                            'image'      => $galleryPath,
                        ],
                        [
                            'caption'    => $caption,
                            'sort_order' => $order,
                        ]
                    );
                }
            }
        }
    }
}
