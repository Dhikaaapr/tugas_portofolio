@extends('layouts.admin')

@section('page-title', 'Professional Journey')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">Managing your career timeline and projects.</p>
    </div>
    <a href="{{ route('admin.experience.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20 glow-button">
        <i class="fas fa-plus mr-2"></i> Add Journey
    </a>
</div>

<div class="space-y-4">
    @forelse($experiences as $experience)
    <div class="glass-card p-6 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 group hover:border-indigo-500/30 transition-all">
        <div class="flex items-start space-x-6 flex-1 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-white/5 flex items-center justify-center text-2xl text-indigo-400 border border-white/5 group-hover:scale-110 transition-transform flex-shrink-0">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h4 class="text-lg font-bold text-white truncate">{{ $experience->company }}</h4>
                    <span class="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 text-[9px] font-black uppercase tracking-widest rounded border border-indigo-500/20">
                        {{ $experience->position }}
                    </span>
                </div>
                
                <div class="flex flex-wrap items-center gap-4 text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-3">
                    <span><i class="far fa-calendar-alt mr-1 text-indigo-500"></i> {{ $experience->start_date }} - {{ $experience->end_date ?: 'Present' }}</span>
                    @if($experience->location)
                        <span><i class="fas fa-map-marker-alt mr-1 text-indigo-500"></i> {{ $experience->location }}</span>
                    @endif
                </div>

                @if($experience->technologies)
                <div class="flex flex-wrap gap-1 mt-2">
                    @foreach(explode(',', $experience->technologies) as $tech)
                        <span class="text-[9px] text-gray-400 bg-white/5 px-2 py-0.5 rounded border border-white/5">{{ trim($tech) }}</span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <div class="flex items-center space-x-3 ml-auto lg:ml-0">
            <a href="{{ route('admin.experience.edit', $experience) }}" class="w-10 h-10 rounded-xl bg-white/5 text-gray-400 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-all">
                <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.experience.destroy', $experience) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="w-10 h-10 rounded-xl bg-white/5 text-gray-400 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-lg hover:shadow-red-500/20">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="py-20 glass-card text-center text-gray-500">
        <i class="fas fa-history text-4xl mb-4 opacity-20"></i>
        <p>No journey records found.</p>
    </div>
    @endforelse
</div>
@endsection

