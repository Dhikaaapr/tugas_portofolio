@extends('layouts.admin')

@section('page-title', 'Add New Skill')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center space-x-4">
        <a href="{{ route('admin.skills.index') }}" class="w-10 h-10 glass-card flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h3 class="text-xl font-bold">Register Expertise</h3>
    </div>

    <form action="{{ route('admin.skills.store') }}" method="POST" class="glass-card p-8 space-y-8">
        @csrf

        <div class="space-y-6">
            {{-- Skill Name --}}
            <div>
                <label for="name" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Skill Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. PHP / Laravel"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all outline-none">
                @error('name') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Category</label>
                <select name="category" id="category" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all outline-none appearance-none">
                    <option value="Frontend" class="bg-[#11111d]">Frontend</option>
                    <option value="Backend" class="bg-[#11111d]">Backend</option>
                    <option value="Tools" class="bg-[#11111d]">Tools</option>
                    <option value="Soft Skill" class="bg-[#11111d]">Soft Skill</option>
                    <option value="Other" class="bg-[#11111d]">Other</option>
                </select>
                @error('category') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Icon --}}
            <div>
                <label for="icon" class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Icon (SVG/Emoji/FA)</label>
                <input type="text" name="icon" id="icon" value="{{ old('icon') }}" placeholder="e.g. <svg>... or 🚀"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all outline-none">
                <p class="text-[9px] text-gray-500 mt-2">Leave blank for default blue diamond.</p>
                @error('icon') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Proficiency --}}
            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-4">Proficiency Level (1-5)</label>
                <div class="flex items-center space-x-3">
                    @for($i = 1; $i <= 5; $i++)
                        <label class="flex-1">
                            <input type="radio" name="proficiency" value="{{ $i }}" {{ old('proficiency', 3) == $i ? 'checked' : '' }} class="hidden peer">
                            <div class="w-full py-4 text-center glass-card border-white/5 peer-checked:border-purple-500 peer-checked:bg-purple-500/20 peer-checked:text-white text-gray-500 font-black cursor-pointer transition-all hover:bg-white/5">
                                {{ $i }}
                            </div>
                        </label>
                    @endfor
                </div>
                @error('proficiency') <p class="text-red-400 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-6 border-t border-white/5 flex items-center justify-end space-x-4">
            <a href="{{ route('admin.skills.index') }}" class="px-8 py-3 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-purple-500/20 glow-button transition-all">
                Save Skill
            </button>
        </div>
    </form>
</div>
@endsection
