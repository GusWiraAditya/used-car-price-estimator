<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl text-slate-800 leading-tight">
            {{ __('Data Latih & Model AI') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Pesan Sukses / Error -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('warning'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('warning') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
            @endif

            <!-- Panel 1: Data Latih -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl border border-slate-100">
                <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        Riwayat Dataset Latih
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Unggah file CSV baru untuk dijadikan bahan pembelajaran bagi sistem AI.</p>
                </div>
                
                <div class="p-8">
                    <!-- Form Upload -->
                    <form action="{{ route('mlops.dataset.upload') }}" method="POST" enctype="multipart/form-data" class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                        @csrf
                        <div class="flex items-end gap-4">
                            <div class="flex-1">
                                <label for="dataset_file" class="block text-sm font-semibold text-slate-700 mb-2">Unggah Dataset (.csv)</label>
                                <input type="file" name="dataset_file" id="dataset_file" required accept=".csv"
                                    class="block w-full text-sm text-slate-500
                                    file:mr-4 file:py-2.5 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100 transition-colors
                                    border border-slate-200 rounded-lg focus:outline-none">
                            </div>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                                Unggah Dataset
                            </button>
                        </div>
                    </form>

                    <!-- Tabel Dataset -->
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama File</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal Diunggah</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah Baris</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse($datasets as $dataset)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-slate-800">{{ $dataset->original_name }}</div>
                                        <div class="text-xs text-slate-500">{{ $dataset->filename }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                        {{ $dataset->created_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-800">
                                            {{ number_format($dataset->row_count) }} baris
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <form action="{{ route('mlops.retrain') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="dataset_id" value="{{ $dataset->id }}">
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900 font-bold bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-lg transition-colors">Latih Model Pakai Data Ini</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500 text-sm">Belum ada dataset yang diunggah.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Panel 2: Model ML -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl border border-slate-100">
                <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        Riwayat Model AI
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Daftar model XGBoost yang pernah dilatih. Pilih satu model yang ingin diaktifkan untuk prediksi.</p>
                </div>
                
                <div class="p-8">
                    <!-- Tabel Model -->
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Versi Model</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sumber Data</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Performa (Metrik)</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                @forelse($models as $model)
                                <tr class="{{ $model->is_active ? 'bg-emerald-50/30' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold {{ $model->is_active ? 'text-emerald-700' : 'text-slate-800' }}">{{ $model->version_name }}</div>
                                        <div class="text-xs text-slate-400">{{ $model->filename }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                        {{ $model->dataset->original_name ?? 'Dataset Tidak Diketahui' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($model->r2)
                                            <div class="flex justify-center space-x-2 text-xs">
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded font-semibold" title="R-Squared (Mendekati 1 lebih baik)">R²: {{ $model->r2 }}</span>
                                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded font-semibold" title="MAPE (Error Persentase)">MAPE: {{ $model->mape }}%</span>
                                                <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded font-semibold" title="RMSE (Error Rupiah)">RMSE: ±{{ number_format($model->rmse/1000000, 1) }}Jt</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Training berjalan...</span>
                                            <form action="{{ route('mlops.sync', $model->id) }}" method="POST" class="inline ml-2">
                                                @csrf
                                                <button type="submit" class="text-xs text-indigo-600 hover:underline font-bold">Cek Status (Sync)</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($model->is_active)
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Sedang Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-500 border border-slate-200">
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if(!$model->is_active && $model->r2)
                                        <form action="{{ route('mlops.active', $model->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-emerald-600 hover:text-emerald-900 font-bold bg-emerald-50 hover:bg-emerald-100 px-4 py-2 rounded-lg transition-colors border border-emerald-200">Gunakan Model Ini</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500 text-sm">Belum ada model yang dilatih. Silakan unggah dataset dan latih model.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
