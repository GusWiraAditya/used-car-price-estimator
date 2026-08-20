<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\XGBoostApiService;
use App\Services\PriceCalculationService;
use App\Models\Estimation;
use App\Models\Brand;
use App\Models\CarModel;
use Exception;
use Illuminate\Support\Facades\Auth;

class EstimationController extends Controller
{
    protected $xgboostService;
    protected $calculationService;

    public function __construct(XGBoostApiService $xgboostService, PriceCalculationService $calculationService)
    {
        $this->xgboostService = $xgboostService;
        $this->calculationService = $calculationService;
    }

    public function index()
    {
        // Tarik fitur dinamis dari dataset Python API
        $features = $this->xgboostService->getFeatures();
        
        // Daftar 38 Provinsi Indonesia secara alfabetis
        $provinces = [
            'Aceh', 'Bali', 'Banten', 'Bengkulu', 'DI Yogyakarta', 'DKI Jakarta', 'Gorontalo', 
            'Jambi', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Kalimantan Barat', 'Kalimantan Selatan', 
            'Kalimantan Tengah', 'Kalimantan Timur', 'Kalimantan Utara', 'Kepulauan Bangka Belitung', 
            'Kepulauan Riau', 'Lampung', 'Maluku', 'Maluku Utara', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 
            'Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Pegunungan', 'Papua Selatan', 'Papua Tengah', 
            'Riau', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tengah', 'Sulawesi Tenggara', 'Sulawesi Utara', 
            'Sumatera Barat', 'Sumatera Selatan', 'Sumatera Utara'
        ];
        
        return view('estimations.index', compact('features', 'provinces'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'merek' => 'required|string',
            'model' => 'required|string',
            'varian' => 'required|string',
            'tahun_pembuatan' => 'required|integer|min:1990|max:' . date('Y'),
            'jarak_tempuh' => 'required|numeric|min:0',
            'kapasitas_mesin' => 'required|numeric|min:500|max:10000',
            'transmisi' => 'required|string|in:Manual,Otomatis',
            'warna' => 'required|string',
            'bahan_bakar' => 'required|string',
            'tipe_bodi' => 'required|string',
            'wilayah' => 'required|string',
            'margin_target' => 'required|numeric|min:0',
            'repair_cost' => 'required|numeric|min:0',
            'seller_offer_price' => 'required|numeric|min:0',
        ]);

        try {
            // 2. Siapkan fitur untuk dikirim ke AI
            $features = [
                'Merek' => $validated['merek'],
                'Model' => $validated['model'],
                'Varian' => $validated['varian'],
                'Tahun_Pembuatan' => (int) $validated['tahun_pembuatan'],
                'Jarak_Tempuh' => (float) $validated['jarak_tempuh'],
                'Kapasitas_Mesin' => (float) $validated['kapasitas_mesin'],
                'Transmisi' => $validated['transmisi'],
                'Warna' => $validated['warna'],
                'Bahan_Bakar' => $validated['bahan_bakar'],
                'Tipe_Bodi' => $validated['tipe_bodi'],
                'Wilayah' => $validated['wilayah'],
            ];

            // 3. Panggil service AI
            $predictedPrice = $this->xgboostService->predictPrice($features);

            // Menarik RMSE riil dari XGBoost API
            $metrics = $this->xgboostService->getMetrics();
            $rmse = $metrics['rmse'] ?? 5000000;
            $marketPriceRange = $this->calculationService->calculateMarketPriceRange($predictedPrice, $rmse);

            // 4. Panggil service Kalkulasi
            $maxBuyPrice = $this->calculationService->calculateMaxBuyPrice(
                $predictedPrice, 
                $validated['margin_target'], 
                $validated['repair_cost']
            );
            $feasibility = $this->calculationService->determineFeasibility(
                $maxBuyPrice, 
                $validated['seller_offer_price']
            );

            // Jika brand/model belum ada di master data, bisa dibuatkan logic insert atau anggap sudah ada.
            // Untuk kesederhanaan, kita cari atau buat baru agar foreign key tidak error
            $brand = Brand::firstOrCreate(['name' => $validated['merek']]);
            $carModel = CarModel::firstOrCreate([
                'brand_id' => $brand->id,
                'name' => $validated['model']
            ]);

            // 5. Simpan ke database
            $estimation = Estimation::create([
                'user_id' => Auth::id(),
                'brand_id' => $brand->id,
                'car_model_id' => $carModel->id,
                'year' => $validated['tahun_pembuatan'],
                'mileage' => $validated['jarak_tempuh'],
                'transmission' => $validated['transmisi'],
                'color' => $validated['warna'],
                'body_type' => $validated['tipe_bodi'],
                'engine_capacity' => $validated['kapasitas_mesin'],
                'region' => $validated['wilayah'],
                'fuel_type' => $validated['bahan_bakar'],
                'variant' => $validated['varian'],
                'margin_target' => $validated['margin_target'],
                'repair_cost' => $validated['repair_cost'],
                'seller_offer_price' => $validated['seller_offer_price'],
                'predicted_price' => $predictedPrice,
                'max_buy_price' => $maxBuyPrice,
                'status' => $feasibility,
            ]);

            // 6. Return response dengan mengarah ke halaman baru detail estimasi
            return redirect()->route('estimasi.show', $estimation->id)
                ->with('success', 'Estimasi berhasil dihitung dan disimpan!');

        } catch (Exception $e) {
            return back()->withInput()->withErrors(['api_error' => $e->getMessage()]);
        }
    }

    /**
     * Menampilkan detail lengkap hasil estimasi.
     *
     * @param Estimation $estimation
     * @return \Illuminate\View\View
     */
    public function show(Estimation $estimation)
    {
        $estimation->load(['brand', 'carModel']);

        // Menarik RMSE riil dari XGBoost API
        $metrics = $this->xgboostService->getMetrics();
        $rmse = $metrics['rmse'] ?? 5000000;
        $marketPriceRange = $this->calculationService->calculateMarketPriceRange($estimation->predicted_price, $rmse);

        // Hitung juga rentang tawar (nego range) dari max buy price sebagai informasi tambahan
        $negotiationRange = $this->calculationService->calculatePriceRange($estimation->max_buy_price);

        return view('estimations.show', compact('estimation', 'marketPriceRange', 'negotiationRange'));
    }
}
