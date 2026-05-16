@extends('layouts.admin')

@section('page-title', 'Add New Skill')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex items-center space-x-4">
        <a href="{{ route('admin.skills.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h3 class="text-lg font-bold text-gray-800">Tambah Skill Baru</h3>
    </div>

    <form action="{{ route('admin.skills.store') }}" method="POST" class="p-8 space-y-6">
        @csrf

        <div class="space-y-6">
            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Skill Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. JavaScript, UI Design"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                <select name="category" id="category" required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    <option value="Frontend" {{ old('category') == 'Frontend' ? 'selected' : '' }}>Frontend</option>
                    <option value="Backend" {{ old('category') == 'Backend' ? 'selected' : '' }}>Backend</option>
                    <option value="Design" {{ old('category') == 'Design' ? 'selected' : '' }}>Design</option>
                    <option value="Tools" {{ old('category') == 'Tools' ? 'selected' : '' }}>Tools</option>
                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Proficiency --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Proficiency (1-5)</label>
                <div class="flex items-center space-x-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="flex flex-col items-center cursor-pointer group">
                        <input type="radio" name="proficiency" value="{{ $i }}" {{ old('proficiency', 3) == $i ? 'checked' : '' }} class="sr-only">
                        <div class="w-10 h-10 rounded-full border-2 border-gray-200 flex items-center justify-center group-hover:border-indigo-300 transition-colors bg-white">
                            <span class="text-sm font-bold text-gray-400 group-hover:text-indigo-500">{{ $i }}</span>
                        </div>
                        <span class="text-[10px] mt-1 uppercase font-bold text-gray-400">
                            @if($i == 1) Beginner @elseif($i == 2) Basic @elseif($i == 3) Interm. @elseif($i == 4) Adv. @elseif($i == 5) Expert @endif
                        </span>
                    </label>
                    @endfor
                </div>
                <style>
                    input[type="radio"]:checked + div {
                        border-color: #4f46e5;
                        background-color: #4f46e5;
                    }
                    input[type="radio"]:checked + div span {
                        color: white;
                    }
                </style>
                @error('proficiency') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Icon --}}
            <div>
                <label for="icon" class="block text-sm font-bold text-gray-700 mb-1">Icon / Emoji (Optional)</label>
                <input type="text" name="icon" id="icon" value="{{ old('icon') }}" placeholder="e.g. 🚀, 💻, or path to SVG"
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                <p class="text-[10px] text-gray-400 mt-1 italic">Tip: Use Win + . to open emoji picker on Windows.</p>
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route('admin.skills.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg font-bold shadow-lg transition-colors">
                Save Skill
            </a>
        </div>
    </form>
</div>
@endsection
