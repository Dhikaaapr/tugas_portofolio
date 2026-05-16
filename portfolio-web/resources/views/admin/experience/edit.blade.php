@extends('layouts.admin')

@section('page-title', 'Edit Experience')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex items-center space-x-4">
        <a href="{{ route('admin.experience.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h3 class="text-lg font-bold text-gray-800">Edit Pengalaman Kerja</h3>
    </div>

    <form action="{{ route('admin.experience.update', $experience) }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- Company --}}
            <div>
                <label for="company" class="block text-sm font-bold text-gray-700 mb-1">Company Name</label>
                <input type="text" name="company" id="company" value="{{ old('company', $experience->company) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('company') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Position --}}
            <div>
                <label for="position" class="block text-sm font-bold text-gray-700 mb-1">Position</label>
                <input type="text" name="position" id="position" value="{{ old('position', $experience->position) }}" required
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('position') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Dates --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-bold text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $experience->start_date ? \Carbon\Carbon::parse($experience->start_date)->format('Y-m-d') : '') }}" required
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-bold text-gray-700 mb-1">End Date (Optional)</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $experience->end_date ? \Carbon\Carbon::parse($experience->end_date)->format('Y-m-d') : '') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Duration & Location --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="duration" class="block text-sm font-bold text-gray-700 mb-1">Duration (Optional)</label>
                    <input type="text" name="duration" id="duration" value="{{ old('duration', $experience->duration) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('duration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="location" class="block text-sm font-bold text-gray-700 mb-1">Location (Optional)</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $experience->location) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-bold text-gray-700 mb-1">Description / Responsibilities</label>
                <textarea name="description" id="description" rows="5" required
                          class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('description', $experience->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.experience.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg font-bold shadow-lg transition-colors">
                Update Experience
            </button>
        </div>
    </form>
</div>
@endsection
