<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portfolio\GetProjects;
use App\Http\Resources\Portfolio\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioController extends Controller
{
    //
    public function projects(GetProjects $request): JsonResource
    {
        $query = $request->validated();
    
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
                    $w->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('tech', 'like', '%' . $search . '%');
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

        return ProjectResource::collection($projects);
    }

    public function show(Project $project): JsonResource
    {
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technology', 'images']);

        return new ProjectResource($project);
    }
}
