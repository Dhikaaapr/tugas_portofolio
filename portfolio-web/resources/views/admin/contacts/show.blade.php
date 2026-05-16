@extends('layouts.admin')

@section('page-title', 'Read Message')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.contacts.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h3 class="text-lg font-bold text-gray-800">Detail Pesan</h3>
        </div>
        <div class="flex items-center space-x-2">
            <form action="{{ route('admin.contacts.update-status', $contact) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()" class="text-xs font-bold uppercase rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="new" {{ $contact->status === 'new' ? 'selected' : '' }}>New</option>
                    <option value="read" {{ $contact->status === 'read' ? 'selected' : '' }}>Read</option>
                    <option value="archived" {{ $contact->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </form>
        </div>
    </div>

    <div class="p-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-8 border-b border-gray-100 pb-6">
            <div>
                <h4 class="text-2xl font-bold text-gray-800 mb-1">{{ $contact->subject }}</h4>
                <p class="text-sm text-gray-500">From: <span class="font-semibold text-gray-700">{{ $contact->name }}</span> ({{ $contact->email }})</p>
            </div>
            <div class="mt-4 md:mt-0 text-right">
                <p class="text-sm text-gray-400">{{ $contact->created_at->format('d M Y, H:i') }}</p>
                <p class="text-xs text-gray-400">({{ $contact->created_at->diffForHumans() }})</p>
            </div>
        </div>

        <div class="prose max-w-none text-gray-700 whitespace-pre-line leading-relaxed">
            {{ $contact->message }}
        </div>

        <div class="mt-12 pt-8 border-t border-gray-100 flex justify-end space-x-4">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Reply via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="border border-red-200 text-red-600 hover:bg-red-50 px-6 py-2 rounded-lg font-bold transition-colors">
                    Delete Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
