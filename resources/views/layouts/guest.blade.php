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
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen flex">
            <!-- Bagian Kiri: Visual Branding (Sembunyi di Mobile) -->
            <div class="hidden lg:flex lg:w-1/2 bg-indigo-900 relative overflow-hidden items-center justify-center">
                <!-- Gradasi Gelap Elegan -->
                <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-indigo-950 to-indigo-800 opacity-95"></div>
                
                <!-- Elemen Dekoratif Abstrak -->
                <div class="absolute w-[500px] h-[500px] bg-indigo-600 rounded-full blur-[100px] opacity-20 -top-20 -left-20 mix-blend-screen"></div>
                <div class="absolute w-[400px] h-[400px] bg-purple-600 rounded-full blur-[100px] opacity-20 bottom-10 right-10 mix-blend-screen"></div>
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
                
                <div class="relative z-10 p-12 text-center text-white flex flex-col items-center">
                    <div class="w-24 h-24 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 mb-8 shadow-2xl">
                        <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h1 class="text-5xl font-extrabold tracking-tight mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white to-indigo-200">Estimasi Mobil Bekas</h1>
                    <p class="text-lg text-indigo-200 max-w-md mx-auto leading-relaxed font-medium">Sistem berbasis XGBoost untuk estimasi harga mobil bekas yang akurat dan dapat diandalkan.</p>
                </div>
            </div>

            <!-- Bagian Kanan: Form Login -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 bg-white relative shadow-2xl z-20">
                <!-- Elemen Latar Mobile -->
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-white lg:hidden"></div>
                
                <div class="w-full max-w-md relative z-10">
                    <!-- Logo khusus Mobile -->
                    <div class="lg:hidden text-center mb-10">
                         <div class="w-16 h-16 mx-auto bg-indigo-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-indigo-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         </div>
                        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Estimasi Mobil Bekas</h2>
                    </div>

                    {{ $slot }}
                    
                    <div class="mt-12 text-center">
                        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} Sistem Estimasi AI. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
