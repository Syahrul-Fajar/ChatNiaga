<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

class TransactionRevenueController extends Controller
{
    public function index()
    {
        $transactions = $this->generateDummyTransactions();
        
        // Calculate Stats
        $successfulTransactions = $transactions->where('status', 'Success');
        $grossRevenue = $successfulTransactions->sum('amount');
        $netRevenue = $successfulTransactions->sum('commission'); // 2% commission
        $totalTransactions = $transactions->count();
        $successRate = ($successfulTransactions->count() / $totalTransactions) * 100;

        return view('admin.transaction.revenue', compact(
            'transactions', 
            'grossRevenue', 
            'netRevenue', 
            'totalTransactions', 
            'successRate'
        ));
    }

    private function generateDummyTransactions()
    {
        // Total 17 Transactions: 11 Success, 4 Cancelled, 2 Pending
        // Target GMV Total: 200k - 300k
        // Average item price: ~20k - 30k
        
        $data = [
            // Successful Transactions (11)
            ['Budi Santoso', 'Drop and Bloom Handcrafted', 22000, 'Success', 5],
            ['Siti Aminah', 'Baju 1980', 15000, 'Success', 12],
            ['Rudi Hartono', 'Aester Tote Bag', 22500, 'Success', 15],
            ['Dewi Sartika', 'Laundry Pod', 35000, 'Success', 15],
            ['Andi Wijaya', 'E-Money Topup', 50000, 'Success', 5],
            ['Lina Marlina', 'Pulsa 10k', 12000, 'Success', 17],
            ['Eko Prasetyo', 'Voucher Streaming', 25000, 'Success', 19],
            ['Ratna Sari', 'Token Listrik 50k', 52500, 'Success', 8],
            ['Agus Salim', 'Pulsa 5k', 7000, 'Success', 9],
            ['Indah Permata', 'Paket Data Mini', 15000, 'Success', 10],
            ['Bayu Saputra', 'E-Money Topup', 20000, 'Success', 11],

            // Pending (2)
            ['Citra Kirana', 'Token Listrik 100k', 102500, 'Pending', 4], // High value pending
            ['Doni Tata', 'Pulsa 100k', 100000, 'Pending', 5],

            // Cancelled (4)
            ['Fajar Nugraha', 'Laundry Pod', 150000, 'Cancelled', 48],
            ['Gita Gutawa', 'Aester Tote Bag', 22500, 'Cancelled', 35],
            ['Hendra Setiawan', 'Topup Gagal', 25000, 'Cancelled', 44],
            ['Ika Kartika', 'Paket Data', 60000, 'Cancelled', 40],
        ];

        $transactions = collect();
        $now = Carbon::now();

        foreach ($data as $index => $item) {
            $amount = $item[2];
            $commission = $item[3] == 'Success' ? ($amount * 0.02) : 0; // 2% only for success

            $transactions->push((object)[
                'id' => 'TRX-' . strtoupper(substr(md5($index . 'salt'), 0, 8)),
                'user_name' => $item[0],
                'product' => $item[1],
                'amount' => $amount,
                'commission' => $commission,
                'status' => $item[3],
                'date' => $now->copy()->subDays($item[4])->format('d M Y H:i'),
                'timestamp' => $now->copy()->subDays($item[4]), // for sorting
            ]);
        }

        return $transactions->sortByDesc('timestamp');
    }
}
