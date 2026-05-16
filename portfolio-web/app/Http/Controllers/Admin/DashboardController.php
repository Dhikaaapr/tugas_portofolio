<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Experience;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    /**
     * Tampilkan admin dashboard dengan ringkasan data.
     * Menghitung total projects, skills, education, experience,
     * dan contact messages yang belum dibaca.
     */
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'education' => Education::count(),
            'experience' => Experience::count(),
            'messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::where('status', 'new')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
