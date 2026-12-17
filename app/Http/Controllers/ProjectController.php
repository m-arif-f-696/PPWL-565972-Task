<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->validate([
            'search' => 'nullable|string',
            'category' => 'nullable|exists:categories,slug',
            'technology' => 'nullable|exists:technologies,id',
            'per_page' => 'nullable|integer|in:5,10,15,20,25',
            'page' => 'nullable|integer|min:1',
            'sort' => 'nullable|in:terbaru,terlama,tanggal_terbaru,tanggal_terlama',
        ]);
        // dd($query);
        $options = [5, 10, 15, 20, 25];
        $perPage = in_array((int) $request->per_page, $options) ? (int) $request->per_page : 5;
        $projects = Project::published()
            ->with(['category', 'technology'])
            ->when($query['category'] ?? false, function ($query) use ($request) {
                return $query->whereRelation('category', 'slug', $request->category);
            })
            ->when($query['technology'] ?? false, function ($query, $techId) {
                return $query->where('tech_id', $techId);
            })
            ->when($query['search'] ?? false, function ($query, $search) {
                return $query->where(function ($w) use ($search) {
                    $w->where('title', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%')
                        ->orWhere('tech', 'like', '%'.$search.'%');
                });
            })
            ->when($query['sort'] ?? 'terbaru', function ($query, $sort) {
                return match ($sort) {
                    'terlama' => $query->oldest(),
                    'tanggal_terbaru' => $query->orderByDesc('project_date')->latest(),
                    'tanggal_terlama' => $query->orderBy('project_date')->oldest(),
                    default => $query->latest(),
                };
            })
            ->paginate($perPage, ['*'], 'page')
            ->withQueryString();
        $categories = Cache::remember('portfolio.categories', 3600, fn () => Category::orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'slug' => $category->slug,
                'name' => $category->name,
            ])
            ->all());
        $technologies = Technology::orderBy('name')->get();

        return view('projects.index', compact('projects', 'perPage', 'options', 'categories', 'technologies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('projects.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:5'],
            'tech' => ['nullable', 'string'],
            'link' => ['nullable', 'url'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['nullable', 'in:draft,published'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $validated['status'] = $validated['status'] ?? 'draft';

        $project = Project::create($validated);

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        abort_if($project->status !== 'published' && ! auth()->check(), 404);

        $project->load('category', 'images');

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $categories = Category::all();

        return view('projects.edit', compact('project', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:5'],
            'tech' => ['nullable', 'string'],
            'link' => ['nullable', 'url'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['nullable', 'in:draft,published'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $project->update($validated);

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek dipindahkan ke tempat sampah.');
    }

    public function dashboard(Request $request)
    {
        $options = [4, 8, 12, 16, 20];
        $perPage = in_array((int) $request->per_page, $options) ? (int) $request->per_page : 4;
        $search = $request->query('search');
        $status = $request->query('status');

        $applySearch = function ($query) use ($search) {
            return $query->when($search, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('title', 'like', "%{$s}%")
                        ->orWhere('description', 'like', "%{$s}%")
                        ->orWhere('tech', 'like', "%{$s}%");
                });
            });
        };

        $published = $applySearch(Project::published()->with('category'))
            ->paginate($perPage, ['*'], 'published_page')->withQueryString();
        $drafts = $applySearch(Project::draft()->with('category'))
            ->paginate($perPage, ['*'], 'draft_page')->withQueryString();
        $trashed = $applySearch(Project::trash()->with('category'))
            ->paginate($perPage, ['*'], 'trashed_page')->withQueryString();

        $stats = [
            'totalContacts' => Contact::count(),
            'totalUnreadContacts' => Contact::where('is_read', false)->count(),
            'totalProjects' => Project::count(),
            'totalPublished' => Project::published()->count(),
            'totalDrafts' => Project::draft()->count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'latestProjects' => Project::with('category')->latest()->take(5)->get(),
            'topSkills' => Skill::orderByDesc('level')->take(5)->get(),
            'categories' => Category::withCount('projects')->orderByDesc('projects_count')->get(),
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
            'cacheStatus' => [
                'featured' => Cache::has('portfolio.featured'),
                'skills' => Cache::has('portfolio.skills'),
                'categories' => Cache::has('portfolio.categories'),
                'experiences' => Cache::has('portfolio.experiences'),
                'educations' => Cache::has('portfolio.educations'),
            ],
        ];

        return view('dashboard', array_merge(
            compact('published', 'drafts', 'trashed', 'perPage', 'options', 'search', 'status'),
            $stats
        ));
    }

    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $img) {
            Storage::disk('public')->delete($img->image);
            $img->delete();
        }
        $project->forceDelete();

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil dihapus permanen.');
    }

    public function publish($id)
    {
        $project = Project::draft()->findOrFail($id);
        $project->status = 'published';
        $project->save();

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil dipublish.');
    }

    public function unpublish($id)
    {
        $project = Project::published()->findOrFail($id);
        $project->status = 'draft';
        $project->save();

        return redirect()->route('dashboard.index')
            ->with('success', 'Proyek berhasil diunpublish.');
    }

    public function clearPortfolioCache()
    {
        foreach ([
            'portfolio.featured',
            'portfolio.skills',
            'portfolio.categories',
            'portfolio.experiences',
            'portfolio.educations',
        ] as $key) {
            Cache::forget($key);
        }

        return redirect()->route('dashboard.index')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}
