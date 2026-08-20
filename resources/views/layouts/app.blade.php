<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Estimasi Mobil Bekas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-slate-100">
        
        <!-- Wrapper Alpine.js untuk state sidebar -->
        <div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden bg-slate-100">
            
            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="flex-shrink-0 bg-slate-900 text-white flex flex-col shadow-xl z-20 transition-all duration-300 ease-in-out">
                <!-- Header Sidebar -->
                <div class="h-16 flex items-center justify-center bg-slate-950 font-bold tracking-wider border-b border-slate-800">
                    <svg class="w-8 h-8 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <!-- Nama sistem muncul hanya saat sidebar terbuka -->
                    <span x-show="sidebarOpen" class="ml-2 text-lg whitespace-nowrap overflow-hidden transition-opacity duration-300">Estimasi Mobil Bekas</span>
                </div>
                
                <!-- Info Pengguna -->
                <div class="px-4 py-5 border-b border-slate-800 flex items-center overflow-hidden h-20">
                    <!-- Tampil saat Minimize: Inisial nama pengguna -->
                    <div x-show="!sidebarOpen" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0 mx-auto transition-opacity duration-300">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <!-- Tampil saat Terbuka: Info lengkap -->
                    <div x-show="sidebarOpen" class="ml-2 transition-opacity duration-300 whitespace-nowrap">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-0.5">Signed in as</p>
                        <p class="font-bold text-white truncate w-40 text-sm">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-indigo-400 capitalize">{{ Auth::user()->role ?? 'Administrator' }}</p>
                    </div>
                </div>

                <!-- Navigasi -->
                <nav class="flex-1 py-6 space-y-2 overflow-y-auto overflow-x-hidden flex flex-col items-center w-full scrollbar-hide">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 w-[90%] text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}" :title="!sidebarOpen ? 'Dashboard' : ''">
                        <svg class="w-6 h-6 flex-shrink-0" :class="sidebarOpen ? 'mr-3' : 'mx-auto'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300">Dashboard</span>
                    </a>
                    
                    @if(auth()->user()->role === 'admin')
                    <!-- Estimasi Harga -->
                    <a href="{{ route('estimasi.index') }}" class="flex items-center px-4 py-3 w-[90%] text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('estimasi.*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}" :title="!sidebarOpen ? 'Estimasi Harga' : ''">
                        <svg class="w-6 h-6 flex-shrink-0" :class="sidebarOpen ? 'mr-3' : 'mx-auto'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300">Estimasi Harga</span>
                    </a>
                    
                    <!-- MLOps -->
                    <a href="{{ route('mlops.index') }}" class="flex items-center px-4 py-3 w-[90%] text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('mlops.*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}" :title="!sidebarOpen ? 'Data Latih & Model' : ''">
                        <svg class="w-6 h-6 flex-shrink-0" :class="sidebarOpen ? 'mr-3' : 'mx-auto'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300">Data Latih & Model</span>
                    </a>
                    @endif
                    
                    <!-- Riwayat & Laporan -->
                    <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 w-[90%] text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}" :title="!sidebarOpen ? 'Riwayat & Laporan' : ''">
                        <svg class="w-6 h-6 flex-shrink-0" :class="sidebarOpen ? 'mr-3' : 'mx-auto'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300">Riwayat & Laporan</span>
                    </a>
                    
                    @if(auth()->user()->role === 'owner')
                    <!-- Manajemen Pengguna -->
                    <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 w-[90%] text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}" :title="!sidebarOpen ? 'Manajemen Pengguna' : ''">
                        <svg class="w-6 h-6 flex-shrink-0" :class="sidebarOpen ? 'mr-3' : 'mx-auto'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300">Manajemen Pengguna</span>
                    </a>
                    @endif


                </nav>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- Top Navbar -->
                <header class="h-16 flex items-center justify-between px-6 bg-white border-b border-gray-200 shadow-sm z-10">
                    <div class="flex items-center">
                        <!-- Hamburger Button untuk Toggle Sidebar -->
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-indigo-600 focus:outline-none focus:text-indigo-600 mr-4 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>

                        <span class="font-bold text-lg text-indigo-600 md:hidden">Estimasi Mobil Bekas</span>
                        
                        <div class="hidden md:flex items-center">
                            @isset($header)
                                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                                    {{ $header }}
                                </h2>
                            @endisset
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition-colors hidden sm:block">Profile Setting</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition-colors border border-transparent hover:border-red-200">
                                Logout
                            </button>
                        </form>
                    </div>
                </header>

                <!-- Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-4 md:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <style>
            /* Menyembunyikan scrollbar agar tampilan sidebar lebih rapi */
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }
            .scrollbar-hide {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
        </style>
    </body>
</html>
