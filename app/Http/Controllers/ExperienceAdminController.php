<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceAdminController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderByDesc('start_year')->get();

        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'start_year' => ['required', 'string', 'max:20'],
            'end_year' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($request->boolean('is_current')) {
            $validated['end_year'] = null;
        }

        Experience::create($validated);

        return redirect()->route('dashboard.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'position' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'start_year' => ['required', 'string', 'max:20'],
            'end_year' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($request->boolean('is_current')) {
            $validated['end_year'] = null;
        }

        $experience->update($validated);

        return redirect()->route('dashboard.experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        return redirect()->route('dashboard.experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus.');
    }
}
