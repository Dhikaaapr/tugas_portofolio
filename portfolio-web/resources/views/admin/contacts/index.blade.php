@extends('layouts.admin')

@section('page-title', 'Contact Messages')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-800">Messages dari Pengunjung</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">From</th>
                    <th class="px-6 py-4 font-semibold">Subject</th>
                    <th class="px-6 py-4 font-semibold">Date</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($messages as $msg)
                <tr class="hover:bg-gray-50 transition-colors {{ $msg->status === 'new' ? 'bg-indigo-50/30' : '' }}">
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-800 {{ $msg->status === 'new' ? 'text-indigo-700' : '' }}">
                            {{ $msg->name }}
                            @if($msg->status === 'new')
                                <span class="ml-1 w-2 h-2 rounded-full bg-indigo-600 inline-block"></span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500">{{ $msg->email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-700 line-clamp-1">{{ $msg->subject }}</p>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 font-medium">
                        {{ $msg->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'new' => 'bg-red-100 text-red-700',
                                'read' => 'bg-green-100 text-green-700',
                                'archived' => 'bg-gray-100 text-gray-700'
                            ];
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $statusColors[$msg->status] }}">
                            {{ $msg->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('admin.contacts.show', $msg) }}" class="text-indigo-600 hover:text-indigo-900 p-1 rounded-md hover:bg-indigo-50" title="Read Message">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $msg) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 p-1 rounded-md hover:bg-red-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                        Belum ada pesan masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
