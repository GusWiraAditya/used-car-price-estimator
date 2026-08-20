<?php

namespace App\Http\Controllers;

use App\Models\Estimation;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Estimation::with(['brand', 'carModel', 'user'])->latest();

        // Filter tanggal
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $estimations = $query->paginate(10)->withQueryString();

        return view('reports.index', compact('estimations'));
    }

    public function exportPdf(Request $request)
    {
        $query = Estimation::with(['brand', 'carModel', 'user'])->latest();

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $estimations = $query->get();
        $fileName = 'laporan_estimasi_' . date('Y_m_d_His') . '.pdf';
        
        // Mem-parsing view blade menjadi PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact('estimations'));
        
        // Atur ukuran kertas ke A4 Landscape
        $pdf->setPaper('a4', 'landscape');

        // Kembalikan response download PDF
        return $pdf->download($fileName);
    }
}
