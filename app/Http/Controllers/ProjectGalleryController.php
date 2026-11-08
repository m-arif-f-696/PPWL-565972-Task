<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    private const LIMIT = 10;

    public function index(Project $project)
    {
        $project->load('images');

        return view('projects.gallery', ['project' => $project, 'limit' => self::LIMIT]);
    }

    public function store(Request $request, Project $project)
    {
        $remaining = max(self::LIMIT - $project->images()->count(), 0);

        $request->validate([
            'images'   => ['required', 'array', 'max:' . $remaining],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'images.max' => 'Maksimal ' . self::LIMIT . " gambar per project. Sisa slot: {$remaining}.",
        ]);

        $order = (int) $project->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image'      => $file->store('projects/gallery', 'public'),
                'sort_order' => ++$order,
            ]);
        }

        return back()->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $image->update($request->validate(['caption' => 'nullable|string|max:150']));

        return back()->with('success', 'Caption diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar dihapus.');
    }
}

