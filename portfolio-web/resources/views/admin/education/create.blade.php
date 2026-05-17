@extends('layouts.admin')

@section('page-title', 'Add Education')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.education.index') }}" class="w-10 h-10 glass-card flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold">Record Academic Achievement</h3>
    </div>

    <form action="{{ route('admin.education.store') }}" method="POST" class="glass-card p-8 space-y-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Institution --}}
            <div class="col-span-2 md:col-span-1">
                <label for="school_name" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">University / Institution</label>
                <input type="text" name="school_name" id="school_name" value="{{ old('school_name') }}" required placeholder="e.g. Universitas Paramadina"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- Location --}}
            <div class="col-span-2 md:col-span-1">
                <label for="location" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Location</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" required placeholder="e.g. Jakarta, Indonesia"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- Degree --}}
            <div>
                <label for="degree" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Degree</label>
                <input type="text" name="degree" id="degree" value="{{ old('degree') }}" required placeholder="e.g. Bachelor"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- Field of Study --}}
            <div>
                <label for="field_of_study" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Major / Field</label>
                <input type="text" name="field_of_study" id="field_of_study" value="{{ old('field_of_study') }}" required placeholder="e.g. Information Technology"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- Start Year --}}
            <div>
                <label for="start_year" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Start Date</label>
                <input type="text" name="start_year" id="start_year" value="{{ old('start_year') }}" required placeholder="e.g. Sep 2023"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- End Year --}}
            <div>
                <label for="end_year" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">End Date (or Ongoing)</label>
                <input type="text" name="end_year" id="end_year" value="{{ old('end_year') }}" placeholder="e.g. Jan 2026 or Ongoing"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">
            </div>

            {{-- GPA --}}
            <div class="col-span-2 md:col-span-1">
                <label for="gpa" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">GPA / Score</label>
                <div class="relative">
                    <input type="text" name="gpa" id="gpa" value="{{ old('gpa') }}" placeholder="e.g. 3.85"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none pl-12">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-emerald-400">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            {{-- Description (Overview) --}}
            <div class="col-span-2">
                <label for="description" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Program Overview</label>
                <textarea name="description" id="description" rows="4" required placeholder="Focused on Software Engineering, HCI..."
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none">{{ old('description') }}</textarea>
            </div>

            {{-- Achievements --}}
            <div class="col-span-2">
                <label for="achievements" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Key Achievements (Bullet points or JSON)</label>
                <textarea name="achievements" id="achievements" rows="6" placeholder="Data Classification and Summarization Using IBM Granite (2025)..."
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all outline-none font-mono text-xs">{{ old('achievements') }}</textarea>
            </div>
        </div>

        <div class="pt-6 border-t border-white/5 flex items-center justify-end space-x-4">
            <a href="{{ route('admin.education.index') }}" class="px-8 py-3 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                Discard
            </a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 glow-button transition-all">
                Publish Education
            </button>
        </div>
    </form>
</div>
@endsection
