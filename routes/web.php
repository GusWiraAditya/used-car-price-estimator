<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (\App\Services\XGBoostApiService $apiService) {
        $totalEstimasi = \App\Models\Estimation::count();
        $totalBulanIni = \App\Models\Estimation::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        
        $avgMargin = \App\Models\Estimation::avg('margin_target') ?? 0;
        $metrics = $apiService->getMetrics();
        $recentActivities = \App\Models\Estimation::with(['brand', 'carModel'])->latest()->take(5)->get();
        
        $activeModel = \App\Models\MlModel::where('is_active', true)->first();
        $modelName = $activeModel ? $activeModel->version_name : 'XGBoost';

        return view('dashboard', compact('totalEstimasi', 'totalBulanIni', 'avgMargin', 'metrics', 'recentActivities', 'modelName'));
    })->name('dashboard');

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/estimasi', [App\Http\Controllers\EstimationController::class, 'index'])->name('estimasi.index');
        Route::post('/estimasi', [App\Http\Controllers\EstimationController::class, 'store'])->name('estimasi.store');
        Route::get('/estimasi/{estimation}', [App\Http\Controllers\EstimationController::class, 'show'])->name('estimasi.show');
        
        // MLOps Routes
        Route::get('/mlops', [App\Http\Controllers\MlOpsController::class, 'index'])->name('mlops.index');
        Route::post('/mlops/dataset', [App\Http\Controllers\MlOpsController::class, 'uploadDataset'])->name('mlops.dataset.upload');
        Route::post('/mlops/retrain', [App\Http\Controllers\MlOpsController::class, 'retrain'])->name('mlops.retrain');
        Route::post('/mlops/sync/{model}', [App\Http\Controllers\MlOpsController::class, 'sync'])->name('mlops.sync');
        Route::post('/mlops/active/{model}', [App\Http\Controllers\MlOpsController::class, 'setActive'])->name('mlops.active');
    });

    // Akses Bersama (Admin & Owner)
    Route::get('/laporan-riwayat', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan-riwayat/export', [App\Http\Controllers\ReportController::class, 'exportPdf'])->name('reports.export');

    // Khusus Owner
    Route::middleware(['role:owner'])->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class)->except(['create', 'show', 'edit']);
    });

    Route::get('/metrik-model', function (\App\Services\XGBoostApiService $apiService) {
        // Menarik metrik riil dari Python API
        $metrics = $apiService->getMetrics();
        return view('metrics.index', compact('metrics'));
    })->name('metrics.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
