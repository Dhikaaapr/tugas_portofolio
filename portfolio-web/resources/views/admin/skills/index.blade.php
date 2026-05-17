@extends('layouts.admin')

@section('page-title', 'Expertise & Skills')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">Your technical arsenal and proficiencies.</p>
    </div>
    <a href="{{ route('admin.skills.create') }}" class="inline-flex items-center px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-purple-500/20 glow-button">
        <i class="fas fa-plus mr-2"></i> Add New Skill
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($skills as $skill)
    <div class="glass-card p-6 group hover:border-purple-500/30 transition-all">
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center text-xl text-purple-400 group-hover:scale-110 transition-transform">
                @if(Str::contains($skill->icon, '<svg') || Str::contains($skill->icon, 'fa-'))
                    {!! $skill->icon !!}
                @else
                    {{ $skill->icon ?: '🔹' }}
                @endif
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.skills.edit', $skill) }}" class="text-gray-500 hover:text-indigo-400 transition-colors">
                    <i class="fas fa-edit text-sm"></i>
                </a>
                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="text-gray-500 hover:text-red-400 transition-colors shadow-lg hover:shadow-red-500/20">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>

        <h4 class="text-lg font-bold text-white mb-1">{{ $skill->name }}</h4>
        <p class="text-[10px] uppercase font-black tracking-widest text-gray-500 mb-4">{{ $skill->category }}</p>

        <div class="space-y-2">
            <div class="flex items-center justify-between text-[10px] font-bold">
                <span class="text-gray-400">Proficiency</span>
                <span class="text-purple-400">{{ $skill->proficiency }}/5</span>
            </div>
            <div class="h-1.5 w-full bg-white/5 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-purple-600 to-indigo-500 shadow-[0_0_10px_rgba(139,92,246,0.5)]" style="width: {{ ($skill->proficiency / 5) * 100 }}%"></div>
            </div>
        </div>
    </div>
    @empty
    <div class="lg:col-span-3 py-20 glass-card text-center text-gray-500">
        <i class="fas fa-brain text-4xl mb-4 opacity-20"></i>
        <p>No skills added yet.</p>
    </div>
    @endforelse
</div>
@endsection

