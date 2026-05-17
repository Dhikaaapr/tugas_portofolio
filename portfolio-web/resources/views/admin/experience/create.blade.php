@extends('layouts.admin')

@section('page-title', 'Add Experience')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.experience.index') }}" class="w-10 h-10 glass-card flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold">Document New Journey</h3>
    </div>

    <form action="{{ route('admin.experience.store') }}" method="POST" class="glass-card p-8 space-y-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Company --}}
            <div class="col-span-2">
                <label for="company" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Company / Project Name</label>
                <input type="text" name="company" id="company" value="{{ old('company') }}" required placeholder="e.g. Mentalist - Mental Health Platform"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- Position --}}
            <div>
                <label for="position" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Role / Position</label>
                <input type="text" name="position" id="position" value="{{ old('position') }}" required placeholder="e.g. Fullstack Developer"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- Location --}}
            <div>
                <label for="location" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Location</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" placeholder="e.g. Remote / Jakarta"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- Start Date --}}
            <div>
                <label for="start_date" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Start Date</label>
                <input type="text" name="start_date" id="start_date" value="{{ old('start_date') }}" required placeholder="e.g. Jan 2025"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- End Date --}}
            <div>
                <label for="end_year" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">End Date (or Present)</label>
                <input type="text" name="end_date" id="end_date" value="{{ old('end_date') }}" placeholder="e.g. Present or Dec 2024"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- Technologies --}}
            <div class="col-span-2">
                <label for="technologies" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Technologies (comma separated)</label>
                <input type="text" name="technologies" id="technologies" value="{{ old('technologies') }}" placeholder="e.g. Flutter, Laravel, Supabase"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
            </div>

            {{-- Description --}}
            <div class="col-span-2">
                <label for="description" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Key Responsibilities (one per line)</label>
                <textarea name="description" id="description" rows="6" required placeholder="• Mengembangkan aplikasi mobile...&#10;• Membangun backend API..."
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none leading-relaxed">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pt-6 border-t border-white/5 flex items-center justify-end space-x-4">
            <a href="{{ route('admin.experience.index') }}" class="px-8 py-3 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                Discard
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/20 glow-button transition-all">
                Publish Journey
            </button>
        </div>
    </form>
</div>
@endsection
