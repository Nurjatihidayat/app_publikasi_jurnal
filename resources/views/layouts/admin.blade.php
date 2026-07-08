<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 transition-colors duration-200" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Dosen')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
        }
    </style>

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="h-full text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-200 transition-colors duration-200" x-data="{ sidebarOpen: false }">

    <div class="min-h-full flex flex-col md:flex-row">
        <!-- Sidebar for Desktop -->
        <aside class="hidden md:flex md:w-64 md:flex-col bg-slate-900 border-r border-slate-800 text-slate-400 flex-shrink-0">
            <div class="flex items-center h-16 px-6 bg-slate-950/80 border-b border-slate-850 gap-3">
                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white font-bold text-sm">
                    D
                </div>
                <span class="text-white font-bold text-sm tracking-wide">Dashboard Dosen</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard Admin
                </a>

                <a href="{{ route('admin.program-studi.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.program-studi.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Program Studi
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Data Akun (Users)
                </a>

                <a href="{{ route('admin.dosen.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.dosen.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Data Dosen
                </a>

                <a href="{{ route('admin.penelitian.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.penelitian.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Penelitian
                </a>

                <a href="{{ route('admin.pengabdian.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.pengabdian.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    Pengabdian
                </a>

                <a href="{{ route('admin.activities.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.activities.*') ? 'bg-blue-650 text-white shadow-md shadow-blue-500/10' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Audit Log
                </a>

                <a href="{{ route('home') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all hover:bg-slate-800 hover:text-slate-100">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Lihat Web Publik
                </a>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST" class="pt-4 border-t border-slate-800 block">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-semibold text-rose-500 rounded-xl hover:bg-rose-950/20 hover:text-rose-400 transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Sidebar for Mobile -->
        <div class="fixed inset-0 z-40 md:hidden" x-show="sidebarOpen" style="display: none;">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="sidebarOpen = false" x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:leave="transition-opacity ease-linear duration-300"></div>
            
            <div class="fixed inset-y-0 left-0 flex flex-col w-64 bg-slate-900 text-slate-400" x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
                <div class="flex items-center justify-between h-16 px-6 bg-slate-950/85 border-b border-slate-800">
                    <span class="text-white font-bold tracking-wide">Menu Admin</span>
                    <button @click="sidebarOpen = false" class="p-1 rounded-lg text-slate-500 hover:text-slate-350 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.program-studi.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.program-studi.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Program Studi
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Data Akun
                    </a>
                    <a href="{{ route('admin.dosen.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.dosen.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Data Dosen
                    </a>
                    <a href="{{ route('admin.penelitian.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.penelitian.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Penelitian
                    </a>
                    <a href="{{ route('admin.pengabdian.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.pengabdian.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Pengabdian
                    </a>
                    <a href="{{ route('admin.activities.index') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('admin.activities.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-slate-100' }}">
                        Audit Log
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all hover:bg-slate-800">
                        Lihat Web Publik
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-4 border-t border-slate-800 block">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-semibold text-rose-500 rounded-xl hover:bg-rose-950/20 hover:text-rose-450 transition-all">
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-grow flex flex-col min-w-0">
            <!-- Mobile Top Bar -->
            <header class="flex md:hidden items-center justify-between h-16 px-4 bg-white border-b border-slate-100 shadow-sm">
                <button @click="sidebarOpen = true" class="p-2 rounded-lg text-slate-500 hover:bg-slate-50 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="text-sm font-bold text-slate-800">Dashboard Dosen</span>
                <div class="w-10 h-10 rounded-full bg-slate-150 flex items-center justify-center text-xs font-bold text-slate-600 border border-slate-100">
                    {{ substr(Auth::user()->nama, 0, 1) }}
                </div>
            </header>

            <!-- Alerts inside Dashboard -->
            @if(session('success') || session('error') || $errors->any())
                <div class="px-6 pt-6">
                    @if(session('success'))
                        <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-800 text-sm font-medium shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="p-4 rounded-xl border border-rose-100 bg-rose-50 text-rose-800 text-sm font-medium shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="p-4 rounded-xl border border-rose-100 bg-rose-50 text-rose-800 text-sm shadow-sm">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Main Scrollable Dashboard Content -->
            <main class="flex-grow p-6 md:p-8 overflow-y-auto">
                @yield('dashboard_content')
            </main>
        </div>
    </div>

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#2563eb'
            });
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Gagal!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#dc2626'
            });
        });
    </script>
    @endif

</body>
</html>
