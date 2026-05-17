@extends('layouts.admin')

@section('page-title', 'Visitor Messages')

@section('content')
<div class="mb-6">
    <p class="text-sm text-gray-500">Feedback and inquiries from your portfolio visitors.</p>
</div>

<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/5 bg-white/5">
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Status</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Sender</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Subject</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500">Date</th>
                    <th class="px-6 py-4 text-[10px] uppercase font-black tracking-widest text-gray-500 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($messages as $message)
                <tr class="hover:bg-white/5 transition-colors group {{ $message->status == 'new' ? 'bg-indigo-500/5' : '' }}">
                    <td class="px-6 py-4">
                        @if($message->status == 'new')
                            <span class="flex items-center text-indigo-400 text-[10px] font-bold uppercase tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2 shadow-[0_0_8px_rgba(99,102,241,0.8)] animate-pulse"></span>
                                New
                            </span>
                        @elseif($message->status == 'read')
                            <span class="text-gray-500 text-[10px] font-bold uppercase tracking-wider">Read</span>
                        @else
                            <span class="text-gray-600 text-[10px] font-bold uppercase tracking-wider">Archived</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-[10px] font-bold border border-white/5">
                                {{ substr($message->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ $message->name }}</p>
                                <p class="text-[10px] text-gray-500 truncate">{{ $message->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-300 truncate max-w-[250px]">{{ $message->subject }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-[10px] text-gray-500 font-bold">{{ $message->created_at->format('d M Y') }}</p>
                        <p class="text-[9px] text-gray-600">{{ $message->created_at->format('H:i') }}</p>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.contacts.show', $message) }}" class="w-9 h-9 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-all">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg bg-red-500/10 text-red-400 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4 opacity-20"></i>
                        <p>No messages in your inbox.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
