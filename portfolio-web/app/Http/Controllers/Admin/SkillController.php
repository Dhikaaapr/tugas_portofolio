<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Tampilkan daftar semua skills.
     */
    public function index()
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();
        return view('admin.skills.index', compact('skills'));
    }

    /**
     * Tampilkan form untuk membuat skill baru.
     */
    public function create()
    {
        return view('admin.skills.create');
    }

    /**
     * Simpan skill baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'proficiency' => 'required|integer|min:1|max:5',
            'icon' => 'nullable|string|max:255',
        ]);

        Skill::create($validated);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Skill berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit skill.
     */
    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    /**
     * Update skill di database.
     */
    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'proficiency' => 'required|integer|min:1|max:5',
            'icon' => 'nullable|string|max:255',
        ]);

        $skill->update($validated);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Skill berhasil diupdate!');
    }

    /**
     * Hapus skill dari database.
     */
    public function destroy(Skill $skill)
    {
        try {
            $skill->delete();
            return redirect()->route('admin.skills.index')
                ->with('success', 'Skill berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.skills.index')
                ->with('error', 'Error menghapus skill: ' . $e->getMessage());
        }
    }
}
