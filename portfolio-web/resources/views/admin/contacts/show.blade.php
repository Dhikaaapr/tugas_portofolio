@extends('layouts.admin')

@section('page-title', 'Message Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.contacts.index') }}" class="w-10 h-10 glass-card flex items-center justify-center text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="flex space-x-2">
            <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg text-xs font-bold hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="glass-card overflow-hidden">
        {{-- Header Pesan --}}
        <div class="p-8 border-b border-white/5 bg-white/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-2xl font-black text-white shadow-lg">
                    {{ substr($message->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $message->name }}</h3>
                    <p class="text-indigo-400 text-sm">{{ $message->email }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">{{ $message->created_at->format('l, d F Y') }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ $message->created_at->format('H:i') }} ({{ $message->created_at->diffForHumans() }})</p>
            </div>
        </div>

        {{-- Isi Pesan --}}
        <div class="p-8">
            <div class="mb-6">
                <span class="text-[10px] uppercase font-black tracking-widest text-gray-500 block mb-2">Subject</span>
                <h4 class="text-lg font-bold text-gray-200">{{ $message->subject }}</h4>
            </div>

            <div class="mb-10">
                <span class="text-[10px] uppercase font-black tracking-widest text-gray-500 block mb-2">Message Content</span>
                <div class="bg-white/5 border border-white/5 rounded-2xl p-6 text-gray-300 leading-relaxed whitespace-pre-line">
                    {{ $message->message }}
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500">Status:</span>
                    <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 text-[10px] font-bold rounded-full border border-indigo-500/20 uppercase tracking-widest">
                        {{ $message->status }}
                    </span>
                </div>
                <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="w-full md:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20 glow-button text-center">
                    <i class="fas fa-reply mr-2"></i> Reply via Email
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
