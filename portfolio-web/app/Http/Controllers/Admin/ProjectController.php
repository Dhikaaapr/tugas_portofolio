<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Tampilkan daftar semua projects.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Tampilkan form untuk membuat project baru.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Simpan project baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'image_url' => 'required|string|max:255',
            'technologies' => 'required|string',
            'github_link' => 'required|string|max:255',
            'live_link' => 'nullable|string|max:255',
            'category' => 'required|string|max:50',
        ]);

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit project.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update project di database.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'image_url' => 'required|string|max:255',
            'technologies' => 'required|string',
            'github_link' => 'required|string|max:255',
            'live_link' => 'nullable|string|max:255',
            'category' => 'required|string|max:50',
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil diupdate!');
    }

    /**
     * Hapus project dari database.
     */
    public function destroy(Project $project)
    {
        try {
            $project->delete();
            return redirect()->route('admin.projects.index')
                ->with('success', 'Project berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Error menghapus project: ' . $e->getMessage());
        }
    }
}
