<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $education = Education::orderBy('start_year', 'desc')->get();
        return view('admin.education.index', compact('education'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.education.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_year' => 'required|string|max:255',
            'end_year' => 'nullable|string|max:255',
            'gpa' => 'nullable|string|max:50',
            'description' => 'required|string',
            'achievements' => 'nullable|string',
        ]);

        Education::create($validated);

        return redirect()->route('admin.education.index')
            ->with('success', 'Academic record published successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Education $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_year' => 'required|string|max:255',
            'end_year' => 'nullable|string|max:255',
            'gpa' => 'nullable|string|max:50',
            'description' => 'required|string',
            'achievements' => 'nullable|string',
        ]);

        $education->update($validated);

        return redirect()->route('admin.education.index')
            ->with('success', 'Academic record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        try {
            $education->delete();
            return redirect()->route('admin.education.index')
                ->with('success', 'Education record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.education.index')
                ->with('error', 'Error deleting education: ' . $e->getMessage());
        }
    }
}
