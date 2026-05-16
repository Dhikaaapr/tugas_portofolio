{{-- Admin Dashboard - Halaman utama admin panel --}}
@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    {{-- Greeting --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Selamat datang, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-gray-500 mt-1">Berikut ringkasan data portfolio kamu saat ini.</p>
    </div>

    {{-- Stats Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        {{-- Projects Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Projects</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['projects'] }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="inline-block mt-4 text-sm text-blue-600 hover:text-blue-800 font-medium">
                Kelola Projects →
            </a>
        </div>

        {{-- Skills Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Skills</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['skills'] }}</p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.skills.index') }}" class="inline-block mt-4 text-sm text-yellow-600 hover:text-yellow-800 font-medium">
                Kelola Skills →
            </a>
        </div>

        {{-- Education Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Education</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['education'] }}</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.education.index') }}" class="inline-block mt-4 text-sm text-green-600 hover:text-green-800 font-medium">
                Kelola Education →
            </a>
        </div>

        {{-- Experience Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Experience</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['experience'] }}</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.experience.index') }}" class="inline-block mt-4 text-sm text-purple-600 hover:text-purple-800 font-medium">
                Kelola Experience →
            </a>
        </div>

        {{-- Contact Messages Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Messages</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['messages'] }}</p>
                </div>
                <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="flex items-center justify-between mt-4">
                <a href="{{ route('admin.contacts.index') }}" class="text-sm text-red-600 hover:text-red-800 font-medium">
                    Lihat Messages →
                </a>
                @if($stats['unread_messages'] > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                        {{ $stats['unread_messages'] }} baru
                    </span>
                @endif
            </div>
        </div>

        {{-- Quick Info Card --}}
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-indigo-100 uppercase tracking-wider">Portfolio</p>
                    <p class="text-lg font-bold mt-2">Andhika Presha Saputra</p>
                </div>
                <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="inline-block mt-4 text-sm text-indigo-100 hover:text-white font-medium">
                Lihat Website →
            </a>
        </div>
    </div>
@endsection
