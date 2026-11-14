<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin & Test Users
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Regular User',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );

        // Categories
        $webDev = Category::updateOrCreate(['name' => 'Web Development'], ['slug' => 'web-development']);
        $mobileDev = Category::updateOrCreate(['name' => 'Mobile App'], ['slug' => 'mobile-app']);
        $uiux = Category::updateOrCreate(['name' => 'UI/UX Design'], ['slug' => 'ui-ux-design']);
        $machineLearning = Category::updateOrCreate(['name' => 'Data & AI'], ['slug' => 'data-ai']);

        // Technologies
        $laravel  = Technology::firstOrCreate(['name' => 'Laravel'], ['color' => '#f53003']);
        $tailwind = Technology::firstOrCreate(['name' => 'Tailwind CSS'], ['color' => '#06b6d4']);
        $alpine   = Technology::firstOrCreate(['name' => 'Alpine.js'], ['color' => '#4bc0c0']);
        $mysql    = Technology::firstOrCreate(['name' => 'MySQL'], ['color' => '#00758f']);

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

        // Projects sample (12 items for pagination, search, filter & sorting)
        $projects = [
            [
                'title'        => 'Portfolio & Project Showcase Platform',
                'slug'         => 'portfolio-project-showcase-platform',
                'description'  => 'Platform pengelolaan portofolio proyek terintegrasi dengan galeri lightbox dan dashboard statistik.',
                'tech'         => 'Laravel, Tailwind CSS, Alpine.js, MySQL',
                'category_id'  => $webDev->id,
                'tech_id'      => $laravel->id,
                'status'       => 'published',
                'project_date' => '2026-01-15',
            ],
            [
                'title'        => 'E-Commerce Marketplace App',
                'slug'         => 'e-commerce-marketplace-app',
                'description'  => 'Sistem e-commerce dengan integrasi payment gateway, multi-vendor, dan pelacakan pesanan.',
                'tech'         => 'Laravel, Vue.js, MySQL, Redis',
                'category_id'  => $webDev->id,
                'tech_id'      => $laravel->id,
                'status'       => 'published',
                'project_date' => '2026-02-10',
            ],
            [
                'title'        => 'Mobile Task & Habit Tracker',
                'slug'         => 'mobile-task-habit-tracker',
                'description'  => 'Aplikasi seluler produktivitas untuk melacak kebiasaan harian dan tugas tim.',
                'tech'         => 'Flutter, Firebase, REST API',
                'category_id'  => $mobileDev->id,
                'tech_id'      => $alpine->id,
                'status'       => 'draft',
                'project_date' => '2026-02-20',
            ],
            [
                'title'        => 'Sistem Informasi Akademik Kampus',
                'slug'         => 'sistem-informasi-akademik-kampus',
                'description'  => 'Aplikasi manajemen KRS, jadwal kuliah, nilai mahasiswa, dan presensi berbasis web.',
                'tech'         => 'Laravel, MySQL, Tailwind CSS',
                'category_id'  => $webDev->id,
                'tech_id'      => $mysql->id,
                'status'       => 'published',
                'project_date' => '2026-03-05',
            ],
            [
                'title'        => 'Landing Page SaaS Analytics',
                'slug'         => 'landing-page-saas-analytics',
                'description'  => 'Desain antarmuka modern dan responsif untuk produk analitik bisnis berbasis cloud.',
                'tech'         => 'Tailwind CSS, Alpine.js',
                'category_id'  => $uiux->id,
                'tech_id'      => $tailwind->id,
                'status'       => 'published',
                'project_date' => '2026-03-18',
            ],
            [
                'title'        => 'Dashboard Prediksi Penjualan AI',
                'slug'         => 'dashboard-prediksi-penjualan-ai',
                'description'  => 'Visualisasi data historis dan prediksi tren penjualan menggunakan model machine learning.',
                'tech'         => 'Python, Laravel, MySQL',
                'category_id'  => $machineLearning->id,
                'tech_id'      => $mysql->id,
                'status'       => 'published',
                'project_date' => '2026-04-02',
            ],
            [
                'title'        => 'Aplikasi Kasir & Inventori Toko',
                'slug'         => 'aplikasi-kasir-inventori-toko',
                'description'  => 'Point of Sale (POS) dengan manajemen stok real-time dan laporan laba rugi harian.',
                'tech'         => 'Laravel, MySQL, Alpine.js',
                'category_id'  => $webDev->id,
                'tech_id'      => $laravel->id,
                'status'       => 'published',
                'project_date' => '2026-04-22',
            ],
            [
                'title'        => 'UI Kit Design System Nusantara',
                'slug'         => 'ui-kit-design-system-nusantara',
                'description'  => 'Kumpulan komponen UI yang konsisten dan aksesibel untuk pengembangan aplikasi web.',
                'tech'         => 'Tailwind CSS, Figma',
                'category_id'  => $uiux->id,
                'tech_id'      => $tailwind->id,
                'status'       => 'published',
                'project_date' => '2026-05-11',
            ],
            [
                'title'        => 'Aplikasi Booking Klinik Kesehatan',
                'slug'         => 'aplikasi-booking-klinik-kesehatan',
                'description'  => 'Pendaftaran pasien online, antrean poliklinik, dan rekam medis elektronik.',
                'tech'         => 'Laravel, Tailwind CSS, MySQL',
                'category_id'  => $webDev->id,
                'tech_id'      => $laravel->id,
                'status'       => 'published',
                'project_date' => '2026-06-01',
            ],
            [
                'title'        => 'Chatbot Layanan Pelanggan',
                'slug'         => 'chatbot-layanan-pelanggan',
                'description'  => 'Asisten virtual otomatis untuk menjawab pertanyaan umum pelanggan secara real-time.',
                'tech'         => 'Alpine.js, REST API, MySQL',
                'category_id'  => $machineLearning->id,
                'tech_id'      => $alpine->id,
                'status'       => 'published',
                'project_date' => '2026-06-19',
            ],
            [
                'title'        => 'Aplikasi Absensi GPS Karyawan',
                'slug'         => 'aplikasi-absensi-gps-karyawan',
                'description'  => 'Presensi berbasis lokasi dan swafoto dengan rekapitulasi lembur dan cuti.',
                'tech'         => 'Flutter, Laravel, MySQL',
                'category_id'  => $mobileDev->id,
                'tech_id'      => $mysql->id,
                'status'       => 'published',
                'project_date' => '2026-07-08',
            ],
            [
                'title'        => 'Portal Berita & Majalah Digital',
                'slug'         => 'portal-berita-majalah-digital',
                'description'  => 'CMS publikasi artikel dengan kategori, pencarian cepat, dan mode baca.',
                'tech'         => 'Laravel, Tailwind CSS',
                'category_id'  => $webDev->id,
                'tech_id'      => $tailwind->id,
                'status'       => 'draft',
                'project_date' => '2026-08-14',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }
    }
}
