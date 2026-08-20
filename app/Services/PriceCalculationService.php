<?php

namespace App\Services;

class PriceCalculationService
{
    /**
     * Menghitung nilai maksimum harga beli.
     * Rumus: Harga Prediksi - (Target Margin + Biaya Perbaikan)
     *
     * @param int $predictedPrice
     * @param int $marginTarget
     * @param int $repairCost
     * @return int
     */
    public function calculateMaxBuyPrice(int $predictedPrice, int $marginTarget, int $repairCost): int
    {
        return $predictedPrice - ($marginTarget + $repairCost);
    }

    /**
     * Menghitung rentang batas harga (ruang negosiasi).
     * 
     * @param int $maxBuyPrice
     * @return array
     */
    public function calculatePriceRange(int $maxBuyPrice): array
    {
        // Batas atas adalah nilai maksimum harga beli
        $upperBound = $maxBuyPrice;
        
        // Batas bawah dikurangi 5% dari max buy price sebagai ruang negosiasi
        $lowerBound = (int) ($maxBuyPrice * 0.95);

        return [
            'lower_bound' => $lowerBound,
            'upper_bound' => $upperBound,
        ];
    }

    /**
     * Menentukan status kelayakan bisnis dari transaksi mobil.
     *
     * @param int $maxBuyPrice
     * @param int|null $sellerOfferPrice (Opsional) Penawaran harga dari penjual
     * @return string
     */
    public function determineFeasibility(int $maxBuyPrice, ?int $sellerOfferPrice = null): string
    {
        // Jika hasil perhitungan max buy price negatif/0, otomatis berisiko tinggi
        if ($maxBuyPrice <= 0) {
            return 'Risiko Tinggi';
        }

        // Jika terdapat harga penawaran dari penjual, kita bisa evaluasi lebih lanjut
        if ($sellerOfferPrice !== null) {
            if ($sellerOfferPrice > $maxBuyPrice) {
                return 'Risiko Tinggi';
            }
        }

        return 'Aman';
    }

    /**
     * Menghitung rentang harga pasar berdasarkan RMSE model.
     * 
     * @param int $predictedPrice
     * @param int $rmse
     * @return array
     */
    public function calculateMarketPriceRange(int $predictedPrice, int $rmse): array
    {
        return [
            'batas_bawah' => $predictedPrice - $rmse,
            'batas_atas' => $predictedPrice + $rmse,
        ];
    }
}
