<x-app-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Estimasi</p>
                        <h3 class="text-3xl font-black text-slate-800 mt-1">{{ number_format($totalEstimasi, 0, ',', '.') }}</h3>
                </div>
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <p class="text-sm text-emerald-600 mt-4 flex items-center font-medium bg-emerald-50 w-max px-2 py-1 rounded-md">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                +{{ $totalBulanIni }} transaksi bulan ini
            </p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-slate-500">Model AI Aktif</p>
                    <!-- <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $modelName }}</h3> -->
                    <h3 class="text-2xl font-bold text-slate-900 mt-2">XGBoost</h3>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <p class="text-sm text-slate-600 mt-4 flex items-center font-medium">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                Status: Online & Tersedia
            </p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Rata-rata Margin</p>
                        <h3 class="text-3xl font-black text-slate-800 mt-1">Rp {{ number_format($avgMargin/1000000, 1, ',', '.') }} Jt</h3>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-sm text-slate-600 mt-4 font-medium flex items-center">
                Berdasarkan riwayat transaksi
            </p>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Akurasi Model</p>
                        <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $metrics['mape'] }}%</h3>
                </div>
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
            <p class="text-sm {{ floatval(str_replace('%', '', $metrics['mape'] ?? '0')) < 15 ? 'text-emerald-600' : 'text-amber-600' }} mt-4 flex items-center font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ floatval(str_replace('%', '', $metrics['mape'] ?? '0')) < 15 ? 'Sangat Baik' : 'Cukup Baik' }}
            </p>
        </div>
    </div>

    <!-- Extra Content Area -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-4">Aktivitas</h3>
            <div class="p-6">
                @if($recentActivities->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentActivities as $activity)
                        <div class="flex items-center p-4 bg-slate-50 rounded-xl border border-slate-100 hover:bg-white hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-4">
                                {{ substr($activity->brand->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-sm font-bold text-slate-800">{{ $activity->brand->name ?? '' }} {{ $activity->carModel->name ?? '' }} {{ $activity->varian }}</h4>
                                <p class="text-xs text-slate-500">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-slate-800">Rp {{ number_format($activity->predicted_price/1000000, 1, ',', '.') }} Jt</p>
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded text-[10px] font-bold">Estimasi Selesai</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada riwayat aktivitas terbaru hari ini</h4>
                        <p class="text-xs text-slate-500 mt-1">Lakukan estimasi harga untuk melihat aktivitas Anda di sini.</p>
                    </div>
                @endif
            </div>
            <a href="{{ route('estimasi.index') }}" class="mt-6 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Mulai Estimasi Baru
            </a>
    </div>
</x-app-layout>
