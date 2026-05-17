@extends('layouts.admin')

@section('page-title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- Projects Stat --}}
    <div class="glass-card p-6 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-project-diagram text-5xl"></i>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 font-medium">Total Projects</p>
                <h3 class="text-3xl font-bold mt-1">{{ \App\Models\Project::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                <i class="fas fa-code"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs">
            <span class="text-emerald-400 font-bold"><i class="fas fa-arrow-up"></i> Live</span>
            <span class="text-gray-500 ml-2">Showcased on site</span>
        </div>
    </div>

    {{-- Skills Stat --}}
    <div class="glass-card p-6 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-laptop-code text-5xl"></i>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 font-medium">Expertise</p>
                <h3 class="text-3xl font-bold mt-1">{{ \App\Models\Skill::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 flex items-center justify-center text-purple-400">
                <i class="fas fa-brain"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs">
            <span class="text-purple-400 font-bold">Skills</span>
            <span class="text-gray-500 ml-2">across {{ \App\Models\Skill::distinct('category')->count() }} categories</span>
        </div>
    </div>

    {{-- Messages Stat --}}
    <div class="glass-card p-6 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-envelope text-5xl"></i>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 font-medium">Inquiries</p>
                <h3 class="text-3xl font-bold mt-1">{{ \App\Models\ContactMessage::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-pink-500/20 flex items-center justify-center text-pink-400">
                <i class="fas fa-comment-dots"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs">
            @php $newMsg = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
            <span class="{{ $newMsg > 0 ? 'text-pink-400' : 'text-gray-500' }} font-bold">{{ $newMsg }} New</span>
            <span class="text-gray-500 ml-2">unread messages</span>
        </div>
    </div>

    {{-- Years Coding Stat --}}
    <div class="glass-card p-6 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-user-clock text-5xl"></i>
        </div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 font-medium">Experience</p>
                <h3 class="text-3xl font-bold mt-1">3+</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-500/20 flex items-center justify-center text-blue-400">
                <i class="fas fa-history"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs">
            <span class="text-blue-400 font-bold">Years</span>
            <span class="text-gray-500 ml-2">Building modern apps</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Recent Messages --}}
    <div class="lg:col-span-2 glass-card overflow-hidden">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <h3 class="font-bold flex items-center"><i class="fas fa-paper-plane mr-2 text-indigo-400"></i> Recent Inquiries</h3>
            <a href="{{ route('admin.contacts.index') }}" class="text-xs text-indigo-400 hover:underline">View All</a>
        </div>
        <div class="divide-y divide-white/5">
            @forelse(\App\Models\ContactMessage::latest()->take(5)->get() as $message)
            <div class="p-6 flex items-start space-x-4 hover:bg-white/5 transition-colors">
                <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-xs font-bold">
                    {{ substr($message->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-bold text-sm truncate">{{ $message->name }}</h4>
                        <span class="text-[10px] text-gray-500">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-gray-400 truncate">{{ $message->subject }}</p>
                </div>
                @if($message->status == 'new')
                    <span class="w-2 h-2 rounded-full bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.5)]"></span>
                @endif
            </div>
            @empty
            <div class="p-10 text-center text-gray-500 text-sm">
                No messages yet.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="space-y-6">
        <div class="glass-card p-6">
            <h3 class="font-bold mb-4 flex items-center"><i class="fas fa-bolt mr-2 text-yellow-400"></i> Quick Actions</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.projects.create') }}" class="p-4 bg-white/5 rounded-xl text-center hover:bg-indigo-500/20 transition-all group">
                    <i class="fas fa-plus mb-2 text-indigo-400 group-hover:scale-110 transition-transform"></i>
                    <p class="text-[10px] font-bold uppercase tracking-wider">Project</p>
                </a>
                <a href="{{ route('admin.skills.create') }}" class="p-4 bg-white/5 rounded-xl text-center hover:bg-purple-500/20 transition-all group">
                    <i class="fas fa-plus mb-2 text-purple-400 group-hover:scale-110 transition-transform"></i>
                    <p class="text-[10px] font-bold uppercase tracking-wider">Skill</p>
                </a>
            </div>
        </div>

        <div class="glass-card p-6 bg-gradient-to-br from-indigo-600/20 to-purple-600/20 border-indigo-500/20">
            <h3 class="font-bold text-white mb-2">Welcome Back!</h3>
            <p class="text-xs text-gray-400 leading-relaxed">
                Your portfolio looks great today. You have {{ \App\Models\ContactMessage::where('status', 'new')->count() }} new messages waiting for your response.
            </p>
            <button class="mt-4 w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition-all shadow-lg shadow-indigo-500/20">
                Generate Site Report
            </button>
        </div>
    </div>
</div>
@endsection
