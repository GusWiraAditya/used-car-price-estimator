<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Formulir Estimasi Harga Mobil Bekas
        </h2>
    </x-slot>

    <div>
        


        <!-- Pesan Error -->
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan pada input Anda:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('estimasi.store') }}" method="POST">
            @csrf
            
            <!-- Spesifikasi Kendaraan -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-bold text-slate-800">Spesifikasi Fisik Kendaraan</h3>
                    <p class="text-sm text-slate-500 mt-1">Masukkan spesifikasi mobil secara akurat untuk hasil AI yang presisi.</p>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Merek -->
                    <div>
                        <label for="merek" class="block text-sm font-medium text-slate-700 mb-2">Merek Mobil</label>
                        <select name="merek" id="merek" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                            <option value="">-- Pilih Merek --</option>
                            @foreach($features['merek'] ?? [] as $merek)
                                <option value="{{ $merek }}" {{ old('merek') == $merek ? 'selected' : '' }}>{{ $merek }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Model -->
                    <div>
                        <label for="model" class="block text-sm font-medium text-slate-700 mb-2">Model</label>
                        <input type="text" name="model" id="model" value="{{ old('model') }}" placeholder="Contoh: Avanza" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Varian -->
                    <div>
                        <label for="varian" class="block text-sm font-medium text-slate-700 mb-2">Varian</label>
                        <input type="text" name="varian" id="varian" value="{{ old('varian') }}" placeholder="Contoh: 1.5 G" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Tahun -->
                    <div>
                        <label for="tahun_pembuatan" class="block text-sm font-medium text-slate-700 mb-2">Tahun Pembuatan</label>
                        <input type="number" name="tahun_pembuatan" id="tahun_pembuatan" value="{{ old('tahun_pembuatan') }}" min="1990" max="{{ date('Y') }}" placeholder="Contoh: 2018" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Jarak Tempuh -->
                    <div>
                        <label for="jarak_tempuh" class="block text-sm font-medium text-slate-700 mb-2">Jarak Tempuh (Km)</label>
                        <input type="number" name="jarak_tempuh" id="jarak_tempuh" value="{{ old('jarak_tempuh') }}" min="0" placeholder="Contoh: 55000" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Kapasitas Mesin -->
                    <div>
                        <label for="kapasitas_mesin" class="block text-sm font-medium text-slate-700 mb-2">Kapasitas Mesin (CC)</label>
                        <input type="number" name="kapasitas_mesin" id="kapasitas_mesin" value="{{ old('kapasitas_mesin') }}" min="500" placeholder="Contoh: 1496" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Transmisi -->
                    <div>
                        <label for="transmisi" class="block text-sm font-medium text-slate-700 mb-2">Transmisi</label>
                        <select name="transmisi" id="transmisi" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                            <option value="">-- Pilih Transmisi --</option>
                            @foreach($features['transmisi'] ?? [] as $transmisi)
                                <option value="{{ $transmisi }}" {{ old('transmisi') == $transmisi ? 'selected' : '' }}>{{ $transmisi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Warna -->
                    <div>
                        <label for="warna" class="block text-sm font-medium text-slate-700 mb-2">Warna Utama</label>
                        <input type="text" name="warna" id="warna" value="{{ old('warna') }}" placeholder="Contoh: Hitam" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                    </div>

                    <!-- Bahan Bakar -->
                    <div>
                        <label for="bahan_bakar" class="block text-sm font-medium text-slate-700 mb-2">Bahan Bakar</label>
                        <select name="bahan_bakar" id="bahan_bakar" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                            <option value="">-- Pilih Bahan Bakar --</option>
                            @foreach($features['bahan_bakar'] ?? [] as $bbm)
                                <option value="{{ $bbm }}" {{ old('bahan_bakar') == $bbm ? 'selected' : '' }}>{{ $bbm }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tipe Bodi -->
                    <div>
                        <label for="tipe_bodi" class="block text-sm font-medium text-slate-700 mb-2">Tipe Bodi</label>
                        <select name="tipe_bodi" id="tipe_bodi" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                            <option value="">-- Pilih Tipe Bodi --</option>
                            @foreach($features['tipe_bodi'] ?? [] as $tipe)
                                <option value="{{ $tipe }}" {{ old('tipe_bodi') == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Wilayah -->
                    <div>
                        <label for="wilayah" class="block text-sm font-medium text-slate-700 mb-2">Wilayah</label>
                        <select name="wilayah" id="wilayah" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}" {{ old('wilayah') == $prov ? 'selected' : '' }}>{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Variabel Operasional Bisnis -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-slate-200 bg-indigo-50">
                    <h3 class="text-lg font-bold text-indigo-900">Variabel Operasional Bisnis</h3>
                    <p class="text-sm text-indigo-700 mt-1">Variabel ini akan digunakan untuk menghitung batas harga beli maksimal Anda (Max Buy Price).</p>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="seller_offer_price" class="block text-sm font-medium text-slate-700 mb-2">Harga Penawaran Penjual</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="seller_offer_price" id="seller_offer_price" value="{{ old('seller_offer_price') }}" min="0" placeholder="130000000" class="pl-10 w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                        </div>
                    </div>

                    <div>
                        <label for="margin_target" class="block text-sm font-medium text-slate-700 mb-2">Target Keuntungan (Margin)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="margin_target" id="margin_target" value="{{ old('margin_target') }}" min="0" placeholder="15000000" class="pl-10 w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                        </div>
                    </div>

                    <div>
                        <label for="repair_cost" class="block text-sm font-medium text-slate-700 mb-2">Estimasi Biaya Perbaikan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="repair_cost" id="repair_cost" value="{{ old('repair_cost') }}" min="0" placeholder="5000000" class="pl-10 w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end items-center mt-6">
                <button type="submit" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg shadow-indigo-200 transition-all">
                    <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Kalkulasi Estimasi Harga
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
