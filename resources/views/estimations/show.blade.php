<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Hasil Estimasi Harga
        </h2>
    </x-slot>

    <div class="animate-fade-in">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex-grow bg-emerald-50 border border-emerald-200 p-4 rounded-xl shadow-sm flex items-center">
                <div class="flex-shrink-0 bg-emerald-100 p-2 rounded-full">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-bold text-emerald-800">{{ session('success', 'Estimasi berhasil dihitung dan disimpan!') }}</p>
                </div>
            </div>

            <a href="{{ route('estimasi.index') }}" class="flex-shrink-0 inline-flex items-center justify-center px-6 py-4 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-md transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Kalkulasi Estimasi Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
                <div class="p-5">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-2">Kelayakan Bisnis</span>
                    @if($estimation->status == 'Aman')
                        <div class="flex items-center">
                            <span class="inline-flex items-center justify-center p-2 rounded-lg bg-emerald-50 text-emerald-600 mr-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </span>
                            <div>
                                <p class="text-xl font-black text-emerald-600 tracking-tight">AMAN</p>
                                <p class="text-[10px] text-emerald-500 font-medium">Potensi margin terpenuhi</p>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
                    @else
                        <div class="flex items-center">
                            <span class="inline-flex items-center justify-center p-2 rounded-lg bg-rose-50 text-rose-600 mr-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </span>
                            <div>
                                <p class="text-xl font-black text-rose-600 tracking-tight">RISIKO TINGGI</p>
                                <p class="text-[10px] text-rose-500 font-medium">Batas beli negatif/rendah</p>
                            </div>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
                <div class="p-5">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Harga Pasar (AI)</span>
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                    </div>
                    <p class="text-xl font-black text-slate-800 tracking-tight truncate">
                        Rp {{ number_format($estimation->predicted_price, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-slate-500 font-semibold mt-1 bg-slate-50 w-fit px-2 py-0.5 rounded border border-slate-100 flex items-center">
                        <svg class="w-3 h-3 text-indigo-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Rp {{ number_format($marketPriceRange['batas_bawah']/1000000, 1, ',', '.') }} Jt - Rp {{ number_format($marketPriceRange['batas_atas']/1000000, 1, ',', '.') }} Jt
                    </p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-300"></div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
                <div class="p-5">
                    <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest block mb-1">Harga Beli Maksimal</span>
                    <p class="text-xl font-black text-indigo-700 tracking-tight truncate">
                        Rp {{ number_format($estimation->max_buy_price, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-indigo-400 font-medium mt-1">Batas aman penawaran masuk</p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-indigo-600"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                        Spesifikasi Fisik Kendaraan
                    </h3>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Merek</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->brand->name ?? '-' }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Model</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->carModel->name ?? '-' }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50 col-span-2">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Varian</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->variant }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Tahun</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->year }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Jarak Tempuh</span>
                            <span class="text-sm font-bold text-slate-800">{{ number_format($estimation->mileage, 0, ',', '.') }} Km</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Transmisi</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->transmission }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Kapasitas Mesin</span>
                            <span class="text-sm font-bold text-slate-800">{{ number_format($estimation->engine_capacity, 0, ',', '.') }} CC</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Warna Utama</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->color }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Bahan Bakar</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->fuel_type }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Tipe Bodi</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->body_type }}</span>
                        </div>
                        <div class="p-3 rounded-lg border border-slate-100 bg-slate-50">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Wilayah</span>
                            <span class="text-sm font-bold text-slate-800">{{ $estimation->region }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full">
                <div class="px-5 py-4 border-b border-indigo-100 bg-indigo-50/30">
                    <h3 class="text-sm font-bold text-indigo-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Rincian Kalkulasi Sistem
                    </h3>
                </div>

                <div class="p-6 flex flex-col flex-grow justify-between">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-dashed border-slate-200">
                            <span class="text-sm text-slate-500 font-semibold">Harga Jual Pasar (AI)</span>
                            <span class="text-base font-black text-slate-800">Rp {{ number_format($estimation->predicted_price, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between items-center pb-4 border-b border-dashed border-slate-200">
                            <div>
                                <span class="text-sm text-slate-500 font-semibold block">Target Keuntungan</span>
                                @php
                                    $marginPercentage = $estimation->predicted_price > 0 ? ($estimation->margin_target / $estimation->predicted_price) * 100 : 0;
                                @endphp
                                <span class="text-[9px] font-bold text-slate-400 mt-1 block bg-slate-100 w-fit px-2 py-0.5 rounded">Margin {{ number_format($marginPercentage, 1, ',', '.') }}%</span>
                            </div>
                            <span class="text-sm font-bold text-rose-500">- Rp {{ number_format($estimation->margin_target, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between items-center pb-4 border-b border-dashed border-slate-200">
                            <div>
                                <span class="text-sm text-slate-500 font-semibold block">Biaya Perbaikan</span>
                                <span class="text-[9px] font-bold text-slate-400 mt-1 block bg-slate-100 w-fit px-2 py-0.5 rounded">Estimasi Fisik/Mesin</span>
                            </div>
                            <span class="text-sm font-bold text-rose-500">- Rp {{ number_format($estimation->repair_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-dashed border-slate-200">
                            <div>
                                <span class="text-sm text-slate-500 font-semibold block">Harga Penawaran Penjual</span>
                                <span class="text-[9px] font-bold text-slate-400 mt-1 block bg-slate-100 w-fit px-2 py-0.5 rounded">Tawaran Awal</span>
                            </div>
                            <span class="text-sm font-bold text-slate-800">Rp {{ number_format($estimation->seller_offer_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-indigo-50/60 p-5 rounded-xl border border-indigo-100 mt-8 relative">
                        <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest block mb-1">Max Harga Beli</span>
                        <div class="flex justify-between items-end mt-1">
                            <span class="text-3xl font-black text-indigo-950 leading-none">Rp {{ number_format($estimation->max_buy_price, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[10px] text-indigo-400/80 mt-3 font-medium">Batas maksimal pembelian berdasarkan perhitungan mark-up terbalik.</p>
                        
                        @if($estimation->seller_offer_price <= $estimation->max_buy_price)
                            <div class="mt-4 p-3 bg-emerald-100/50 border border-emerald-200 rounded-lg flex items-start">
                                <svg class="w-4 h-4 text-emerald-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-[10px] text-emerald-700 leading-tight font-semibold">Tawaran penjual lebih rendah atau sama dengan batas maksimal. Anda berpotensi mendapatkan profit sesuai margin target.</p>
                            </div>
                        @else
                            <div class="mt-4 p-3 bg-rose-50 border border-rose-100 rounded-lg flex items-start">
                                <svg class="w-4 h-4 text-rose-500 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <p class="text-[10px] text-rose-600 leading-tight font-semibold">Tawaran penjual melebih batas aman (Overpriced sebesar Rp {{ number_format($estimation->seller_offer_price - $estimation->max_buy_price, 0, ',', '.') }}). Berpotensi merugikan atau menggerus target margin.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>