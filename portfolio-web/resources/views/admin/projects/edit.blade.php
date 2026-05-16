@extends('layouts.admin')

@section('page-title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex items-center space-x-4">
        <a href="{{ route('admin.projects.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h3 class="text-lg font-bold text-gray-800">Edit Project: {{ $project->title }}</h3>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Title --}}
            <div class="col-span-2">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-1">Project Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                <select name="category" id="category" required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    <option value="Web Development" {{ old('category', $project->category) == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                    <option value="Mobile App" {{ old('category', $project->category) == 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
                    <option value="UI/UX Design" {{ old('category', $project->category) == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                    <option value="Other" {{ old('category', $project->category) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Image URL --}}
            <div>
                <label for="image_url" class="block text-sm font-bold text-gray-700 mb-1">Image URL</label>
                <input type="text" name="image_url" id="image_url" value="{{ old('image_url', $project->image_url) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('image_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Github Link --}}
            <div>
                <label for="github_link" class="block text-sm font-bold text-gray-700 mb-1">GitHub Link</label>
                <input type="url" name="github_link" id="github_link" value="{{ old('github_link', $project->github_link) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('github_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Live Link --}}
            <div>
                <label for="live_link" class="block text-sm font-bold text-gray-700 mb-1">Live Demo Link (Optional)</label>
                <input type="url" name="live_link" id="live_link" value="{{ old('live_link', $project->live_link) }}"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('live_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Technologies --}}
            <div class="col-span-2">
                <label for="technologies" class="block text-sm font-bold text-gray-700 mb-1">Technologies (comma separated)</label>
                <input type="text" name="technologies" id="technologies" value="{{ old('technologies', $project->technologies) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('technologies') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Short Description --}}
            <div class="col-span-2">
                <label for="short_description" class="block text-sm font-bold text-gray-700 mb-1">Short Description (Preview)</label>
                <textarea name="short_description" id="short_description" rows="2" required maxlength="500"
                          class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('short_description', $project->short_description) }}</textarea>
                @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Full Description --}}
            <div class="col-span-2">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-1">Full Description</label>
                <textarea name="description" id="description" rows="5" required
                          class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('description', $project->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.projects.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg font-bold shadow-lg transition-colors">
                Update Project
            </button>
        </div>
    </form>
</div>
@endsection
