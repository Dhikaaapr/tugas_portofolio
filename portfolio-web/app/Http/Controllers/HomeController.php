<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Experience;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Home
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Halaman About
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Halaman Skills
     */
    public function skills()
    {
        $skills = Skill::orderBy('category')->get()->groupBy('category');
        return view('skills', compact('skills'));
    }

    /**
     * Halaman Projects
     */
    public function projects()
    {
        $projects = Project::latest()->get();
        return view('projects', compact('projects'));
    }

    /**
     * Halaman Experience
     */
    public function experience()
    {
        $experiences = Experience::orderBy('start_date', 'desc')->get();
        return view('experience', compact('experiences'));
    }

    /**
     * Halaman Education
     */
    public function education()
    {
        $education = Education::orderBy('start_year', 'desc')->get();
        return view('education', compact('education'));
    }

    /**
     * Halaman Contact
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Kirim Pesan Contact
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
