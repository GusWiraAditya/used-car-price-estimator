<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Metrik Evaluasi Model AI (XGBoost)
        </h2>
    </x-slot>

    <div>
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800">Performa Model Saat Ini</h3>
            <p class="text-sm text-slate-500 mt-1">Halaman sementara untuk memantau nilai MAPE, RMSE, R² Score, dan Standar Deviasi dari model prediksi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- MAPE -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">MAPE</p>
                        <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $metrics['mape'] }}%</h3>
                    </div>
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 font-medium">Mean Absolute Percentage Error</p>
                <div class="mt-4 p-2 bg-amber-50 border border-amber-100 rounded text-[10px] text-amber-700 font-semibold flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Baik (10% - 20%)
                </div>
            </div>

            <!-- RMSE -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">RMSE</p>
                        <h3 class="text-2xl font-black text-slate-800 mt-1 truncate" title="Rp {{ number_format($metrics['rmse'], 0, ',', '.') }}">
                            Rp {{ number_format($metrics['rmse']/1000000, 1, ',', '.') }} Jt
                        </h3>
                    </div>
                    <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 font-medium">Root Mean Square Error</p>
                <div class="mt-4 p-2 bg-slate-50 border border-slate-100 rounded text-[10px] text-slate-600 font-semibold">
                    Digunakan untuk rentang batas bawah/atas AI.
                </div>
            </div>

            <!-- R2 Score -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">R² Score</p>
                        <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $metrics['r2'] }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 font-medium">Koefisien Determinasi</p>
                <div class="mt-4 p-2 bg-emerald-50 border border-emerald-100 rounded text-[10px] text-emerald-700 font-semibold flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Korelasi Sangat Kuat
                </div>
            </div>

            <!-- Standar Deviasi -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Std. Deviasi</p>
                        <h3 class="text-2xl font-black text-slate-800 mt-1 truncate" title="Rp {{ number_format($metrics['std_dev'], 0, ',', '.') }}">
                            Rp {{ number_format($metrics['std_dev']/1000000, 1, ',', '.') }} Jt
                        </h3>
                    </div>
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 font-medium">Sebaran Variansi Data</p>
                <div class="mt-4 p-2 bg-slate-50 border border-slate-100 rounded text-[10px] text-slate-600 font-semibold">
                    Sebaran harga dari mean / rata-rata.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
