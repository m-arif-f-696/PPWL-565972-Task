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
        $webDev = Category::firstOrCreate(['name' => 'Web Development']);
        $mobileDev = Category::firstOrCreate(['name' => 'Mobile App']);
        $uiux = Category::firstOrCreate(['name' => 'UI/UX Design']);
        $machineLearning = Category::firstOrCreate(['name' => 'Data & AI']);

        // Technologies
        Technology::firstOrCreate(['name' => 'Laravel', 'color' => '#f53003']);
        Technology::firstOrCreate(['name' => 'Tailwind CSS', 'color' => '#06b6d4']);
        Technology::firstOrCreate(['name' => 'Alpine.js', 'color' => '#4bc0c0']);
        Technology::firstOrCreate(['name' => 'MySQL', 'color' => '#00758f']);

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

        // Projects sample if empty
        if (Project::count() === 0) {
            Project::create([
                'title'       => 'Portfolio & Project Showcase Platform',
                'slug'        => 'portfolio-project-showcase-platform',
                'description' => 'Platform pengelolaan portofolio proyek terintegrasi dengan galeri lightbox dan dashboard statistik.',
                'tech'        => 'Laravel, Tailwind CSS, Alpine.js, MySQL',
                'category_id' => $webDev->id,
                'status'      => 'published',
            ]);

            Project::create([
                'title'       => 'E-Commerce Marketplace App',
                'slug'        => 'e-commerce-marketplace-app',
                'description' => 'Sistem e-commerce dengan integrasi payment gateway, multi-vendor, dan pelacakan pesanan.',
                'tech'        => 'Laravel, Vue.js, MySQL, Redis',
                'category_id' => $webDev->id,
                'status'      => 'published',
            ]);

            Project::create([
                'title'       => 'Mobile Task & Habit Tracker',
                'slug'        => 'mobile-task-habit-tracker',
                'description' => 'Aplikasi seluler produktivitas untuk melacak kebiasaan harian dan tugas tim.',
                'tech'        => 'Flutter, Firebase, REST API',
                'category_id' => $mobileDev->id,
                'status'      => 'draft',
            ]);
        }
    }
}
