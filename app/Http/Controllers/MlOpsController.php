<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\MlModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Exception;

class MlOpsController extends Controller
{
    public function index()
    {
        $datasets = Dataset::latest()->get();
        $models = MlModel::with('dataset')->latest()->get();
        return view('mlops.index', compact('datasets', 'models'));
    }

    public function uploadDataset(Request $request)
    {
        $request->validate([
            'dataset_file' => 'required|file|mimes:csv,txt|max:51200'
        ]);

        try {
            $file = $request->file('dataset_file');
            $originalName = $file->getClientOriginalName();
            $filename = 'dataset_' . time() . '.csv';
            
            // Path python dataset folder
            $pythonDatasetPath = 'c:/Users/User/Downloads/sistem-estimasi/estimasi-model/dataset';
            
            // Move file
            $file->move($pythonDatasetPath, $filename);
            
            // Read row count simple
            $rowCount = 0;
            $handle = fopen($pythonDatasetPath . '/' . $filename, "r");
            if ($handle) {
                while(!feof($handle)){
                    fgets($handle);
                    $rowCount++;
                }
                fclose($handle);
                $rowCount = max(0, $rowCount - 1); // remove header
            }

            Dataset::create([
                'filename' => $filename,
                'original_name' => $originalName,
                'row_count' => $rowCount,
                'status' => 'available'
            ]);

            return back()->with('success', 'Dataset berhasil diunggah!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengunggah dataset: ' . $e->getMessage());
        }
    }

    public function retrain(Request $request)
    {
        $request->validate([
            'dataset_id' => 'required|exists:datasets,id'
        ]);

        $dataset = Dataset::findOrFail($request->dataset_id);
        $modelFilename = 'model_' . time() . '.pkl';

        try {
            // Hit FastAPI to start retraining
            $endpoint = env('XGBOOST_API_URL', 'http://127.0.0.1:3000') . '/retrain';
            $endpoint = str_replace('/predict/retrain', '/retrain', $endpoint);

            $response = Http::timeout(10)->post($endpoint, [
                'dataset_filename' => $dataset->filename,
                'model_output_name' => $modelFilename
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal memicu retraining di server Python.');
            }

            // Create placeholder record
            MlModel::create([
                'dataset_id' => $dataset->id,
                'filename' => $modelFilename,
                'version_name' => 'Model ' . date('d M Y H:i'),
                'is_active' => false
            ]);

            return back()->with('success', 'Proses retraining dimulai! Silakan klik tombol "Sync" beberapa saat lagi untuk mengecek hasilnya.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memicu retraining: ' . $e->getMessage());
        }
    }

    public function sync(MlModel $model)
    {
        try {
            $metricsFilename = str_replace('.pkl', '_metrics.json', $model->filename);
            $metricsPath = 'c:/Users/User/Downloads/sistem-estimasi/estimasi-model/model/' . $metricsFilename;

            if (File::exists($metricsPath)) {
                $metrics = json_decode(File::get($metricsPath), true);
                
                $model->update([
                    'mape' => $metrics['mape'] ?? null,
                    'rmse' => $metrics['rmse'] ?? null,
                    'r2' => $metrics['r2'] ?? null,
                ]);

                return back()->with('success', 'Metrik model berhasil disinkronisasi!');
            } else {
                return back()->with('warning', 'Proses training mungkin belum selesai. Metrik belum tersedia.');
            }
        } catch (Exception $e) {
            return back()->with('error', 'Gagal sinkronisasi: ' . $e->getMessage());
        }
    }

    public function setActive(MlModel $model)
    {
        try {
            // Hit FastAPI to set active model
            $endpoint = env('XGBOOST_API_URL', 'http://127.0.0.1:3000') . '/set-active-model';
            $endpoint = str_replace('/predict/set-active-model', '/set-active-model', $endpoint);

            $response = Http::timeout(10)->post($endpoint, [
                'model_filename' => $model->filename
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal mengubah model aktif di server Python.');
            }

            // Update DB
            MlModel::where('is_active', true)->update(['is_active' => false]);
            $model->update(['is_active' => true]);

            return back()->with('success', 'Model ' . $model->version_name . ' berhasil diaktifkan!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengaktifkan model: ' . $e->getMessage());
        }
    }
}
