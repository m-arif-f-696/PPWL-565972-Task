<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    public function test_public_portfolio_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/experience')->assertStatus(200);
        $this->get('/education')->assertStatus(200);
        $this->get('/skills')->assertStatus(200);
        $this->get('/resume')->assertStatus(200);
        $this->get('/projects')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }

    public function test_projects_search_category_technology_filter_and_pagination_preserve_query_string(): void
    {
        $web = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $mobile = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);
        $laravel = Technology::create(['name' => 'Laravel', 'color' => '#E04F1F']);

        for ($i = 1; $i <= 6; $i++) {
            Project::create([
                'title' => "Laravel Portal {$i}",
                'description' => 'Sistem web terintegrasi dengan Laravel.',
                'tech' => 'Laravel, Tailwind',
                'category_id' => $web->id,
                'tech_id' => $laravel->id,
                'status' => 'published',
                'project_date' => "2026-01-0{$i}",
            ]);
        }

        Project::create([
            'title' => 'Aplikasi Mobile Lain',
            'description' => 'Aplikasi mobile terpisah.',
            'tech' => 'Flutter',
            'category_id' => $mobile->id,
            'status' => 'published',
        ]);

        $response = $this->get('/projects?search=Laravel&category=web-app&technology=' . $laravel->id . '&per_page=5&page=2');

        $response->assertStatus(200);
        $response->assertSee('Laravel Portal');
        $response->assertDontSee('Aplikasi Mobile Lain');
        $response->assertSee('search=Laravel', false);
        $response->assertSee('category=web-app', false);
    }

    public function test_guest_can_view_published_project_detail_but_not_draft(): void
    {
        $published = Project::create([
            'title' => 'Proyek Publik',
            'description' => 'Deskripsi proyek publik.',
            'status' => 'published',
        ]);

        $draft = Project::create([
            'title' => 'Proyek Rahasia',
            'description' => 'Deskripsi proyek draft.',
            'status' => 'draft',
        ]);

        $this->get(route('projects.detail', $published))->assertStatus(200)->assertSee('Proyek Publik');
        $this->get(route('projects.detail', $draft))->assertStatus(404);
    }

    public function test_guest_and_non_admin_cannot_access_admin_and_project_mutation_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/projects/create')->assertRedirect('/login');
        $this->post('/projects', ['title' => 'Hack', 'description' => 'Hack desc'])->assertRedirect('/login');

        $regularUser = User::factory()->create(['role' => 'user']);
        $this->actingAs($regularUser)->get('/dashboard')->assertStatus(403);
        $this->actingAs($regularUser)->get('/projects/create')->assertStatus(403);
    }

    public function test_admin_can_create_project_with_valid_thumbnail_and_validation_rejects_invalid_input(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $category = Category::create(['name' => 'Web', 'slug' => 'web']);

        $invalid = $this->actingAs($admin)->post(route('projects.store'), [
            'title' => '',
            'description' => 'ab',
            'thumbnail' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ]);
        $invalid->assertSessionHasErrors(['title', 'description', 'thumbnail']);

        $valid = $this->actingAs($admin)->post(route('projects.store'), [
            'title' => 'Aplikasi Inventori Baru',
            'description' => 'Deskripsi lengkap aplikasi inventori berbasis Laravel.',
            'tech' => 'Laravel, MySQL',
            'category_id' => $category->id,
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 640, 480),
        ]);

        $valid->assertRedirect(route('dashboard.index'));
        $project = Project::where('title', 'Aplikasi Inventori Baru')->firstOrFail();
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_admin_can_update_thumbnail_deleting_old_file_and_soft_delete_restore_force_delete(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();

        $oldPath = UploadedFile::fake()->image('old.jpg', 500, 400)->store('projects/thumbnails', 'public');
        $project = Project::create([
            'title' => 'Proyek Lama',
            'description' => 'Deskripsi lama.',
            'status' => 'published',
            'thumbnail' => $oldPath,
        ]);

        $this->actingAs($admin)->put(route('projects.update', $project), [
            'title' => 'Proyek Diperbarui',
            'description' => 'Deskripsi baru yang diperbarui.',
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->image('new.jpg', 600, 450),
        ])->assertRedirect(route('dashboard.index'));

        $project->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->thumbnail);

        $this->actingAs($admin)->delete(route('projects.destroy', $project))->assertRedirect(route('dashboard.index'));
        $this->assertSoftDeleted($project);

        $this->actingAs($admin)->post(route('dashboard.projects.restore', $project->id))->assertRedirect(route('dashboard.index'));
        $this->assertNotSoftDeleted($project);

        $this->actingAs($admin)->delete(route('projects.destroy', $project));
        $this->actingAs($admin)->delete(route('dashboard.projects.forceDelete', $project->id))->assertRedirect(route('dashboard.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($project->thumbnail);
    }

    public function test_admin_can_upload_update_and_delete_project_gallery_images(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $project = Project::create([
            'title' => 'Proyek Galeri',
            'description' => 'Deskripsi proyek galeri.',
            'status' => 'published',
        ]);

        $this->actingAs($admin)->post(route('projects.gallery.store', $project), [
            'images' => [
                UploadedFile::fake()->image('shot1.png', 600, 450),
                UploadedFile::fake()->image('shot2.png', 600, 450),
            ],
        ])->assertSessionHas('success');

        $project->load('images');
        $this->assertCount(2, $project->images);
        $firstImage = $project->images->first();

        $this->actingAs($admin)->put(route('projects.gallery.update', [$project, $firstImage]), [
            'caption' => 'Tampilan Dashboard',
        ])->assertSessionHas('success');
        $this->assertSame('Tampilan Dashboard', $firstImage->fresh()->caption);

        $this->actingAs($admin)->delete(route('projects.gallery.destroy', [$project, $firstImage]))
            ->assertSessionHas('success');
        $this->assertCount(1, $project->fresh()->images);
        Storage::disk('public')->assertMissing($firstImage->image);
    }

    public function test_contact_form_queues_notification_and_enforces_rate_limit(): void
    {
        Queue::fake();

        for ($i = 1; $i <= 3; $i++) {
            $this->post(route('contact.store'), [
                'name' => "Pengirim {$i}",
                'email' => "user{$i}@example.com",
                'subject' => 'Pertanyaan Proyek',
                'message' => 'Ini adalah pesan pengujian untuk form kontak.',
            ])->assertSessionHas('success');
        }

        Queue::assertPushed(SendContactNotification::class, 3);
        $this->assertDatabaseCount('contacts', 0);

        // Request ke-4 dalam 1 menit harus terkena throttle:contact (429)
        $this->post(route('contact.store'), [
            'name' => 'Pengirim 4',
            'email' => 'user4@example.com',
            'subject' => 'Spam',
            'message' => 'Pesan keempat yang melebihi batas rate limit.',
        ])->assertStatus(429);
    }

    public function test_contact_job_persists_contact_when_processed(): void
    {
        $job = new SendContactNotification([
            'name' => 'Pengirim',
            'email' => 'pengirim@example.com',
            'subject' => 'Pertanyaan',
            'message' => 'Ini adalah pesan pengujian untuk form kontak.',
        ]);

        $job->handle();

        $this->assertDatabaseHas('contacts', [
            'email' => 'pengirim@example.com',
            'name' => 'Pengirim',
        ]);
    }

    public function test_admin_can_manage_skills_and_experiences_and_flush_cache(): void
    {
        $admin = $this->makeAdmin();

        Cache::put('portfolio.skills', ['stale'], 3600);
        $this->actingAs($admin)->post(route('dashboard.skills.store'), [
            'name' => 'Docker',
            'description' => 'Containerization',
            'level' => 85,
        ])->assertRedirect(route('dashboard.skills.index'));

        $this->assertFalse(Cache::has('portfolio.skills'));
        $skill = Skill::where('name', 'Docker')->firstOrFail();

        $this->actingAs($admin)->put(route('dashboard.skills.update', $skill), [
            'name' => 'Docker & Compose',
            'description' => 'Container orchestration',
            'level' => 90,
        ])->assertRedirect(route('dashboard.skills.index'));
        $this->assertSame(90, $skill->fresh()->level);

        Cache::put('portfolio.experiences', ['stale'], 3600);
        $this->actingAs($admin)->post(route('dashboard.experiences.store'), [
            'position' => 'Backend Engineer',
            'company' => 'PT Teknologi Maju',
            'start_year' => '2025',
            'end_year' => '',
            'description' => 'Membangun REST API Laravel.',
        ])->assertRedirect(route('dashboard.experiences.index'));

        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertDatabaseHas('experiences', ['position' => 'Backend Engineer']);
    }

    public function test_api_returns_published_projects_and_categories_json(): void
    {
        $category = Category::create(['name' => 'Backend', 'slug' => 'backend']);
        $tech = Technology::create(['name' => 'Laravel', 'color' => '#E04F1F']);
        $published = Project::create([
            'title' => 'API Gateway',
            'description' => 'Service API.',
            'category_id' => $category->id,
            'tech_id' => $tech->id,
            'status' => 'published',
        ]);
        $draft = Project::create([
            'title' => 'Hidden Draft',
            'description' => 'Draft only.',
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        $this->getJson('/api/projects')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'API Gateway');

        $this->getJson('/api/projects/' . $published->slug)
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'API Gateway');

        $this->getJson('/api/projects/' . $draft->slug)
            ->assertStatus(404);

        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Backend');

        $this->getJson('/api/technologies')
            ->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Laravel');
    }

    public function test_admin_can_update_category_and_invalidate_category_cache(): void
    {
        $admin = $this->makeAdmin();
        $category = Category::create(['name' => 'Web Lama', 'slug' => 'web-lama']);

        Cache::put('portfolio.categories', ['cached'], 3600);

        $this->actingAs($admin)->put(route('dashboard.categories.update', $category), [
            'name' => 'Web Modern',
        ])->assertRedirect(route('dashboard.categories.index'));

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertSame('Web Modern', $category->fresh()->name);
        $this->assertSame('web-modern', $category->fresh()->slug);
    }
}
