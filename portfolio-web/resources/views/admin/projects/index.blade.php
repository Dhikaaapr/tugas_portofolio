@extends('layouts.admin')

@section('page-title', 'Manage Projects')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">Showcasing your best works to the world.</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20 glow-button">
        <i class="fas fa-plus mr-2"></i> Add New Project
    </a>
</div>

<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/5 bg-white/5">
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Project</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Category</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Technologies</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($projects as $project)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-10 rounded-lg overflow-hidden bg-white/5 border border-white/10 flex-shrink-0">
                                @if(Str::endsWith($project->image_url, ['.mp4', '.webm', '.ogg']))
                                    <video src="{{ $project->image_url }}" class="w-full h-full object-cover" muted></video>
                                @else
                                    <img src="{{ $project->image_url }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-sm truncate text-white">{{ $project->title }}</h4>
                                <p class="text-[10px] text-gray-500 truncate mt-1 max-w-[200px]">{{ $project->short_description }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 text-[10px] font-bold rounded-full border border-indigo-500/20">
                            {{ $project->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach(explode(',', $project->technologies) as $tech)
                                <span class="text-[9px] text-gray-400 bg-white/5 px-2 py-0.5 rounded border border-white/5">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="w-9 h-9 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-all">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="w-9 h-9 rounded-lg bg-red-500/10 text-red-400 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-lg hover:shadow-red-500/20">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="mb-4 text-4xl opacity-20"><i class="fas fa-folder-open"></i></div>
                        <p class="text-sm">No projects found. Start by adding one!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

