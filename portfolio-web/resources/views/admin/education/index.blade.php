@extends('layouts.admin')

@section('page-title', 'Education History')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">Managing your academic background.</p>
    </div>
    <a href="{{ route('admin.education.create') }}" class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20 glow-button">
        <i class="fas fa-plus mr-2"></i> Add Education
    </a>
</div>

<div class="space-y-4">
    @forelse($education as $edu)
    <div class="glass-card p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 group hover:border-emerald-500/30 transition-all">
        <div class="flex items-center space-x-6 flex-1">
            <div class="w-14 h-14 rounded-2xl bg-white/5 flex items-center justify-center text-2xl text-emerald-400 border border-white/5 group-hover:scale-110 transition-transform">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="min-w-0">
                <h4 class="text-lg font-bold text-white">{{ $edu->degree }} of {{ $edu->field_of_study }}</h4>
                <p class="text-emerald-400 font-medium text-sm">{{ $edu->school_name }}</p>
                <div class="flex items-center space-x-3 mt-1 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                    <span><i class="far fa-calendar-alt mr-1"></i> {{ $edu->start_year }} - {{ $edu->end_year ?: 'Present' }}</span>
                    @if($edu->location)
                        <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $edu->location }}</span>
                    @endif
                    @if($edu->gpa)
                        <span class="text-emerald-400 font-black"><i class="fas fa-star mr-1"></i> GPA {{ $edu->gpa }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-3 ml-auto md:ml-0">
            <a href="{{ route('admin.education.edit', $edu) }}" class="w-10 h-10 rounded-xl bg-white/5 text-gray-400 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all">
                <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.education.destroy', $edu) }}" method="POST" style="display:inline;">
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
        <i class="fas fa-user-graduate text-4xl mb-4 opacity-20"></i>
        <p>No education history recorded.</p>
    </div>
    @endforelse
</div>
@endsection

