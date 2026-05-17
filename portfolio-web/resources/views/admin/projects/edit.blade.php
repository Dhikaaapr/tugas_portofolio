@extends('layouts.admin')

@section('page-title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.projects.index') }}" class="w-10 h-10 glass-card flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold">Edit Project: {{ $project->title }}</h3>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="glass-card p-8 space-y-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Title --}}
            <div class="col-span-2">
                <label for="title" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Project Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
                @error('title') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Category</label>
                <select name="category" id="category" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none appearance-none">
                    <option value="Web Development" {{ old('category', $project->category) == 'Web Development' ? 'selected' : '' }} class="bg-[#11111d]">Web Development</option>
                    <option value="Mobile App" {{ old('category', $project->category) == 'Mobile App' ? 'selected' : '' }} class="bg-[#11111d]">Mobile App</option>
                    <option value="UI/UX Design" {{ old('category', $project->category) == 'UI/UX Design' ? 'selected' : '' }} class="bg-[#11111d]">UI/UX Design</option>
                    <option value="Other" {{ old('category', $project->category) == 'Other' ? 'selected' : '' }} class="bg-[#11111d]">Other</option>
                </select>
                @error('category') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Image URL --}}
            <div>
                <label for="image_url" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Media URL</label>
                <input type="text" name="image_url" id="image_url" value="{{ old('image_url', $project->image_url) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
                @error('image_url') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Github Link --}}
            <div>
                <label for="github_link" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">GitHub Repository</label>
                <input type="url" name="github_link" id="github_link" value="{{ old('github_link', $project->github_link) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
                @error('github_link') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Live Link --}}
            <div>
                <label for="live_link" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Live Demo (Optional)</label>
                <input type="url" name="live_link" id="live_link" value="{{ old('live_link', $project->live_link) }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
                @error('live_link') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Technologies --}}
            <div class="col-span-2">
                <label for="technologies" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Technologies (comma separated)</label>
                <input type="text" name="technologies" id="technologies" value="{{ old('technologies', $project->technologies) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">
                @error('technologies') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Short Description --}}
            <div class="col-span-2">
                <label for="short_description" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Short Preview</label>
                <textarea name="short_description" id="short_description" rows="2" required maxlength="500"
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">{{ old('short_description', $project->short_description) }}</textarea>
                @error('short_description') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Full Description --}}
            <div class="col-span-2">
                <label for="description" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Full Project Case Study</label>
                <textarea name="description" id="description" rows="6" required
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all outline-none">{{ old('description', $project->description) }}</textarea>
                @error('description') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-6 border-t border-white/5 flex items-center justify-end space-x-4">
            <a href="{{ route('admin.projects.index') }}" class="px-8 py-3 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/20 glow-button transition-all">
                Update Project
            </button>
        </div>
    </form>
</div>
@endsection
