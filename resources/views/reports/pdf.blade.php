<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Riwayat Estimasi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #1e293b;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #475569;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status-feasible {
            color: #15803d;
            font-weight: bold;
        }
        .status-not-feasible {
            color: #b91c1c;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Riwayat Estimasi Harga Mobil</h1>
        <p>Dicetak pada: {{ date('d M Y H:i:s') }}</p>
        @if(request('start_date') && request('end_date'))
            <p>Periode: {{ date('d M Y', strtotime(request('start_date'))) }} - {{ date('d M Y', strtotime(request('end_date'))) }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kendaraan</th>
                <th>Tahun</th>
                <th>KM</th>
                <th class="text-right">Harga Pasar (AI)</th>
                <th class="text-right">Biaya Perbaikan</th>
                <th class="text-right">Harga Beli Max</th>
                <th class="text-center">Keputusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estimations as $index => $est)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $est->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $est->brand->name ?? '' }} {{ $est->carModel->name ?? '' }} {{ $est->variant }}</td>
                <td class="text-center">{{ $est->year }}</td>
                <td class="text-right">{{ number_format($est->mileage, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($est->predicted_price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($est->repair_cost, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($est->max_buy_price, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($est->status == 'Aman')
                        <span class="status-feasible">Aman</span>
                    @else
                        <span class="status-not-feasible">Risiko Tinggi</span>
                    @endif
                </td>
            </tr>
            @endforeach
            @if($estimations->isEmpty())
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px;">Belum ada data riwayat estimasi pada periode ini.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Sistem Estimasi Harga Mobil Bekas &copy; {{ date('Y') }}
    </div>

</body>
</html>
