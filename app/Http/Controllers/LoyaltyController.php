<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Carbon\Carbon;

class LoyaltyController extends Controller
{

    public function index()
    {
        return view('loyalty.index');
    }
    public function calculateLoyalty(Request $request)
    {
        $transactions = $request->input('transactions');  // Ambil data transaksi dari body request
        
        $totalPoints = 0;
        $highValueTransactionCount = 0;

        foreach ($transactions as $transaction) {
            if ($transaction['status'] === 'FAILED') {
                continue; // Transaksi dengan status 'FAILED' harus diabaikan dan tidak mendapatkan poin.
            }

            $points = 0;

            // Transaksi dengan nilai >= 500.000
            if ($transaction['amount'] >= 500000) {
                $points = max($points, 5); // poin 5 untuk transaksi nilai >= 500.000
                $highValueTransactionCount++;
            }

            // Transaksi hari Sabtu atau Minggu
            $transactionDay = Carbon::parse($transaction['date'])->dayOfWeek; // fungsi menentukan angka 0-6 berdasarkan hari
            if ($transactionDay == 6 || $transactionDay == 0) {
                $points = max($points, 3); // Poin 3 untuk transaksi di akhir pekan
            }

            // Tambahkan poin
            $totalPoints += $points;
        }

        // menentukan diskonberdasarkan total poin
        $maxDiscount = $this->getMaxDiscount($totalPoints);

        // buat respon sjon
        return response()->json([
            'totalPoints' => $totalPoints,
            'maxDiscount' => $maxDiscount,
            'highValueTransactionCount' => $highValueTransactionCount,
        ]);
    }

    public function getMaxDiscount(int $totalPoints): string
    {
        if ($totalPoints >= 50) {
            return 'SUPER_VIP';
        } elseif ($totalPoints >= 20) {
            return 'PREMIUM';
        } elseif ($totalPoints >= 10) {
            return 'REGULAR';
        } else {
            return 'NONE';
        }
    }
}
