@extends('layouts.admin')

@section('page-title', 'Add Education')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex items-center space-x-4">
        <a href="{{ route('admin.education.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h3 class="text-lg font-bold text-gray-800">Tambah Data Pendidikan</h3>
    </div>

    <form action="{{ route('admin.education.store') }}" method="POST" class="p-8 space-y-6">
        @csrf

        <div class="space-y-6">
            {{-- School Name --}}
            <div>
                <label for="school_name" class="block text-sm font-bold text-gray-700 mb-1">School / Institution Name</label>
                <input type="text" name="school_name" id="school_name" value="{{ old('school_name') }}" required placeholder="e.g. Universitas Indonesia"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('school_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Degree & Field --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="degree" class="block text-sm font-bold text-gray-700 mb-1">Degree</label>
                    <input type="text" name="degree" id="degree" value="{{ old('degree') }}" required placeholder="e.g. S1, Bachelor"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('degree') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="field_of_study" class="block text-sm font-bold text-gray-700 mb-1">Field of Study</label>
                    <input type="text" name="field_of_study" id="field_of_study" value="{{ old('field_of_study') }}" required placeholder="e.g. Teknik Informatika"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('field_of_study') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Years --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_year" class="block text-sm font-bold text-gray-700 mb-1">Start Year</label>
                    <input type="number" name="start_year" id="start_year" value="{{ old('start_year', date('Y')) }}" required
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @error('start_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="end_year" class="block text-sm font-bold text-gray-700 mb-1">End Year (Optional)</label>
                    <input type="number" name="end_year" id="end_year" value="{{ old('end_year') }}" placeholder="e.g. 2024"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    <p class="text-[10px] text-gray-400 mt-1 italic">Kosongkan jika masih menempuh pendidikan.</p>
                    @error('end_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-bold text-gray-700 mb-1">Description (Optional)</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.education.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg font-bold shadow-lg transition-colors">
                Save Education
            </button>
        </div>
    </form>
</div>
@endsection
