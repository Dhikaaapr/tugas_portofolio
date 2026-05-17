<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard | {{ config('app.name', 'Portfolio') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-dark: #07070d;
            --bg-card: #11111d;
            --accent-purple: #8b5cf6;
            --accent-blue: #3b82f6;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
        }

        .sidebar-active {
            background: linear-gradient(to right, rgba(139, 92, 246, 0.15), transparent);
            border-left: 4px solid var(--accent-purple);
            color: white !important;
        }

        .glass-card {
            background: rgba(17, 17, 29, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
        }

        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glow-button {
            transition: all 0.3s ease;
            box-shadow: 0 0 0 rgba(139, 92, 246, 0);
        }

        .glow-button:hover {
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
            transform: translateY(-1px);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: #222; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #333; }
    </style>
</head>
<body class="antialiased overflow-x-hidden">
    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside id="sidebar" class="w-72 bg-[#0c0c16] border-r border-white/5 min-h-screen flex-shrink-0 fixed lg:relative z-40 transition-all duration-300 -translate-x-full lg:translate-x-0">
            <div class="p-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <span class="text-2xl font-black gradient-text tracking-tighter">&lt;DHIKA /&gt;</span>
                </a>
            </div>

            <nav class="mt-4 px-4 space-y-1">
                <div class="px-4 mb-4 text-[10px] uppercase font-bold tracking-widest text-gray-500">Menu Utama</div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-th-large w-6"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.projects.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.projects.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-project-diagram w-6"></i>
                    <span class="font-medium">Projects</span>
                </a>

                <a href="{{ route('admin.skills.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.skills.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-laptop-code w-6"></i>
                    <span class="font-medium">Skills</span>
                </a>

                <a href="{{ route('admin.experience.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.experience.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-briefcase w-6"></i>
                    <span class="font-medium">Experience</span>
                </a>

                <a href="{{ route('admin.education.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.education.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-graduation-cap w-6"></i>
                    <span class="font-medium">Education</span>
                </a>

                <div class="px-4 py-4 text-[10px] uppercase font-bold tracking-widest text-gray-500">Interaksi</div>

                <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 text-gray-400 hover:text-white hover:bg-white/5 {{ request()->routeIs('admin.contacts.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-envelope w-6"></i>
                    <span class="font-medium">Messages</span>
                    @php $unread = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
                    @if($unread > 0)
                        <span class="ml-auto bg-indigo-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $unread }}</span>
                    @endif
                </a>

                <div class="absolute bottom-8 left-0 w-full px-8">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center w-full py-3 glass-card text-xs font-bold hover:bg-white/10 transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i> View Live Site
                    </a>
                </div>
            </nav>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0 bg-[#07070d]">
            <header class="h-20 flex items-center justify-between px-8 border-b border-white/5 bg-[#07070d]/80 backdrop-blur-xl sticky top-0 z-30">
                <div class="flex items-center space-x-4">
                    <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-bold">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-3 p-1 rounded-full hover:bg-white/5 transition-colors">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center font-bold text-white shadow-lg">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-sm font-bold leading-none">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-gray-500 mt-1">Administrator</p>
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-gray-500"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-56 glass-card shadow-2xl py-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5">
                                <i class="fas fa-user-circle w-6"></i> Profile Settings
                            </a>
                            <div class="border-t border-white/5 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-400 hover:bg-red-500/10">
                                    <i class="fas fa-sign-out-alt w-6"></i> Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-4 rounded-xl flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-4 rounded-xl">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
    @stack('scripts')
</body>
</html>
